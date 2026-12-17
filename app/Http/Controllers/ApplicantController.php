<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Game;
use App\Models\User;
use App\Notifications\TeamNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class ApplicantController extends Controller
{
    public function store(Request $request, Game $game): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'full_name' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'location' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:5000',
            'resume_path' => 'nullable|file|mimes:pdf|max:2048',
        ]);
        $path = null;

        try {
            [$entry, $created] = DB::transaction(function () use ($game, $user, $data, $request, &$path) {
                $current = Game::lockForUpdate()->findOrFail($game->id);
                abort_if($current->user_id === $user->id, 403);
                $previous = $current->viewerRequests()->where('user_id', $user->id)->first();
                if ($previous) {
                    return [$previous, false];
                }
                $this->ensureOpen($current);
                if ($request->hasFile('resume_path')) {
                    $path = $request->file('resume_path')->store('resumes', 'public');
                    if (! $path) {
                        throw ValidationException::withMessages(['resume_path' => __('The attachment could not be uploaded.')]);
                    }
                }

                return [$current->applicants()->create([
                    ...$data,
                    'full_name' => $data['full_name'] ?? $user->name,
                    'contact_email' => $data['contact_email'] ?? $user->email,
                    'resume_path' => $path,
                    'user_id' => $user->id,
                    'accepted_at' => $current->instant_booking ? now() : null,
                ]), true];
            });
        } catch (Throwable $error) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $error;
        }

        if ($created) {
            $this->notify($game->user, $game, $entry->accepted_at ? 'A player joined' : 'New player request',
                $entry->accepted_at ? ':name joined :game.' : ':name wants to play in :game.', $user->name);
        }

        return back()->with('success', $entry->accepted_at ? __('You are in!') : __('Waiting for confirmation'));
    }

    public function approve(Request $request, Applicant $applicant): RedirectResponse
    {
        $game = $applicant->game;
        abort_unless($game->user_id === $request->user()->id, 403);
        $approved = DB::transaction(function () use ($game, $applicant) {
            $current = Game::lockForUpdate()->findOrFail($game->id);
            $entry = $current->applicants()->findOrFail($applicant->id);
            if ($entry->accepted_at || $current->confirmedPlayers()->where('user_id', $entry->user_id)->exists()) {
                return false;
            }
            $this->ensureOpen($current);
            $entry->update(['accepted_at' => now()]);

            return true;
        });

        if ($approved) {
            $this->notify($applicant->user, $game, 'You are in!', 'Your place in :game is confirmed.', $request->user()->name);
        }

        return back()->with('success', __('Player added.'));
    }

    public function destroy(Request $request, Applicant $applicant): RedirectResponse
    {
        $game = $applicant->game;
        $ownRequest = $applicant->user_id === $request->user()->id;
        abort_unless($ownRequest || $game->user_id === $request->user()->id, 403);
        $path = DB::transaction(function () use ($game, $applicant) {
            $current = Game::lockForUpdate()->findOrFail($game->id);
            $entry = $current->applicants()->findOrFail($applicant->id);
            $entry->delete();

            return $entry->resume_path;
        });

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return back()->with('success', $ownRequest ? __('Participation cancelled.') : __('Player removed.'));
    }

    private function ensureOpen(Game $game): void
    {
        if ($error = $game->bookingError()) {
            throw ValidationException::withMessages(['game' => $error]);
        }
    }

    private function notify(?User $recipient, Game $game, string $title, string $message, string $name): void
    {
        try {
            $recipient?->notify(new TeamNotification([
                'category' => 'game',
                'title' => $title,
                'message' => $message,
                'parameters' => ['game' => $game->title, 'name' => $name],
                'icon' => 'fa-user-plus',
                'url' => route('games.show', $game),
                'game_id' => $game->id,
                'actor_name' => $name,
            ]));
        } catch (Throwable $error) {
            report($error);
        }
    }
}
