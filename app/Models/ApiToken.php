<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * v2 screen 51 — a partner API token.
 *
 * Issuing returns the plain-text token exactly once; from then on only its hash
 * exists. `findByToken()` is what the API middleware uses, and it refuses
 * revoked or expired rows so a revoke takes effect on the very next request.
 */
class ApiToken extends Model
{
    protected $fillable = [
        'name', 'prefix', 'token_hash', 'abilities', 'created_by',
        'last_used_at', 'expires_at', 'revoked_at', 'revoked_reason',
    ];

    protected function casts(): array
    {
        return [
            'abilities' => 'array',
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    /** The read-only scopes this build actually exposes, with honest descriptions. */
    public const ABILITIES = [
        'gifts:read' => ['Gifts & listings', 'সক্রিয় উপহার তালিকা পড়া', 'Read published listings: title, category, area, weight.'],
        'hubs:read' => ['Safe hubs', 'সেফ হাব ডিরেক্টরি পড়া', 'Read the safe-hub directory: name, ward, gate, daylight score.'],
        'stats:read' => ['Impact stats', 'সার্বিক ইমপ্যাক্ট পরিসংখ্যান পড়া', 'Read aggregate counters: gifts, handovers, members, waste diverted.'],
        'requests:read' => ['Wish requests', 'কমিউনিটি উইশ তালিকা পড়া', 'Read open wishes: title, area, urgency.'],
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isActive(): bool
    {
        return $this->revoked_at === null
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }

    /** e.g. "hiba_3f9a1c2b…" — what the list screen prints instead of the token. */
    public function masked(): string
    {
        return $this->prefix.'…';
    }

    /**
     * Issue a token. Returns [plainText, model] — the plain text is never stored.
     *
     * @param  array<int, string>  $abilities
     * @return array{0: string, 1: self}
     */
    public static function issue(string $name, array $abilities, ?int $createdBy, ?\DateTimeInterface $expiresAt): array
    {
        $plain = 'hiba_'.bin2hex(random_bytes(20));

        $token = static::create([
            'name' => $name,
            'prefix' => substr($plain, 0, 12),
            'token_hash' => hash('sha256', $plain),
            'abilities' => array_values($abilities),
            'created_by' => $createdBy,
            'expires_at' => $expiresAt,
        ]);

        return [$plain, $token];
    }

    /** The token a bearer header maps to, or null when unknown/revoked/expired. */
    public static function findByToken(string $plain): ?self
    {
        $token = static::where('token_hash', hash('sha256', $plain))->first();

        return $token && $token->isActive() ? $token : null;
    }

    public function hasAbility(string $ability): bool
    {
        return in_array($ability, (array) $this->abilities, true);
    }
}
