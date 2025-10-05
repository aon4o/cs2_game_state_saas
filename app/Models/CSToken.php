<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\TokenCache;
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

    protected function casts(): array
    {
        return [
            'public' => 'boolean',
        ];
    }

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

    public function connectionInfo(): array
    {
        return [
            'bomb_planted_at' => TokenCache::getBombPlantedAt($this),
        ];
    }
}
