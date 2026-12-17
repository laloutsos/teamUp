<?php

namespace Tests\Feature;

use App\Chat\ChatThreads;
use App\Events\MessageSent;
use App\Livewire\Chat;
use App\Models\ChatMessage;
use App\Models\Team;
use App\Models\TeamChatPair;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_direct_messages_can_start_from_search_and_only_the_recipient_marks_them_read(): void
    {
        Event::fake([MessageSent::class]);
        $sender = User::factory()->create(['name' => 'Nikos']);
        $receiver = User::factory()->create(['name' => 'Maria']);
        $outsider = User::factory()->create();

        Livewire::actingAs($sender)->test(Chat::class)
            ->set('search', 'Mar')
            ->assertSee('Start a conversation')
            ->assertSee($receiver->name)
            ->call('selectConversation', 'direct', $receiver->id)
            ->set('newMessage', '  Ready for training?  ')
            ->call('sendMessage')
            ->assertHasNoErrors()
            ->assertSee('Ready for training?');

        $message = ChatMessage::sole();
        $this->assertSame($receiver->id, $message->receiver_id);
        $this->assertNull($message->read_at);
        Event::assertDispatched(MessageSent::class);
        $this->assertSame(['private-chat.'.$receiver->id], array_map(fn ($channel) => $channel->name, (new MessageSent($message))->broadcastOn()));

        Livewire::actingAs($outsider)->test(Chat::class)
            ->call('selectConversation', 'direct', $receiver->id)
            ->call('markRead', 'direct', $receiver->id, $message->id)
            ->assertDontSee('Ready for training?');
        $this->assertNull($message->fresh()->read_at);

        Livewire::actingAs($receiver)->test(Chat::class)
            ->set('filter', 'unread')
            ->assertSee('Unread messages:')
            ->call('selectConversation', 'direct', $sender->id)
            ->call('markRead', 'direct', $sender->id, $message->id)
            ->assertDontSee('Unread messages:');
        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_team_history_is_paginated_and_pending_or_removed_members_cannot_read_or_send(): void
    {
        Event::fake([MessageSent::class]);
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $pending = User::factory()->create();
        $team = Team::create(['created_by' => $owner->id, 'name' => 'Trail Crew', 'sport' => 'football']);
        $team->memberships()->create(['user_id' => $owner->id, 'role' => 'owner', 'status' => 'active']);
        $membership = $team->memberships()->create(['user_id' => $member->id, 'role' => 'member', 'status' => 'active']);
        $team->memberships()->create(['user_id' => $pending->id, 'role' => 'member', 'status' => 'pending']);

        $team->chatMessages()->create(['sender_id' => $owner->id, 'message' => 'First private team message']);
        for ($number = 1; $number <= 30; $number++) {
            $latest = $team->chatMessages()->create(['sender_id' => $owner->id, 'message' => 'Practice update '.$number]);
        }

        $component = Livewire::actingAs($member)->test(Chat::class)
            ->call('selectConversation', 'team', $team->id)
            ->assertDontSee('First private team message')
            ->assertSee('Practice update 30')
            ->call('loadOlder')
            ->assertSee('First private team message')
            ->call('markRead', 'team', $team->id, $latest->id);
        $this->assertEquals($latest->id, $membership->fresh()->chat_last_read_id);
        $component->set('newMessage', 'See you there')->call('sendMessage')->assertHasNoErrors();
        $message = ChatMessage::latest('id')->firstOrFail();
        $this->assertSame($team->id, $message->team_id);
        $this->assertNull($message->receiver_id);
        $this->assertSame(['private-chat.'.$owner->id], array_map(fn ($channel) => $channel->name, (new MessageSent($message))->broadcastOn()));

        $membership->delete();
        $component->set('newMessage', 'Try after removal')->call('sendMessage')
            ->assertHasErrors('newMessage')->assertDontSee('First private team message');
        Livewire::actingAs($pending)->test(Chat::class)->call('selectConversation', 'team', $team->id)
            ->assertHasErrors('thread')->assertDontSee('Practice update 30');
        $this->assertDatabaseCount('chat_messages', 32);
    }

    public function test_a_resubmitted_draft_does_not_create_a_duplicate_message(): void
    {
        Event::fake([MessageSent::class]);
        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $this->actingAs($sender);
        $chat = new Chat;
        $chat->selectConversation('direct', $receiver->id);
        $retry = clone $chat;

        foreach ([$chat, $retry] as $request) {
            $request->newMessage = 'One message';
            $request->sendMessage();
        }

        $this->assertDatabaseCount('chat_messages', 1);
        $this->assertCount(1, app(ChatThreads::class)->inbox($sender, '', 'all', 30));
    }

    public function test_two_teams_share_one_conversation_and_only_active_members_can_access_it(): void
    {
        Event::fake([MessageSent::class]);
        $firstOwner = User::factory()->create();
        $secondOwner = User::factory()->create();
        $secondMember = User::factory()->create();
        $outsider = User::factory()->create();
        $firstTeam = Team::create(['created_by' => $firstOwner->id, 'name' => 'Green Runners', 'sport' => 'football']);
        $secondTeam = Team::create(['created_by' => $secondOwner->id, 'name' => 'City Runners', 'sport' => 'football']);
        $firstTeam->memberships()->create(['user_id' => $firstOwner->id, 'role' => 'owner', 'status' => 'active']);
        $secondTeam->memberships()->create(['user_id' => $secondOwner->id, 'role' => 'owner', 'status' => 'active']);
        $secondTeam->memberships()->create(['user_id' => $secondMember->id, 'role' => 'member', 'status' => 'active']);

        Livewire::actingAs($firstOwner)->test(Chat::class)
            ->set('search', 'City Runners')
            ->assertSee('Start a chat between teams')
            ->assertSee('City Runners')
            ->call('startTeamChat', $secondTeam->id)
            ->set('newMessage', 'Ready for the match?')
            ->call('sendMessage')
            ->assertHasNoErrors();

        $message = ChatMessage::sole();
        $pair = TeamChatPair::sole();
        $this->assertSame($pair->id, $message->team_chat_pair_id);
        $this->assertEqualsCanonicalizing(
            ['private-chat.'.$secondOwner->id, 'private-chat.'.$secondMember->id],
            array_map(fn ($channel) => $channel->name, (new MessageSent($message))->broadcastOn()),
        );

        Livewire::actingAs($secondOwner)->test(Chat::class)->call('startTeamChat', $firstTeam->id)
            ->assertSee('Ready for the match?');
        $this->assertDatabaseCount('team_chat_pairs', 1);
        Livewire::actingAs($secondMember)->test(Chat::class)->set('filter', 'unread')
            ->assertSee('Unread messages:')
            ->call('selectConversation', 'team-pair', $pair->id)
            ->call('markRead', 'team-pair', $pair->id, $message->id)
            ->assertDontSee('Unread messages:');
        Livewire::actingAs($outsider)->test(Chat::class)
            ->set('sourceTeamId', $firstTeam->id)
            ->call('startTeamChat', $secondTeam->id)->assertHasErrors('teamChat')
            ->call('selectConversation', 'team-pair', $pair->id)->assertHasErrors('thread')
            ->assertDontSee('Ready for the match?');
    }
}
