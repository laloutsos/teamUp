<?php

namespace App\Events;

use App\Models\ChatMessage;
use App\Models\TeamMembership;
use App\Models\TeamChatPair;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(public ChatMessage $message) {}

    public function broadcastOn(): array
    {
        if ($this->message->receiver_id !== null) {
            return [new PrivateChannel('chat.'.$this->message->receiver_id)];
        }

        $members = $this->message->team_chat_pair_id
            ? TeamChatPair::find($this->message->team_chat_pair_id)?->activeMemberships()
            : TeamMembership::where('team_id', $this->message->team_id)->where('status', 'active');

        return $members?->distinct()
            ->where('user_id', '!=', $this->message->sender_id)
            ->pluck('user_id')
            ->map(fn ($id) => new PrivateChannel('chat.'.$id))
            ->all() ?? [];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [];
    }
}
