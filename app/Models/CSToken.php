<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Random\RandomException;

class CSToken extends Model
{
    use HasFactory;

    protected $table = 'cs_tokens';

    protected $fillable = [
        'user_id',
        'name',
        'token',
        'public',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @throws RandomException
     */
    public static function generate(): string
    {
        do {
            $token = bin2hex(random_bytes(32));
        } while (self::where('token', $token)->exists());

        return $token;
    }

    public static function gameIntegrationData(): array
    {
        return [
            'map_round_wins', // history of round wins
            'map', // mode, map, phase, team scores
            'player_id', // steamid
            'player_match_stats', // scoreboard info
            'player_state', // armor, flashed, equip_value, health, etc.
            'player_weapons', // list of player weapons and weapon state
            'provider', // info about the game providing info
            'round', // round phase and the winning team

            // Below this line must be spectating or observing
            // 'allgrenades' // grenade effecttime, lifetime, owner, position, type, velocity
            // 'allplayers_id' // the steam id of each player
            // 'allplayers_match_stats' // the scoreboard info for each player
            // 'allplayers_position' // player_position but for each player
            // 'allplayers_state' // the player_state for each player
            // 'allplayers_weapons' // the player_weapons for each player
            // 'bomb' // location of the bomb, who's carrying it, dropped or not
            // 'phase_countdowns' // time remaining in tenths of a second, which phase
            // 'player_position' // forward direction, position for currently spectated player
        ];
    }
}
