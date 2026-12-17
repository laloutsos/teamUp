<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory as FactoriesHasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Game extends Model
{
    use FactoriesHasFactory;

    public const SPORTS = ['Football', 'Basketball', 'Volleyball', 'Tennis', 'Other'];

    public const LEVELS = ['All levels', 'Beginner', 'Intermediate', 'Advanced'];

    protected $table = 'game_listings';

    protected $fillable = [
        'title',
        'description',
        'bet',
        'tags',
        'game_type',
        'competitive',
        'more_information',
        'city',
        'exact_location',
        'contact_email',
        'contact_phone',
        'user_id',
        'team_name',
        'team_description',
        'team_logo',
        'starts_at',
        'player_slots',
        'instant_booking',
        'auto_title',
        'skill_level',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'player_slots' => 'integer',
            'instant_booking' => 'boolean',
            'auto_title' => 'boolean',
            'competitive' => 'boolean',
        ];
    }

    public function scopeWithParticipation(Builder $query, ?int $viewerId): Builder
    {
        return $query->withCount('confirmedPlayers')->when($viewerId, fn (Builder $games) => $games->with([
            'viewerRequests' => fn (HasMany $requests) => $requests->where('user_id', $viewerId),
        ]));
    }

    public function viewerRequests(): HasMany
    {
        return $this->applicants()->orderByRaw('CASE WHEN accepted_at IS NULL THEN 1 ELSE 0 END')->orderBy('id');
    }

    public function confirmedPlayers(): HasMany
    {
        return $this->applicants()->whereNotNull('accepted_at');
    }

    public function remainingSlots(): ?int
    {
        return $this->player_slots === null ? null : max(0, $this->player_slots - ($this->confirmed_players_count ?? $this->confirmedPlayers()->count()));
    }

    public function hasStarted(): bool
    {
        return $this->starts_at?->isPast() ?? false;
    }

    public function bookingError(): ?string
    {
        return match (true) {
            $this->hasStarted() => __('This game has already started.'),
            $this->remainingSlots() === 0 => __('This game is full.'),
            default => null,
        };
    }

    public function displayTitle(): string
    {
        return $this->auto_title
            ? __(':sport at :place', ['sport' => __($this->game_type), 'place' => $this->exact_location ?: $this->city])
            : $this->title;
    }

    public function localStart(): ?\Illuminate\Support\Carbon
    {
        return $this->starts_at?->copy()->setTimezone(config('app.game_timezone'));
    }

    // Relation to user 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relation to Bookmarks

    public function bookmarkedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'game_user_bookmarks')->withTimestamps();
    }

    // Relation to applicants
    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }
}
