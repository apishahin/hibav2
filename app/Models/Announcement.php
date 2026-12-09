<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * ধাপ A5 — one announcement, and the rules that decide who sees it.
 *
 * A steward writes the words; this class holds the shape of everything around them. The business
 * rule that matters most is not in here though — it is in AnnouncementPresenter, which decides
 * *whether* a single announcement may be shown on this page, to this visitor, right now.
 *
 * Two separate things are deliberately NOT columns here:
 *
 *   · "reach / clicks / dismissals" — those live in `announcement_events`, one row per thing that
 *     actually happened. A counter column would have been one number to trust; the events are
 *     something that can be re-counted, and the analytics that will come later need to know *who*.
 *   · "has this visitor already dismissed it" — that is a per-visitor fact, and a visitor may be a
 *     guest with no row in `users`. It lives in `announcement_dismissals`, keyed by user id when
 *     signed in and by a salted anonymous token otherwise.
 */
class Announcement extends Model
{
    /** The four shapes it can take. A sheet is a modal with a different dress, not a new type. */
    public const KINDS = [
        'modal' => 'Modal (centre)',
        'banner' => 'Top banner (thin strip)',
        'sheet' => 'Bottom sheet (phones)',
        'toast' => 'Toast (corner)',
    ];

    /** What a visitor can do about it. */
    public const AUDIENCES = [
        'everyone' => 'সবাই',
        'guest' => 'শুধু অতিথি',
        'member' => 'শুধু লগইন করা সদস্য',
        'steward' => 'শুধু স্টুয়ার্ড',
    ];

    /**
     * Pages it can be pinned to. Deliberately a whitelist of route names, not a free-text path:
     * the same reason the home-page buttons are a whitelist. A typo here should be a validation
     * error in the panel, not a popup that quietly never appears (or appears everywhere).
     */
    public const PAGES = [
        'home' => 'হোম',
        'listings.index' => 'উপহারের তালিকা',
        'listings.show.slug' => 'একটি উপহারের পাতা',
        'listings.create' => 'উপহার দেওয়ার ফর্ম',
        'catalog.index' => 'ক্যাটালগ',
        'campaigns.index' => 'ক্যাম্পেইন',
        'stories.index' => 'গল্পের দেয়াল',
        'impact.index' => 'প্রভাবের হিসাব',
        'hubs.map' => 'সেফ হাবের ম্যাপ',
        'safety.index' => 'নিরাপত্তা',
        'dashboard' => 'ড্যাশবোর্ড',
        'saved.index' => 'সংরক্ষিত',
        'messages.index' => 'বার্তা',
        'notifications.index' => 'নোটিফিকেশন',
        'profile.show' => 'প্রোফাইল',
        'requests.index' => 'আবেদনের তালিকা',
        'login' => 'লগইন',
        'register' => 'রেজিস্টার',
    ];

    /**
     * Pages where a popup must never appear, whatever the rules say. Some of these are in PAGES
     * above so a steward can see the choice and be told why it will be ignored; the handover and
     * the give-an-item flow are the ones that really matter — a member in the middle of a PIN or a
     * form is not a person to interrupt.
     */
    public const NEVER = ['listings.create', 'handovers.stage', 'handovers.protocol', 'handovers.verify'];

    protected $fillable = [
        'name', 'is_active', 'kind', 'priority',
        'title_bn', 'title_en', 'body_bn', 'body_en',
        'image', 'primary_label_bn', 'primary_label_en', 'primary_route',
        'secondary_label_bn', 'secondary_label_en', 'secondary_route',
        'dismiss_label_bn', 'dismiss_label_en',
        'audience', 'pages_on', 'pages_off',
        'first_visit_only', 'delay_seconds', 'scroll_percent',
        'frequency_hours', 'max_views', 'once_per_session',
        'starts_at', 'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'priority' => 'integer',
            'first_visit_only' => 'boolean',
            'delay_seconds' => 'integer',
            'scroll_percent' => 'integer',
            'frequency_hours' => 'integer',
            'max_views' => 'integer',
            'once_per_session' => 'boolean',
            'pages_on' => 'array',
            'pages_off' => 'array',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(AnnouncementEvent::class);
    }

    /** A launch with no end date is not a launch, it is a permanent banner. Clamped, not refused. */
    public function scopeLive($query)
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    public function isLive(): bool
    {
        if (! $this->is_active) {
            return false;
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        return ! ($this->ends_at && $this->ends_at->isPast());
    }

    /** Words in the reader's language, falling back to the other one rather than to nothing. */
    public function text(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        // Anything that is neither is not a language choice - treat it as unset, so the
        // announcement falls back to the other column instead of printing an empty heading.
        if (! in_array(substr($locale, 0, 2), ['bn', 'en'], true)) {
            $locale = 'bn';
        }
        $short = str_starts_with($locale, 'bn') ? 'bn' : 'en';
        $other = $short === 'bn' ? 'en' : 'bn';

        return $this->{$field.'_'.$short} ?: $this->{$field.'_'.$other};
    }

    /** Where its buttons go. A route name that no longer exists is not rendered at all. */
    public function target(?string $routeName): ?string
    {
        return $routeName && \Illuminate\Support\Facades\Route::has($routeName)
            ? route($routeName)
            : null;
    }
}
