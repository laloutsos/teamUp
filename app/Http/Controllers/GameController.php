<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GameController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $games = Game::withParticipation(Auth::id())->latest()->paginate(21);

        return view('games.index')->with('games', $games);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $repeat = null;
        if ($request->filled('repeat')) {
            $repeat = Game::findOrFail($request->integer('repeat'));
            $this->authorize('update', $repeat);
        }

        return view('games.create', ['game' => $repeat, 'repeating' => $repeat !== null, 'editing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('repeat')) {
            $source = Game::findOrFail($request->integer('repeat'));
            $this->authorize('update', $source);
            $data = $request->validate([
                'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
                'player_slots' => [$source->player_slots === null ? 'required' : 'nullable', 'integer', 'between:1,100'],
            ]);
            $game = $source->replicate();
            $game->starts_at = $this->startDate($data['starts_at']);
            $game->player_slots = $data['player_slots'] ?? $source->player_slots;
            $game->save();
        } else {
            $game = Game::create($this->details($request) + ['user_id' => $request->user()->id]);
        }

        return to_route('games.show', $game)->with('success', __('Your game is ready.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game): View
    {
        $game = Game::withParticipation(Auth::id())->when(Auth::id() === $game->user_id, fn ($query) => $query->with('applicants'))->findOrFail($game->id);

        return view('games.show', compact('game'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game): View
    {
        $this->authorize('update', $game);

        return view('games.edit', compact('game'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Game $game): RedirectResponse
    {
        $this->authorize('update', $game);

        DB::transaction(function () use ($game, $request) {
            $current = Game::lockForUpdate()->findOrFail($game->id);
            $data = $this->details($request, $current);
            if ($data['player_slots'] !== null && $data['player_slots'] < $current->confirmedPlayers()->count()) {
                throw ValidationException::withMessages(['player_slots' => __('Keep enough places for confirmed players.')]);
            }
            $current->update($data);
        });

        return to_route('games.show', $game)->with('success', __('Game updated.'));
    }

    private function details(Request $request, ?Game $game = null): array
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:5000',
            'bet' => 'nullable|integer|min:0',
            'tags' => 'nullable|string|max:255',
            'game_type' => 'required|string|max:255',
            'competitive' => 'nullable|boolean',
            'more_information' => 'nullable|string|max:5000',
            'exact_location' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'starts_at' => [$game ? 'nullable' : 'required', 'date_format:Y-m-d\TH:i'],
            'player_slots' => [$game ? 'nullable' : 'required', 'integer', 'between:1,100'],
            'instant_booking' => 'nullable|boolean',
            'skill_level' => ['nullable', \Illuminate\Validation\Rule::in(Game::LEVELS)],
        ]);

        foreach (['description', 'exact_location', 'contact_email'] as $field) {
            $data[$field] = $data[$field] ?? '';
        }
        $data['bet'] = $data['bet'] ?? 0;
        $data['competitive'] = $request->boolean('competitive');
        $data['instant_booking'] = $request->boolean('instant_booking');
        $data['player_slots'] = $data['player_slots'] ?? $game?->player_slots;
        if ($data['instant_booking'] && $data['player_slots'] === null) {
            throw ValidationException::withMessages(['player_slots' => __('Set the number of open places for instant booking.')]);
        }
        $localStart = $data['starts_at'] ?? null;
        $data['starts_at'] = $game?->localStart()?->format('Y-m-d\TH:i') === $localStart
            ? $game?->starts_at : ($localStart ? $this->startDate($localStart) : null);
        $data['auto_title'] = blank($data['title'] ?? null);
        $data['title'] = $data['title'] ?? Str::limit($data['game_type'].' at '.($data['exact_location'] ?: $data['city']), 255, '');

        return $data;
    }

    private function startDate(string $value): Carbon
    {
        $start = Carbon::createFromFormat('!Y-m-d\TH:i', $value, config('app.game_timezone'));
        if ($start->format('Y-m-d\TH:i') !== $value || $start->isPast()) {
            throw ValidationException::withMessages(['starts_at' => __('Choose a valid date and time in the future.')]);
        }

        return $start->utc();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game): RedirectResponse
    {
        // Check if User is authorized
        $this->authorize('delete', $game);

        $game->delete();

        if ($game->team_logo && ! Game::where('team_logo', $game->team_logo)->exists()) {
            Storage::disk('public')->delete($game->team_logo);
        }

        // Check if the request came from the Dashboard
        if (request()->query('from') == 'dashboard') {
            return redirect()->route('dashboard.index')->with('success', __('Game Listing deleted successfully'));
        }

        return redirect()->route('games.index')->with('success', __('Game Listing deleted successfully'));
    }

    /**
     * Search Game Listings 
     * GET /games/search
     */
    /**
     * Search Game Listings 
     * GET /games/search
     */
    public function search(Request $request): View
    {
        $keywords = trim($request->input('keywords') ?? $request->input('search') ?? '');
        $location = trim($request->input('location', ''));

        $query = Game::withParticipation(Auth::id());

        if ($keywords !== '') {
            $sports = array_filter(Game::SPORTS, fn ($sport) => collect(['en', 'el'])->contains(
                fn ($locale) => str_contains(strtolower(Str::ascii(__($sport, [], $locale))), strtolower(Str::ascii($keywords))),
            ));

            $query->where(function ($q) use ($keywords, $sports) {
                $q->whereLike('title', "%{$keywords}%")
                    ->orWhereLike('description', "%{$keywords}%")
                    ->orWhereLike('tags', "%{$keywords}%")
                    ->orWhereLike('game_type', "%{$keywords}%")
                    ->orWhereLike('team_name', "%{$keywords}%")
                    ->orWhereLike('more_information', "%{$keywords}%")
                    ->orWhereLike('team_description', "%{$keywords}%")
                    ->orWhereIn('game_type', $sports);
            });
        }

        if ($location !== '') {
            $query->where(function ($q) use ($location) {
                $q->whereLike('city', "%{$location}%")
                    ->orWhereLike('exact_location', "%{$location}%");
            });
        }

        $games = $query->paginate(12)->appends($request->query());

        return view('games.index')->with('games', $games);
    }
}
