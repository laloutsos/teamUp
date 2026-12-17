<?php

namespace App\Livewire;

use App\Chat\ChatThreads;
use App\Events\MessageSent;
use App\Models\ChatMessage;
use App\Models\Team;
use App\Models\TeamChatPair;
use App\Models\TeamMembership;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class Chat extends Component
{
    private const PAGE_SIZE = 30;

    #[Locked]
    public ?string $kind = null;

    #[Locked]
    public ?int $participantId = null;

    #[Locked]
    public ?int $oldestId = null;

    #[Locked]
    public int $inboxLimit = self::PAGE_SIZE;

    #[Locked]
    public string $draftToken = '';

    public string $search = '';

    public string $filter = 'all';

    public string $newMessage = '';

    public ?int $sourceTeamId = null;

    public function mount(): void
    {
        $this->sourceTeamId = app(ChatThreads::class)->ownedTeams($this->viewer())->first()?->id;
        $teamId = filter_var(request()->query('team'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($teamId !== false) {
            $this->selectConversation('team', $teamId);
        } elseif ($contactId = filter_var(request()->query('with'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $this->selectConversation('direct', $contactId);
        }
    }

    public function updatedSearch(): void
    {
        $this->inboxLimit = self::PAGE_SIZE;
    }

    public function updatedFilter(): void
    {
        $this->inboxLimit = self::PAGE_SIZE;
    }

    public function loadMoreConversations(): void
    {
        $this->inboxLimit += self::PAGE_SIZE;
    }

    public function startTeamChat(int $otherTeamId): void
    {
        $viewer = $this->viewer();
        $ownerTeams = $viewer->teams()->where('created_by', $viewer->id);
        $source = $this->sourceTeamId ? $ownerTeams->find($this->sourceTeamId) : $ownerTeams->orderBy('name')->orderBy('teams.id')->first();

        if (! $source || $source->id === $otherTeamId || ! Team::whereKey($otherTeamId)->exists()) {
            $this->addError('teamChat', __('Choose one of your teams and a different team to message.'));

            return;
        }

        $pair = TeamChatPair::firstOrCreate([
            'first_team_id' => min($source->id, $otherTeamId),
            'second_team_id' => max($source->id, $otherTeamId),
        ]);
        $this->selectConversation('team-pair', $pair->id);
    }

    public function selectConversation(string $kind, int $id): void
    {
        if ($kind === $this->kind && $id === $this->participantId) {
            return;
        }

        $viewer = $this->viewer();
        $threads = app(ChatThreads::class);
        $participant = $threads->participant($viewer, $kind, $id);

        if (! $participant) {
            $this->addError('thread', __('This conversation is unavailable.'));

            return;
        }

        $this->kind = $kind;
        $this->participantId = $id;
        $this->oldestId = $threads->messages($viewer, $participant)
            ->latest('id')->limit(self::PAGE_SIZE)->pluck('id')->last();
        $this->draftToken = (string) Str::uuid();
        $this->reset('newMessage');
        $this->resetValidation();
        unset($this->participant);
    }

    public function closeConversation(): void
    {
        $this->reset('kind', 'participantId', 'oldestId', 'newMessage', 'draftToken');
        $this->resetValidation();
        unset($this->participant);
    }

    public function loadOlder(): void
    {
        if (! $this->participant) {
            return;
        }

        $history = app(ChatThreads::class)->messages($this->viewer(), $this->participant);
        $oldestId = $this->oldestId ?? (clone $history)->latest('id')->limit(self::PAGE_SIZE)->pluck('id')->last();

        if ($oldestId) {
            $this->oldestId = $history->where('id', '<', $oldestId)->latest('id')->limit(self::PAGE_SIZE)->pluck('id')->last()
                ?? $oldestId;
        }
    }

    public function sendMessage(): void
    {
        $this->newMessage = trim($this->newMessage);
        $validated = $this->validate(['newMessage' => 'required|string|max:5000']);
        $viewer = $this->viewer();
        $participant = $this->participant;

        if (! $participant) {
            $this->addError('newMessage', __('This conversation is unavailable.'));

            return;
        }

        try {
            $message = DB::transaction(function () use ($viewer, $participant, $validated) {
                if (! $participant instanceof User) {
                    $members = $participant instanceof TeamChatPair
                        ? $participant->activeMemberships()
                        : TeamMembership::where('team_id', $participant->id)->where('status', 'active');
                    $membership = $members->where('user_id', $viewer->id)->orderBy('id')->lockForUpdate()->first();

                    if (! $membership) {
                        return null;
                    }
                }

                return ChatMessage::firstOrCreate([
                    'sender_id' => $viewer->id,
                    'client_token' => $this->draftToken,
                ], [
                    'receiver_id' => $participant instanceof User ? $participant->id : null,
                    'team_id' => $participant instanceof Team ? $participant->id : null,
                    'team_chat_pair_id' => $participant instanceof TeamChatPair ? $participant->id : null,
                    'message' => $validated['newMessage'],
                ]);
            });
        } catch (QueryException $error) {
            report($error);
            $this->addError('newMessage', __('Your message could not be saved. Please try again.'));

            return;
        }

        if (! $message) {
            $this->addError('newMessage', __('This conversation is unavailable.'));

            return;
        }

        $this->reset('newMessage');
        $this->draftToken = (string) Str::uuid();
        $this->dispatch('chat-sent');

        try {
            if ($message->wasRecentlyCreated) {
                broadcast(new MessageSent($message));
            }
        } catch (Throwable $error) {
            // The message is already saved. Recipients can catch up through polling.
            report($error);
        }
    }

    public function markRead(string $kind, int $id, int $messageId): void
    {
        if ($this->kind === $kind && $this->participantId === $id && $this->participant) {
            app(ChatThreads::class)->markRead($this->viewer(), $this->participant, $messageId);
        }
    }

    #[On('chat-message-received')]
    public function refreshChat(): void
    {
        // A new render reloads the authorized conversation and inbox.
    }

    #[Computed]
    public function participant(): User|Team|TeamChatPair|null
    {
        if (! $this->kind || ! $this->participantId) {
            return null;
        }

        return app(ChatThreads::class)->participant($this->viewer(), $this->kind, $this->participantId);
    }

    public function render(): View
    {
        $viewer = $this->viewer();
        $threads = app(ChatThreads::class);
        $search = mb_substr(trim($this->search), 0, 100);
        $participant = $this->participant;
        $inbox = $threads->inbox($viewer, $search, $this->filter, $this->inboxLimit + 1);
        $ownerTeams = in_array($this->filter, ['all', 'teams'], true) ? $threads->ownedTeams($viewer) : collect();
        $sourceTeamId = $this->sourceTeamId ?? $ownerTeams->first()?->id;
        $messages = collect();
        $hasOlder = false;

        if ($participant) {
            $history = $threads->messages($viewer, $participant);
            $messages = (clone $history)->with('sender:id,name,avatar')
                ->when($this->oldestId, fn ($query) => $query->where('id', '>=', $this->oldestId))
                ->latest('id')->when(! $this->oldestId, fn ($query) => $query->limit(self::PAGE_SIZE))
                ->get()->reverse()->values();
            $hasOlder = $messages->isNotEmpty() && $history->where('id', '<', $messages->first()->id)->exists();
        }

        return view('livewire.chat', [
            'viewer' => $viewer,
            'participant' => $participant,
            'messages' => $messages,
            'hasOlder' => $hasOlder,
            'inbox' => $inbox->take($this->inboxLimit),
            'hasMoreConversations' => $inbox->count() > $this->inboxLimit,
            'ownerTeams' => $ownerTeams,
            'matchingTeams' => $ownerTeams->isNotEmpty() ? $threads->teamSearch($search, $sourceTeamId) : collect(),
            'contacts' => in_array($this->filter, ['all', 'direct'], true) ? $threads->contacts($viewer, $search) : collect(),
        ]);
    }

    private function viewer(): User
    {
        abort_unless(auth()->check(), 403);

        return auth()->user();
    }
}
