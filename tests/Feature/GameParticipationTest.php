<?php

namespace Tests\Feature;

use App\Models\Applicant;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class GameParticipationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_player_can_join_from_the_card_and_the_organizer_controls_confirmation(): void
    {
        Notification::fake();
        $organizer = User::factory()->create();
        $player = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($organizer)->post(route('games.store'), $this->details())->assertSessionHasNoErrors();
        $game = Game::sole();
        $this->assertSame('Football at Toumba', $game->title);
        $this->assertTrue($game->auto_title);
        $this->assertSame(1, $game->remainingSlots());

        $this->actingAs($player)->get(route('games.index'))->assertOk()->assertSee('I want to play');
        $this->post(route('applicant.store', $game))->assertSessionHasNoErrors();
        $this->post(route('applicant.store', $game))->assertSessionHasNoErrors();
        $request = Applicant::sole();
        $this->assertNull($request->accepted_at);
        $this->assertSame($player->email, $request->contact_email);
        $this->get(route('games.index'))->assertSee('Waiting for confirmation');

        $this->actingAs($other)->patch(route('applicant.approve', $request))->assertForbidden();
        $this->delete(route('applicant.destroy', $request))->assertForbidden();
        $this->actingAs($organizer)->get(route('games.show', $game))->assertOk()->assertSee('Add player');
        $this->patch(route('applicant.approve', $request))->assertSessionHasNoErrors();
        $this->assertSame(0, $game->fresh()->remainingSlots());
        $this->actingAs($player)->get(route('games.show', $game))->assertOk()->assertSee('Chat with the organizer');
        $this->delete(route('applicant.destroy', $request))->assertSessionHasNoErrors();
        $this->assertSame(1, $game->fresh()->remainingSlots());
    }

    public function test_instant_booking_respects_capacity_and_repeating_a_game_copies_only_its_details(): void
    {
        Notification::fake();
        $organizer = User::factory()->create();
        $player = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($organizer)->post(route('games.store'), $this->details() + ['instant_booking' => true]);
        $game = Game::sole();

        $this->actingAs($player)->post(route('applicant.store', $game), ['message' => 'I can bring a ball.'])
            ->assertSessionHasNoErrors();
        $this->assertNotNull(Applicant::sole()->accepted_at);
        $this->actingAs($other)->post(route('applicant.store', $game))->assertSessionHasErrors('game');
        $this->get(route('games.create', ['repeat' => $game->id]))->assertForbidden();
        $this->actingAs($organizer)->get(route('games.create', ['repeat' => $game->id]))->assertOk()->assertSee('Organize it again');
        $this->post(route('games.store'), [
            'repeat' => $game->id,
            'starts_at' => now(config('app.game_timezone'))->addDays(3)->format('Y-m-d\TH:i'),
        ])->assertSessionHasNoErrors();

        $copy = Game::whereKeyNot($game->id)->sole();
        $this->assertSame($game->title, $copy->title);
        $this->assertTrue($copy->instant_booking);
        $this->assertEquals(1, $copy->remainingSlots());
        $this->assertNotEquals($game->starts_at, $copy->starts_at);
        $this->assertDatabaseCount('applicants', 1);
    }

    private function details(): array
    {
        return [
            'game_type' => 'Football',
            'city' => 'Toumba',
            'starts_at' => now(config('app.game_timezone'))->addDay()->format('Y-m-d\TH:i'),
            'player_slots' => 1,
        ];
    }
}
