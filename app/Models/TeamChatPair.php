<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Query\Builder as QueryBuilder;

class TeamChatPair extends Model
{
    protected $fillable = ['first_team_id', 'second_team_id'];

    public function firstTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'first_team_id');
    }

    public function secondTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'second_team_id');
    }

    public function getNameAttribute(): string
    {
        return ($this->firstTeam?->name ?? 'Former team').' / '.($this->secondTeam?->name ?? 'Former team');
    }

    public function scopeForMember(Builder $query, User $viewer): Builder
    {
        return $query->whereExists(function (QueryBuilder $members) use ($viewer) {
            $members->from('team_memberships')->where('user_id', $viewer->id)->where('status', 'active')
                ->where(fn (QueryBuilder $teams) => $teams
                    ->whereColumn('team_id', 'team_chat_pairs.first_team_id')
                    ->orWhereColumn('team_id', 'team_chat_pairs.second_team_id'));
        });
    }

    public function activeMemberships(): Builder
    {
        return TeamMembership::whereIn('team_id', [$this->first_team_id, $this->second_team_id])
            ->where('status', 'active');
    }
}
