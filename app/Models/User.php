<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'ward_id', 'phone_proxy_token', 'karma_points',
        'xp_points', 'civic_tier', 'dignity_score', 'gifts_given_count', 'duas_received_count',
        'waste_diverted_kg', 'is_active_mediator', 'mediator_license_id', 'mediator_verified_at',
        'role', 'avatar_initial', 'area', 'phone', 'bio', 'trust_label',
        // step B: the location tree, the privacy-safe coordinates and the new profile fields
        'location_id', 'latitude', 'longitude', 'name_bn',
        // step O: the member's language ('en' | 'bn' | null = follow the platform default)
        'locale',
    ];

    protected $hidden = [
        'password', 'remember_token', 'phone',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mediator_verified_at' => 'datetime',
            // v2 screen 38: suspension is a decision with a reason, not just a label.
            'suspended_at' => 'datetime',
            'password' => 'hashed',
            'is_active_mediator' => 'boolean',
            // v2 screen 47: every login can cost an SMS/OTP, so staying signed in
            // is the remembered default rather than an opt-in.
            'stay_signed_in' => 'boolean',
            'waste_diverted_kg' => 'decimal:2',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /** ধাপ B — the tree node this member lives in (falls back to the legacy `area` text). */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class, 'requester_id');
    }

    public function savedGifts(): HasMany
    {
        return $this->hasMany(SavedGift::class);
    }

    public function receivedGratitude(): HasMany
    {
        return $this->hasMany(GratitudeNote::class, 'recipient_id');
    }

    public function authoredGratitude(): HasMany
    {
        return $this->hasMany(GratitudeNote::class, 'author_id');
    }


    public function hibaNotifications(): HasMany
    {
        return $this->hasMany(HibaNotification::class);
    }

    public function unreadNotificationsCount(): int
    {
        return $this->hibaNotifications()->where('is_read', false)->count();
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'giver_id')
            ->orWhere('recipient_id', $this->id);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    /**
     * ধাপ A8 — may this account stand inside the panel at all?
     *
     * `isAdmin()` answers "is this one of the two roles the app shipped with". A role invented on
     * the Roles screen is neither of those, so the gate has to ask a different question: does this
     * role exist in the roles table, and does it open anything? Everything *inside* the panel is
     * still decided per area by RoleGate.
     */
    public function hasPanelRole(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $role = \App\Support\RoleGate::role($this);

        return $role !== null && $role->areas() !== [];
    }

    public function isSteward(): bool
    {
        return in_array($this->role, ['steward', 'admin', 'super_admin'], true);
    }

    /**
     * The Bangla glyph rendered inside the circular avatar on gift cards.
     * Falls back to the first letter of the name when no explicit glyph is set.
     */
    public function avatarGlyph(): string
    {
        if (filled($this->avatar_initial)) {
            return $this->avatar_initial;
        }

        return mb_substr($this->name, 0, 1);
    }

    /**
     * Trust line shown under a giver's name, e.g. "Top Giver ⭐ • 42 shared".
     *
     * ধাপ L: the stored value is not safely printable on its own — the seeder writes emoji
     * (⭐ ✓ 🏅), the letter-spaced UI font draws some of those as an empty box ("Top Giver □"),
     * and the same column doubles as the suspension flag ("suspended"). One translator here
     * means every surface says the same true thing.
     */
    public function trustLine(): string
    {
        $icons = [
            '⭐' => ' <span class="material-symbols-outlined text-[12px] align-middle text-secondary" aria-hidden="true">star</span>',
            '✓' => ' <span class="material-symbols-outlined text-[12px] align-middle text-primary" aria-hidden="true">verified</span>',
            '🏅' => ' <span class="material-symbols-outlined text-[12px] align-middle text-tertiary" aria-hidden="true">military_tech</span>',
        ];

        if ($this->trust_label === 'suspended') {
            return 'স্থগিত অ্যাকাউন্ট';
        }

        if (filled($this->trust_label)) {
            return strtr(e($this->trust_label), $icons);
        }

        return 'যাচাইকৃত প্রতিবেশী • '.$this->gifts_given_count.'টি শেয়ার';
    }

    public function xpPercent(): int
    {
        return max(0, min(100, (int) $this->xp_points));
    }
}
