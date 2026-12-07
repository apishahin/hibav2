<?php

namespace App\Support;

use App\Models\AdminSetting;
use App\Models\Handover;
use App\Models\Request as GiftRequest;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * ধাপ F — how many gifts one member may ask for.
 *
 * Every rule here is the steward's, stored in `admin_settings` under `requests.*`, and every path
 * that can create a request asks this class first (gift page, pass/claim page, catalogue card,
 * public modal). A screen may also ask `preview()` so it can explain the limit before it is hit.
 *
 * The shape of the rule, in order of precedence for one member on one day:
 *
 *   1. block_while_open — a handover that is `scheduled|in_progress` stops new requests outright
 *   2. give_to_get     — "ask for one only after you have given one" (ratio, optionally)
 *   3. window limits   — a from/to date range may cap that whole window ("৫ দিনে ১টি",
 *                        "১–৫ তারিখে ২টি")
 *   4. date limits     — one exact date ("১০ ডিসেম্বর ৫টি")
 *   5. weekday limits  — every Friday, or every Shonibar ("শুক্রবার ৩টি", a reusable weekly rule)
 *   6. daily max       — the fallback for any day no rule names
 *   7. tier overrides  — the same rules, per civic tier, if the steward filled any in
 *
 * A limit of 0 that came from an explicit rule means "closed that day"; a missing rule means "the
 * next rule up applies". Cancelled and withdrawn requests never count, and a request already made
 * for the same gift is never blocked twice.
 */
class RequestLimit
{
    /** Both dates in this class are Asia/Dhaka dates, the way members read a day. */
    public const COUNT_STATUSES = ['pending', 'approved'];

    public static function all(): array
    {
        return [
            'enabled' => self::enabled(),
            'mode' => self::mode(),
            'daily_max' => self::dailyMax(),
            'date_limits' => self::dateLimits(),
            'window_limits' => self::windowLimits(),
            'weekday_limits' => self::weekdayLimits(),
            'block_while_handover_open' => self::blocksWhileOpen(),
            'count_status' => self::countStatus(),
            'give_to_get' => self::giveToGet(),
            'given_ratio' => self::givenRatio(),
            'tier_limits' => self::tierLimits(),
        ];
    }

    // ------------------------------------------------------------------ settings

    public static function enabled(): bool
    {
        return (bool) AdminSetting::remembered('requests.limit_enabled', true);
    }

    /** 'daily' · 'dates' · 'both' — kept for the steward's UI, the resolver reads all lists anyway. */
    public static function mode(): string
    {
        $mode = (string) AdminSetting::remembered('requests.mode', 'both');

        return in_array($mode, ['daily', 'dates', 'both'], true) ? $mode : 'both';
    }

    public static function dailyMax(): int
    {
        return max(0, (int) AdminSetting::remembered('requests.daily_max', 2));
    }

    /** ["2026-12-10" => 5, ...] — one exact date. */
    public static function dateLimits(): array
    {
        return self::cleanMap(AdminSetting::remembered('requests.date_limits', []), 'date');
    }

    /** [{from: '2026-12-10', to: '2026-12-14', max: 1}, ...] — a slice of days, one allowance. */
    public static function windowLimits(): array
    {
        $rows = AdminSetting::remembered('requests.window_limits', []);
        if (is_string($rows)) {
            $rows = json_decode($rows, true) ?: [];
        }

        $out = [];
        foreach ((array) $rows as $row) {
            if (! is_array($row) || empty($row['from']) || empty($row['to'])) {
                continue;
            }
            try {
                $from = Carbon::parse($row['from'], 'Asia/Dhaka')->startOfDay();
                $to = Carbon::parse($row['to'], 'Asia/Dhaka')->startOfDay();
            } catch (\Throwable) {
                continue;
            }
            if ($to->lt($from)) {
                continue;
            }
            $out[] = [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'max' => max(0, (int) ($row['max'] ?? 0)),
            ];
        }

        return $out;
    }

    /** [0 => 1, 5 => 3] — Sunday..Saturday, applied on every matching weekday. */
    public static function weekdayLimits(): array
    {
        $rows = AdminSetting::remembered('requests.weekday_limits', []);
        if (is_string($rows)) {
            $rows = json_decode($rows, true) ?: [];
        }

        $out = [];
        foreach ((array) $rows as $day => $max) {
            $day = (int) $day;
            if ($day < 0 || $day > 6 || $max === null || $max === '') {
                continue;
            }
            $out[$day] = max(0, (int) $max);
        }

        return $out;
    }

    public static function blocksWhileOpen(): bool
    {
        return (bool) AdminSetting::remembered('requests.block_while_handover_open', true);
    }

    /** Which request rows are counted: 'pending_approved' | 'pending' | 'active'. */
    public static function countStatus(): string
    {
        $value = (string) AdminSetting::remembered('requests.count_status', 'pending_approved');

        return in_array($value, ['pending_approved', 'pending', 'active'], true) ? $value : 'pending_approved';
    }

    public static function countStatuses(): array
    {
        return match (self::countStatus()) {
            'pending' => ['pending'],
            'active' => ['pending', 'approved'],
            default => self::COUNT_STATUSES,
        };
    }

    public static function giveToGet(): bool
    {
        return (bool) AdminSetting::remembered('requests.give_to_get', false);
    }

    /** How many gifts a member must have given per one they ask for (1 = one-for-one). */
    public static function givenRatio(): int
    {
        return max(1, (int) AdminSetting::remembered('requests.given_ratio', 1));
    }

    /** ['Gold' => 5, 'Silver' => 2] — a tier keeps its own daily ceiling when set. */
    public static function tierLimits(): array
    {
        $rows = AdminSetting::remembered('requests.tier_limits', []);
        if (is_string($rows)) {
            $rows = json_decode($rows, true) ?: [];
        }

        $out = [];
        foreach ((array) $rows as $tier => $max) {
            if (is_array($max)) {
                $max = $max['max'] ?? null;
            }
            if ($max === null || $max === '') {
                continue;
            }
            $out[(string) $tier] = max(0, (int) $max);
        }

        return $out;
    }

    // ------------------------------------------------------------------- checks

    /**
     * Can this member ask for another gift right now?
     *
     * @return array{allowed: bool, reason: string|null, limit: int|null, used: int, remaining: int|null, message: string}
     */
    /**
     * ধাপ M — the verdict is identical for every card on a page, so it is computed once.
     *
     * The card view's composer asks for a verdict, and a listing page renders thirteen cards,
     * so `check()` ran thirteen times: thirteen "is there an open handover" queries plus a
     * cache round-trip per setting it reads (the favourites cache of the seeded settings made
     * it worse). One verdict per member per day is all the page can ever show.
     *
     * The memo is keyed by member + day + the request being replaced, and lives only for the
     * current PHP process — a fresh request, or a write through `put()`, starts clean.
     * `$at` (an explicit date, one day) is never memoised: tests and the steward preview use it
     * to ask about other days in the same process.
     */
    private static array $verdicts = [];

    public static function forgetVerdicts(): void
    {
        self::$verdicts = [];
    }

    public static function check(User $user, ?GiftRequest $replacing = null, ?CarbonInterface $at = null): array
    {
        if ($at !== null) {
            return self::decide($user, $replacing, $at);
        }

        $key = $user->id.'|'.$replacing?->id;

        return self::$verdicts[$key] ??= self::decide($user, $replacing, null);
    }

    private static function decide(User $user, ?GiftRequest $replacing, ?CarbonInterface $at): array
    {
        $day = ($at ? Carbon::parse($at) : Carbon::now('Asia/Dhaka'))
            ->setTimezone('Asia/Dhaka')
            ->startOfDay();

        // Asking again for a gift they already asked for is an update, not a new request.
        if ($replacing && self::counts($replacing)) {
            return self::allow(null, 0);
        }

        $open = self::openHandover($user);
        if ($open && self::blocksWhileOpen()) {
            return [
                'allowed' => false,
                'reason' => 'open_handover',
                'limit' => null,
                'used' => 0,
                'remaining' => 0,
                'message' => 'আপনার একটি হস্তান্তর কনফার্ম হয়েছে ('.$open->listing?->title
                    .') — সেটি সম্পন্ন বা বাতিল হওয়ার আগে নতুন আবেদন পাঠানো যাবে না।',
            ];
        }

        if (self::giveToGet()) {
            $given = self::giftsGiven($user);
            $taken = self::requestsCountedAll($user);
            $need = self::givenRatio() * ($taken + 1);
            if ($given < $need) {
                return [
                    'allowed' => false,
                    'reason' => 'give_to_get',
                    'limit' => null,
                    'used' => $taken,
                    'remaining' => 0,
                    'message' => 'এই উপহারটি নিতে হলে আগে একটি উপহার দিতে হবে — আপনার দেওয়া '
                        .$given.'টি, নেওয়ার আবেদন '.$taken.'টি। আরও একটি উপহার দিন, তারপর আবার আবেদন করুন।',
                ];
            }
        }

        if (! self::enabled()) {
            return self::allow(null, 0);
        }

        $rule = self::ruleFor($user, $day);
        if ($rule === null) {
            return self::allow(null, self::usedOn($user, $day));
        }

        [$limit, $windowStart, $windowEnd, $label] = $rule;

        $used = $windowStart === null
            ? self::usedOn($user, $day)
            : self::usedBetween($user, $windowStart, $windowEnd);

        if ($limit <= 0) {
            return [
                'allowed' => false,
                'reason' => 'closed',
                'limit' => 0,
                'used' => $used,
                'remaining' => 0,
                'message' => $label.' জন্য আবেদন বন্ধ রেখেছেন স্টুয়ার্ড — অন্য দিন চেষ্টা করুন বা '
                    .'একটি উপহার দিয়ে সম্প্রদায়ে যোগ দিন।',
            ];
        }

        if ($used >= $limit) {
            return [
                'allowed' => false,
                'reason' => 'limit',
                'limit' => $limit,
                'used' => $used,
                'remaining' => 0,
                'message' => $label.' আপনার সীমা '.$limit.'টি শেষ — '.
                    ($windowStart === null ? 'আগামীকাল' : 'পরের সময়').' আবার আবেদন করতে পারবেন।'
                    .' ইতিমধ্যে একটি উপহার দিলে আপনার সীমা বাড়তে পারে।',
            ];
        }

        return self::allow($limit, $used, $label);
    }

    /** A screen-friendly version of check() — no writes, no side effects. */
    public static function preview(User $user): array
    {
        return self::check($user);
    }

    /**
     * Which rule applies to this member on this day?
     *
     * @return array{0: int, 1: Carbon|string|null, 2: mixed, 3: string}|null
     *         [limit, window start, window end, Bangla label]
     */
    public static function ruleFor(User $user, CarbonInterface $day): ?array
    {
        $day = Carbon::parse($day)->setTimezone('Asia/Dhaka')->startOfDay();
        $tier = (string) ($user->civic_tier ?? '');
        $tiers = self::tierLimits();

        // The steward named a window that contains this day — it wins, it is the most specific
        // intent ("১–৫ তারিখে ২টি").
        foreach (self::windowLimits() as $window) {
            $from = Carbon::parse($window['from'], 'Asia/Dhaka')->startOfDay();
            $to = Carbon::parse($window['to'], 'Asia/Dhaka')->startOfDay();
            if ($day->betweenIncluded($from, $to)) {
                return [
                    self::tierAware($window['max'], $tier, $tiers),
                    $from,
                    $to,
                    $window['from'] === $window['to']
                        ? 'এই দিনে'
                        : Carbon::parse($window['from'])->format('d M').' – '.Carbon::parse($window['to'])->format('d M').' সময়ে',
                ];
            }
        }

        // An exact date.
        $exact = self::dateLimits();
        if (array_key_exists($day->toDateString(), $exact)) {
            return [self::tierAware($exact[$day->toDateString()], $tier, $tiers), null, null, 'আজ'];
        }

        // A weekday that repeats.
        $weekdays = self::weekdayLimits();
        if (array_key_exists((int) $day->dayOfWeek, $weekdays)) {
            return [self::tierAware($weekdays[(int) $day->dayOfWeek], $tier, $tiers), null, null, 'আজ'];
        }

        // The default ceiling — but only when the steward meant "daily" or "both".
        if (in_array(self::mode(), ['daily', 'both'], true) || self::weekdayLimits() === []) {
            return [self::tierAware(self::dailyMax(), $tier, $tiers), null, null, 'আজ'];
        }

        return null;
    }

    /** A tier's own ceiling replaces the general one when the steward set it. */
    private static function tierAware(int $limit, string $tier, array $tiers): int
    {
        return $tier !== '' && array_key_exists($tier, $tiers) ? $tiers[$tier] : $limit;
    }

    // ------------------------------------------------------------------ counting

    /** Requests this member made on that Dhaka day that still count. */
    public static function usedOn(User $user, CarbonInterface $day): int
    {
        // The columns are written in the app timezone (Asia/Dhaka), so the window has to be
        // built in that same timezone — converting it to UTC first silently misses today.
        $day = Carbon::parse($day)->setTimezone('Asia/Dhaka');

        return self::base($user)
            ->whereBetween('created_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()])
            ->count();
    }

    /** Requests inside a window count as one allowance. */
    public static function usedBetween(User $user, CarbonInterface $from, CarbonInterface $to): int
    {
        $start = Carbon::parse($from)->setTimezone('Asia/Dhaka')->startOfDay();
        $end = Carbon::parse($to)->setTimezone('Asia/Dhaka')->endOfDay();

        return self::base($user)->whereBetween('created_at', [$start, $end])->count();
    }

    /** Every counted request ever — what "give to get" compares against. */
    public static function requestsCountedAll(User $user): int
    {
        return self::base($user)->count();
    }

    /** Gifts this member has actually given (a live or finished listing, not a draft). */
    public static function giftsGiven(User $user): int
    {
        // No `deleted_at` filter: `listings` has no soft-deletes column, and a gift that was
        // taken down still counts as a gift this member gave.
        return \App\Models\Listing::query()
            ->where('user_id', $user->id)
            ->count();
    }

    private static function base(User $user)
    {
        return GiftRequest::query()
            ->where('requester_id', $user->id)
            ->whereIn('status', self::countStatuses());
    }

    private static function counts(GiftRequest $request): bool
    {
        return in_array($request->status, self::countStatuses(), true);
    }

    /** The handover, if any, that is holding this member's slot open. */
    private static function openHandover(User $user): ?Handover
    {
        return Handover::with('listing')
            ->where(fn ($q) => $q->where('recipient_id', $user->id)->orWhere('donor_id', $user->id))
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->latest('id')
            ->first();
    }

    /** Called by the steward panel after any request-rule setting is saved. */
    public static function flush(): void
    {
        self::$verdicts = [];
        AdminSetting::forgetMemo();
    }

    private static function allow(?int $limit, int $used, ?string $label = null): array
    {
        return [
            'allowed' => true,
            'reason' => null,
            'limit' => $limit,
            'used' => $used,
            'remaining' => $limit === null ? null : max(0, $limit - $used),
            'label' => $label,
            'message' => $limit === null
                ? 'আপনি এখন আবেদন করতে পারবেন।'
                : 'আজ আর '.(max(0, $limit - $used)).'টি আবেদন করতে পারবেন (সীমা '.$limit.'টি, ব্যবহার '.$used.'টি)।',
        ];
    }

    private static function cleanMap(mixed $value, string $kind): array
    {
        if (is_string($value)) {
            $value = json_decode($value, true) ?: [];
        }

        $out = [];
        foreach ((array) $value as $date => $max) {
            try {
                $key = Carbon::parse($date, 'Asia/Dhaka')->toDateString();
            } catch (\Throwable) {
                continue;
            }
            if ($max === null || $max === '') {
                continue;
            }
            $out[$key] = max(0, (int) $max);
        }

        return $out;
    }
}
