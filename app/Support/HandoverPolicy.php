<?php

namespace App\Support;

use App\Models\AdminSetting;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * The handover rules, in one place, all of them steward-controlled.
 *
 * Nothing here is a magic number in a controller: the methods a donor may pick, how much
 * notice the platform needs, how far ahead a date may be set, how long a slot lasts, how
 * long a gift stays public before it expires — each is an `admin_settings` row with a
 * default that the steward can change on /admin/general-settings.
 *
 * The defaults are the ones the steward chose: all three methods on, 2 hours of notice,
 * 14 days ahead, 30-minute slots, 7 days until an unclaimed gift expires.
 */
class HandoverPolicy
{
    /** method key => [Bangla label, English label, icon] */
    public const METHODS = [
        'direct' => ['সরাসরি হস্তান্তর', 'In-person handover', 'handshake'],
        'courier' => ['কুরিয়ার', 'Courier', 'local_shipping'],
        'hub' => ['নিকটস্থ সেফ হাব', 'Safe hub', 'location_on'],
    ];

    /** Read a setting with the platform default applied. */
    protected static function setting(string $key, mixed $default): mixed
    {
        $value = AdminSetting::remembered('handover.'.$key, $default);

        // `remembered` caches whatever was stored; an empty string means "not set yet".
        return ($value === null || $value === '') ? $default : $value;
    }

    /** The methods the steward has left switched on, in a stable order. */
    public static function methods(): array
    {
        $enabled = (array) self::setting('methods', ['direct', 'courier', 'hub']);

        return array_values(array_filter(array_keys(self::METHODS), fn ($m) => in_array($m, $enabled, true)));
    }

    public static function allows(string $method): bool
    {
        return in_array($method, self::methods(), true);
    }

    public static function defaultMethod(): string
    {
        $default = (string) self::setting('default_method', 'hub');

        return self::allows($default) ? $default : (self::methods()[0] ?? 'hub');
    }

    public static function minNoticeHours(): int
    {
        return max(0, (int) self::setting('min_notice_hours', 2));
    }

    public static function maxDaysAhead(): int
    {
        return max(1, (int) self::setting('max_days_ahead', 14));
    }

    public static function slotMinutes(): int
    {
        return max(5, (int) self::setting('slot_minutes', 30));
    }

    /** Does the donor's date have to fall inside the policy window? (The steward decides.) */
    public static function dateRequired(): bool
    {
        return (bool) self::setting('date_required', true);
    }

    public static function rescheduleAllowed(): bool
    {
        return (bool) self::setting('reschedule_allowed', true);
    }

    public static function maxReschedules(): int
    {
        return max(0, (int) self::setting('max_reschedules', 3));
    }

    /** How long an unclaimed (or uncollected) gift stays public before it expires. */
    public static function expiryDays(): int
    {
        return max(1, (int) self::setting('expiry_days', 7));
    }

    /** Everything the views and the forms need, in one array. */
    public static function all(): array
    {
        return [
            'methods' => self::methods(),
            'default_method' => self::defaultMethod(),
            'min_notice_hours' => self::minNoticeHours(),
            'max_days_ahead' => self::maxDaysAhead(),
            'slot_minutes' => self::slotMinutes(),
            'date_required' => self::dateRequired(),
            'reschedule_allowed' => self::rescheduleAllowed(),
            'max_reschedules' => self::maxReschedules(),
            'expiry_days' => self::expiryDays(),
        ];
    }

    // ---------------------------------------------------------------- windows

    /** The earliest moment a handover may be planned for. */
    public static function earliest(): Carbon
    {
        return now()->addHours(self::minNoticeHours());
    }

    /** The latest moment a handover may be planned for. */
    public static function latest(): Carbon
    {
        return now()->addDays(self::maxDaysAhead())->endOfDay();
    }

    /**
     * The slots a date offers, generated from the policy: from the earliest allowed moment
     * to the end of that day, in `slot_minutes` steps. A date outside the window returns an
     * empty list, which is the honest answer — the form then says why.
     */
    public static function slotsFor(CarbonInterface|string $date): array
    {
        $day = Carbon::parse($date)->startOfDay();
        $step = self::slotMinutes();

        $start = $day->copy()->startOfDay();
        if ($start->lt(self::earliest())) {
            $start = self::earliest()->copy()->startOfDay();
        }

        if ($day->copy()->endOfDay()->lt(self::earliest()) || $day->copy()->startOfDay()->gt(self::latest())) {
            return [];
        }

        $slots = [];
        $cursor = $start->copy()->addMinutes(self::minutesUntilSlot($start));
        $endOfDay = $day->copy()->endOfDay();

        while ($cursor->lte($endOfDay) && count($slots) < 96) {
            if ($cursor->gte(self::earliest()) && $cursor->lte(self::latest())) {
                $slots[] = $cursor->copy();
            }
            $cursor->addMinutes($step);
        }

        return $slots;
    }

    /** Round up to the next whole slot, so a generated slot is never "14:07". */
    protected static function minutesUntilSlot(Carbon $moment): int
    {
        $step = self::slotMinutes();
        $remainder = $moment->minute % $step;

        return $remainder === 0 ? 0 : $step - $remainder;
    }

    /** A human sentence for the date window, printed under the field. */
    public static function windowLabel(): string
    {
        return 'অন্তত '.self::minNoticeHours().' ঘণ্টা পরে, সর্বোচ্চ '.self::maxDaysAhead()
            .' দিন পর্যন্ত · '.self::slotMinutes().' মিনিটের স্লট';
    }

    /** The deadline that follows a scheduled moment: the slot plus the expiry window. */
    public static function deadlineFor(CarbonInterface $scheduledAt): Carbon
    {
        return Carbon::parse($scheduledAt)->copy()->addDays(self::expiryDays())->endOfDay();
    }
}
