<?php

namespace App\Chat;

use App\Models\ChatMessage;
use App\Models\Team;
use App\Models\TeamChatPair;
use App\Models\TeamMembership;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ChatThreads
{
    public function participant(User $viewer, string $kind, int $id): User|Team|TeamChatPair|null
    {
        return match ($kind) {
            'direct' => User::whereKeyNot($viewer->id)->find($id),
            'team' => $viewer->teams()->find($id),
            'team-pair' => TeamChatPair::forMember($viewer)->with(['firstTeam', 'secondTeam'])->find($id),
            default => null,
        };
    }

    public function messages(User $viewer, User|Team|TeamChatPair $participant): Builder
    {
        if ($participant instanceof TeamChatPair) {
            return ChatMessage::whereIn('team_chat_pair_id', TeamChatPair::forMember($viewer)
                ->whereKey($participant->id)->select('team_chat_pairs.id'));
        }

        if ($participant instanceof Team) {
            return ChatMessage::where('team_id', $participant->id)
                ->whereExists(fn ($query) => $query->from('team_memberships')
                    ->whereColumn('team_memberships.team_id', 'chat_messages.team_id')
                    ->where('user_id', $viewer->id)->where('status', 'active'));
        }

        return ChatMessage::whereNull('team_id')
            ->where(function (Builder $query) use ($viewer, $participant) {
                $query->where(['sender_id' => $viewer->id, 'receiver_id' => $participant->id])
                    ->orWhere(['sender_id' => $participant->id, 'receiver_id' => $viewer->id]);
            });
    }

    public function inbox(User $viewer, string $search, string $filter, int $limit): Collection
    {
        $pattern = '%'.$search.'%';
        $threads = collect();

        if ($filter !== 'teams') {
            $sent = DB::table('chat_messages')->where('sender_id', $viewer->id)
                ->whereNotNull('receiver_id')->where('receiver_id', '!=', $viewer->id)
                ->selectRaw('receiver_id AS contact_id, id AS message_id, 0 AS unread');
            $received = DB::table('chat_messages')->where('receiver_id', $viewer->id)
                ->where('sender_id', '!=', $viewer->id)
                ->selectRaw('sender_id AS contact_id, id AS message_id, CASE WHEN read_at IS NULL THEN 1 ELSE 0 END AS unread');
            $activity = DB::query()->fromSub($sent->unionAll($received), 'direct_messages')
                ->selectRaw('contact_id, MAX(message_id) AS last_id, SUM(unread) AS unread')
                ->groupBy('contact_id');
            $threads = DB::table('users')
                ->joinSub($activity, 'activity', 'activity.contact_id', '=', 'users.id')
                ->join('chat_messages AS last', 'last.id', '=', 'activity.last_id')
                ->when($search !== '', fn ($query) => $query->whereLike('users.name', $pattern))
                ->when($filter === 'unread', fn ($query) => $query->where('activity.unread', '>', 0))
                ->select('users.id', 'users.name', 'users.avatar', 'last.message', 'last.created_at', 'last.sender_id', 'activity.last_id', 'activity.unread')
                ->selectRaw("'direct' AS kind")
                ->orderByDesc('activity.last_id')->limit($limit)->get();
        }

        if ($filter !== 'direct') {
            $teamThreads = DB::table('team_memberships AS member')
                ->join('teams', 'teams.id', '=', 'member.team_id')
                ->where('member.user_id', $viewer->id)->where('member.status', 'active')
                ->when($search !== '', fn ($query) => $query->whereLike('teams.name', $pattern))
                ->leftJoin('chat_messages AS last', 'last.id', '=', DB::raw('(SELECT MAX(id) FROM chat_messages WHERE team_id = teams.id)'))
                ->select('teams.id', 'teams.name', 'last.message', 'last.created_at', 'last.sender_id')
                ->selectRaw("'team' AS kind, NULL AS avatar, COALESCE(last.id, 0) AS last_id")
                ->selectSub(
                    DB::table('chat_messages')->selectRaw('COUNT(*)')
                        ->whereColumn('team_id', 'teams.id')->whereColumn('id', '>', 'member.chat_last_read_id')
                        ->where('sender_id', '!=', $viewer->id),
                    'unread',
                );

            $teams = DB::query()->fromSub($teamThreads, 'team_threads')
                ->when($filter === 'unread', fn ($query) => $query->where('unread', '>', 0))
                ->orderByDesc('last_id')->orderBy('name')->orderBy('id')->limit($limit)->get();

            $threads = $threads->concat($teams)->concat($this->interTeamInbox($viewer, $search, $filter, $limit));
        }

        return $threads->sortBy([
            ['last_id', 'desc'], ['name', 'asc'], ['id', 'asc'],
        ])->take($limit)->values();
    }

    public function contacts(User $viewer, string $search): Collection
    {
        if (mb_strlen($search) < 2) {
            return collect();
        }

        return User::whereKeyNot($viewer->id)
            ->whereLike('name', '%'.$search.'%')
            ->whereNotIn('id', $viewer->sentMessages()->whereNotNull('receiver_id')->select('receiver_id'))
            ->whereNotIn('id', $viewer->receivedMessages()->select('sender_id'))
            ->orderBy('name')->orderBy('id')->limit(15)->get(['id', 'name', 'avatar']);
    }

    public function ownedTeams(User $viewer): Collection
    {
        return $viewer->teams()->where('created_by', $viewer->id)
            ->orderBy('name')->orderBy('teams.id')->get(['teams.id', 'teams.name']);
    }

    public function teamSearch(string $search, ?int $sourceId): Collection
    {
        if (! $sourceId || mb_strlen($search) < 2) {
            return collect();
        }

        return Team::whereKeyNot($sourceId)->whereLike('name', '%'.$search.'%')
            ->orderBy('name')->orderBy('id')->limit(15)->get(['id', 'name']);
    }

    public function markRead(User $viewer, User|Team|TeamChatPair $participant, int $messageId): void
    {
        if (! $this->messages($viewer, $participant)->whereKey($messageId)->exists()) {
            return;
        }

        if ($participant instanceof Team) {
            TeamMembership::where([
                'team_id' => $participant->id, 'user_id' => $viewer->id, 'status' => 'active',
            ])->where('chat_last_read_id', '<', $messageId)->update(['chat_last_read_id' => $messageId]);

            return;
        }

        if ($participant instanceof TeamChatPair) {
            $key = ['team_chat_pair_id' => $participant->id, 'user_id' => $viewer->id];
            DB::table('team_chat_pair_reads')->insertOrIgnore($key + ['last_read_id' => $messageId]);
            DB::table('team_chat_pair_reads')->where($key)->where('last_read_id', '<', $messageId)
                ->update(['last_read_id' => $messageId]);

            return;
        }

        $viewer->receivedMessages()->where('sender_id', $participant->id)
            ->where('id', '<=', $messageId)->whereNull('read_at')->update(['read_at' => now()]);
    }

    private function interTeamInbox(User $viewer, string $search, string $filter, int $limit): Collection
    {
        $pairs = TeamChatPair::forMember($viewer)
            ->join('teams AS first_team', 'first_team.id', '=', 'team_chat_pairs.first_team_id')
            ->join('teams AS second_team', 'second_team.id', '=', 'team_chat_pairs.second_team_id')
            ->when($search !== '', fn ($query) => $query->where(fn ($names) => $names
                ->whereLike('first_team.name', '%'.$search.'%')->orWhereLike('second_team.name', '%'.$search.'%')))
            ->leftJoin('team_chat_pair_reads AS receipt', fn ($join) => $join
                ->on('receipt.team_chat_pair_id', '=', 'team_chat_pairs.id')
                ->where('receipt.user_id', $viewer->id))
            ->leftJoin('chat_messages AS last', 'last.id', '=', DB::raw('(SELECT MAX(id) FROM chat_messages WHERE team_chat_pair_id = team_chat_pairs.id)'))
            ->select('team_chat_pairs.id', 'first_team.name AS first_name', 'second_team.name AS second_name', 'last.message', 'last.created_at', 'last.sender_id')
            ->selectRaw("'team-pair' AS kind, NULL AS avatar, COALESCE(last.id, 0) AS last_id")
            ->selectSub(
                DB::table('chat_messages')->selectRaw('COUNT(*)')
                    ->whereColumn('team_chat_pair_id', 'team_chat_pairs.id')
                    ->whereRaw('id > COALESCE(receipt.last_read_id, 0)')
                    ->where('sender_id', '!=', $viewer->id),
                'unread',
            );

        return DB::query()->fromSub($pairs->toBase(), 'inter_team_threads')
            ->when($filter === 'unread', fn ($query) => $query->where('unread', '>', 0))
            ->orderByDesc('last_id')->orderBy('first_name')->orderBy('second_name')->orderBy('id')->limit($limit)->get()
            ->map(function ($thread) {
                $thread->name = $thread->first_name.' / '.$thread->second_name;

                return $thread;
            });
    }
}
