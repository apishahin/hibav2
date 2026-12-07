<?php

namespace App\Support;

use App\Models\AdminSetting;

/**
 * ধাপ O — every piece of interface copy the steward may reword, in one place.
 *
 * Views no longer write a label inline. They ask for a key:
 *
 *     <x-ui.t key="nav.browse" en="Browse Items" bn="উপহার দেখুন"/>
 *
 * and this class answers with the text — the steward's own wording if they changed it, the
 * shipped wording otherwise. That is what makes "search and edit any UI string" real rather
 * than a page of instructions: the screen, the editor and the tests all read the same list.
 *
 * Storage: one row in `admin_settings`, key `ui.strings`, value `{ "nav.browse": {"en": …, "bn": …} }`.
 * Only *overridden* strings are stored; the shipped text stays in the catalogue below, so an
 * edited label can always be put back, and a step that adds new strings does not need a data
 * migration.
 *
 * Coverage is counted, not claimed: `UiStrings::coverage()` reports how many rendered strings
 * have both languages, and the steward's Languages screen prints it. The remaining screens are
 * converted step by step; until then they simply are not in this list.
 */
class UiStrings
{
    /** admin_settings key holding the steward's overrides. */
    public const SETTING = 'ui.strings';

    /**
     * The catalogue. Every entry is [en, bn, where]; `where` is a human hint for the editor
     * ("header", "empty state", …) so a steward can find the right line without reading code.
     *
     * @var array<string, array{0: string, 1: string, 2: string}>
     */
    public const CATALOGUE = [
        // ---------------------------------------------------------------- shell: header
        'nav.browse' => ['Browse Items', 'উপহার দেখুন', 'header'],
        'nav.wishlist' => ['Community Wishlist', 'কমিউনিটি উইশলিস্ট', 'header'],
        'nav.wishlistShort' => ['Wishlist', 'উইশলিস্ট', 'header'],
        'nav.wishlistPrefix' => ['Community ', 'কমিউনিটি ', 'header'],
        'nav.safety' => ['Safety', 'নিরাপত্তা', 'header'],
        'nav.stories' => ['Stories & Gratitude', 'গল্প ও কৃতজ্ঞতা', 'header'],
        'nav.campaigns' => ['Campaigns', 'ক্যাম্পেইন', 'header'],
        'nav.impact' => ['Impact', 'প্রভাব', 'header'],
        'nav.dashboard' => ['Dashboard', 'ড্যাশবোর্ড', 'header'],
        'nav.messages' => ['Messages', 'বার্তা', 'header'],
        'nav.notifications' => ['Notifications', 'বিজ্ঞপ্তি', 'header'],
        'nav.login' => ['Log In', 'প্রবেশ', 'header'],
        'nav.brandHint' => ['Hiba · free gifts', 'হীবা · মুক্ত উপহার', 'header'],
        'nav.search.label' => ['Search free gifts', 'উপহার খুঁজুন', 'header'],
        'nav.search.placeholder' => ['Search items, areas…', 'উপহার, এলাকা খুঁজুন…', 'header'],
        'nav.give' => ['Give an Item', 'উপহার দিন', 'header'],
        'action.menu' => ['Account menu', 'অ্যাকাউন্ট মেনু', 'header'],
        'nav.language' => ['Language', 'ভাষা', 'header'],

        // ---------------------------------------------------------------- shell: phone bar
        'mobile.home' => ['Home', 'হোম', 'phone bar'],
        'mobile.explore' => ['Explore', 'ঘুরে দেখুন', 'phone bar'],
        'mobile.search' => ['Search', 'খোঁজ', 'phone bar'],
        'mobile.give' => ['Give', 'দিন', 'phone bar'],
        'mobile.account' => ['Account', 'অ্যাকাউন্ট', 'phone bar'],

        // ---------------------------------------------------------------- shell: footer
        'footer.tagline' => [
            'A peer-to-peer reciprocal gifting and mutual aid network for neighbourhoods across Bangladesh — civic dignity, transparent accountability, unconditional goodwill.',
            'বাংলাদেশের প্রতিবেশীদের জন্য পারস্পরিক উপহার ও সহায়তার নেটওয়ার্ক — নাগরিক মর্যাদা, স্বচ্ছ জবাবদিহি, বিনা শর্তে সহমর্মিতা।',
            'footer',
        ],
        'footer.zeroFees' => ['Zero fees, zero profit, 100% community free giving', 'কোনো ফি নেই, লাভ নেই — শতভাগ কমিউনিটি, বিনামূল্যের উপহার', 'footer'],
        'footer.community' => ['Community', 'কমিউনিটি', 'footer'],
        'footer.safetyTrust' => ['Safety & Trust', 'নিরাপত্তা ও ভরসা', 'footer'],
        'footer.browseItems' => ['Browse free items', 'বিনামূল্যের উপহার দেখুন', 'footer'],
        'footer.storiesWall' => ['Stories & gratitude wall', 'গল্প ও কৃতজ্ঞতার দেয়াল', 'footer'],
        'footer.drives' => ['Active mutual aid drives', 'চলমান সহায়তা অভিযান', 'footer'],
        'footer.listGift' => ['List a free gift', 'উপহার যোগ করুন', 'footer'],
        'footer.protocol' => ['6-digit handover protocol', '৬ সংখ্যার হস্তান্তর প্রক্রিয়া', 'footer'],
        'footer.verification' => ['Neighbour verification rules', 'প্রতিবেশী যাচাইয়ের নিয়ম', 'footer'],
        'footer.ledger' => ['Civic transparency ledger', 'নাগরিক স্বচ্ছতার খাতা', 'footer'],
        'footer.stewards' => ['Community stewards (admin)', 'কমিউনিটি স্টুয়ার্ড (অ্যাডমিন)', 'footer'],
        'footer.activeHubs' => ['Active hubs', 'সক্রিয় হাব', 'footer'],
        'footer.noHubs' => ['No hub has been added yet — add one from the steward panel.', 'এখনো কোনো হাব যোগ করা হয়নি — স্টুয়ার্ড প্যানেল থেকে যোগ করুন।', 'footer'],
        'footer.openGift' => ['open gift', 'উপহার অপেক্ষমাণ', 'footer'],
        'footer.openGifts' => ['open gifts', 'উপহার অপেক্ষমাণ', 'footer'],
        'footer.copyright' => [
            '© :year Hiba (হীবা) Mutual Aid Foundation. Non-profit public interest infrastructure.',
            '© :year হীবা মিউচুয়াল এইড ফাউন্ডেশন। অলাভজনক জনস্বার্থ অবকাঠামো।',
            'footer',
        ],
        'footer.guidelines' => ['Community guidelines', 'কমিউনিটির নিয়মাবলি', 'footer'],
        'footer.metrics' => ['Open impact metrics', 'উন্মুক্ত প্রভাবের হিসাব', 'footer'],
        'footer.signIn' => ['Portal sign in', 'পোর্টালে প্রবেশ', 'footer'],
        'footer.signOut' => ['Sign out', 'লগ আউট', 'footer'],

        // ---------------------------------------------------------------- home
        'home.eyebrow' => ['Civic mutual aid network', 'নাগরিক পারস্পরিক সহায়তা নেটওয়ার্ক', 'home'],
        'home.title' => ['Give what you can, receive what you need, with dignity.', 'যা পারেন দিন, যা দরকার তা মর্যাদায় নিন।', 'home'],
        'home.subtitle' => ['A quiet, free exchange between neighbours in Dhaka — no money, no fees, no shame.', 'ঢাকার প্রতিবেশীদের মধ্যে নিঃশব্দ, বিনামূল্যের বিনিময় — টাকা নেই, ফি নেই, লজ্জা নেই।', 'home'],
        'home.cta.browse' => ['Browse free gifts', 'উপহার দেখুন', 'home'],
        'home.cta.give' => ['Give an item', 'উপহার দিন', 'home'],
        'home.section.gifts' => ['Available free gifts', 'পাওয়া যাচ্ছে এমন উপহার', 'home'],
        'home.section.giftsShort' => ['Available free gifts', 'সচল উপহার', 'home'],
        'home.section.stories' => ['Stories of kindness', 'সহমর্মিতার গল্প', 'home'],
        'home.showing' => ['Showing', 'দেখানো হচ্ছে', 'home'],

        'home.eyebrowHint' => ['Gift platform across Bangladesh, with no conditions', 'বাংলাদেশ জুড়ে নিঃশর্ত উপহার প্ল্যাটফর্ম', 'home'],
        'home.activeHub' => ['Active hub: Dhaka City', 'সক্রিয় হাব: ঢাকা সিটি', 'home'],
        'home.giftsReady' => ['gifts ready', 'উপহার প্রস্তুত', 'home'],
        'home.heroSub' => ['A civic bond of free giving, in respect and kindness', 'সম্মান ও ভালোবাসায় মুক্ত উপহারের নাগরিক মেলবন্ধন', 'home'],
        'home.heroBody' => [
            'Hiba is a 100% free, neighbour-to-neighbour gifting network across Bangladesh. No platform fees, no buying or selling, no patronising charity — neighbours sharing what they have, with respect.',
            'হীবা বাংলাদেশ জুড়ে শতভাগ বিনামূল্যের প্রতিবেশী-থেকে-প্রতিবেশী উপহারের নেটওয়ার্ক। কোনো প্ল্যাটফর্ম ফি নেই, কেনা-বেচা নেই, করুণার ভান নেই — প্রতিবেশীরা সম্মানের সঙ্গে যা আছে তা ভাগ করে নেন।',
            'home',
        ],
        // ---------------------------------------------------------------- browse / cards
        'browse.title' => ['Browse free gifts in Dhaka', 'ঢাকায় বিনামূল্যের উপহার', 'browse'],
        'browse.titleShort' => ['Browse free gifts', 'বিনামূল্যের উপহার', 'browse'],
        'browse.subtitle' => ['Every gift is free. Every pickup is verified.', 'প্রতিটি উপহার বিনামূল্যে। প্রতিটি হস্তান্তর যাচাই করা।', 'browse'],
        'browse.allAreas' => ['All areas', 'সব এলাকা', 'browse'],
        'browse.anyCondition' => ['Any condition', 'যেকোনো অবস্থা', 'browse'],
        'browse.anyHandover' => ['Any handover method', 'যেকোনো হস্তান্তর', 'browse'],
        'browse.sortNearest' => ['Nearest to me', 'আমার এলাকা আগে', 'browse'],
        'browse.condition' => ['Condition', 'অবস্থা', 'browse'],
        'browse.handover' => ['Handover', 'হস্তান্তর', 'browse'],
        'browse.sort' => ['Sort', 'সাজান', 'browse'],
        'browse.empty' => ['No free gifts match those filters yet', 'এই ফিল্টারে এখনো কোনো উপহার মেলেনি', 'browse'],
        'browse.activeGifts' => ['gifts live', 'সচল উপহার', 'browse'],
        'browse.showingOf' => ['Showing :shown of :total', ':totalটির মধ্যে :shownটি দেখানো হচ্ছে', 'browse'],
        'browse.showingShort' => [':shown of :total', ':shown / :total', 'browse'],
        'card.request' => ['Request', 'অনুরোধ', 'gift card'],
        'card.thanks' => ['Say Thanks', 'ধন্যবাদ দিন', 'gift card'],
        'card.free' => ['100% free gift', 'শতভাগ বিনামূল্যের উপহার', 'gift card'],
        'card.pickupOnly' => ['Safe pickup only', 'শুধু নিরাপদ হস্তান্তর', 'gift card'],
        'card.courierOk' => ['Courier OK', 'কুরিয়ার সম্ভব', 'gift card'],
        'card.justNow' => ['just now', 'এইমাত্র', 'gift card'],
        'card.shareas' => ['shared', 'শেয়ার করেছেন', 'gift card'],

        // ---------------------------------------------------------------- sign in / up
        'auth.login.title' => ['Welcome back', 'স্বাগতম', 'sign in'],
        'auth.login.email' => ['Email address', 'ইমেইল ঠিকানা', 'sign in'],
        'auth.login.password' => ['Password', 'পাসওয়ার্ড', 'sign in'],
        'auth.login.submit' => ['Sign in', 'প্রবেশ করুন', 'sign in'],
        'auth.login.forgot' => ['Forgot your password?', 'পাসওয়ার্ড ভুলে গেছেন?', 'sign in'],
        'auth.login.noAccount' => ['New to Hiba?', 'হীবায় নতুন?', 'sign in'],
        'auth.login.register' => ['Create an account', 'অ্যাকাউন্ট খুলুন', 'sign in'],
        'auth.register.title' => ['Join Hiba', 'হীবায় যোগ দিন', 'sign up'],
        'auth.register.submit' => ['Create my account', 'অ্যাকাউন্ট খুলুন', 'sign up'],
        'auth.logout' => ['Log out', 'লগ আউট', 'account menu'],

        // ---------------------------------------------------------------- account menu
        'menu.profile' => ['Profile & badges', 'প্রোফাইল ও ব্যাজ', 'account menu'],
        'menu.myGifts' => ['My gifts', 'আমার উপহার', 'account menu'],
        'menu.handoverDesk' => ['Handover desk', 'হস্তান্তর ডেস্ক', 'account menu'],
        'menu.messages' => ['Messages', 'বার্তা', 'account menu'],
        'menu.saved' => ['Saved gifts', 'সংরক্ষিত উপহার', 'account menu'],
        'menu.notifications' => ['Notifications', 'বিজ্ঞপ্তি', 'account menu'],
        'menu.gratitude' => ['Gratitude & stories', 'কৃতজ্ঞতা ও স্টোরি', 'account menu'],
        'menu.honors' => ['Honors & certificate', 'সম্মাননা ও সনদ', 'account menu'],
        'menu.settings' => ['Settings & privacy', 'সেটিংস ও গোপনীয়তা', 'account menu'],
        'menu.language' => ['Language', 'ভাষা', 'account menu'],
        'menu.steward' => ['Steward panel', 'স্টুয়ার্ড প্যানেল', 'account menu'],
        'menu.logout' => ['Log out', 'লগআউট', 'account menu'],
        'menu.close' => ['Close', 'বন্ধ করুন', 'account menu'],

        // ---------------------------------------------------------------- common bits
        'common.back' => ['Back', 'ফিরে যান', 'everywhere'],
        'common.cancel' => ['Cancel', 'বাতিল', 'everywhere'],
        'common.save' => ['Save', 'সংরক্ষণ', 'everywhere'],
        'common.close' => ['Close', 'বন্ধ করুন', 'everywhere'],
        'common.seeAll' => ['See all', 'সব দেখুন', 'everywhere'],
        'common.loading' => ['Loading…', 'লোড হচ্ছে…', 'everywhere'],
        'common.you' => ['You', 'আপনি', 'everywhere'],
    ];

    /** Cached read of the override row for this request. */
    private static ?array $overrides = null;

    /** Every override the steward has made: key => ['en' => …, 'bn' => …]. */
    public static function overrides(): array
    {
        if (self::$overrides === null) {
            $stored = AdminSetting::get(self::SETTING, []);
            self::$overrides = is_array($stored) ? $stored : [];
        }

        return self::$overrides;
    }

    public static function forget(): void
    {
        self::$overrides = null;
    }

    /**
     * The text for a key in one language: override, then shipped text, then the other
     * language, then the key itself (so a missing string is visible rather than blank).
     */
    public static function get(string $key, ?string $locale = null, array $params = []): string
    {
        $locale ??= Lang::current();
        $overrides = self::overrides()[$key] ?? null;
        $shipped = self::CATALOGUE[$key] ?? null;

        $wanted = $overrides[$locale] ?? $shipped[$locale === 'en' ? 0 : 1] ?? null;
        if (filled($wanted)) {
            return self::fill($wanted, $params);
        }

        $other = $locale === 'bn' ? 'en' : 'bn';
        $fallback = $overrides[$other] ?? $shipped[$other === 'en' ? 0 : 1] ?? null;

        return filled($fallback) ? self::fill($fallback, $params) : $key;
    }

    /** `:year` style placeholders, so a sentence can carry a live number. */
    private static function fill(string $text, array $params): string
    {
        foreach ($params as $name => $value) {
            $text = str_replace(':'.$name, (string) $value, $text);
        }

        return $text;
    }

    /** Both faces for a key, in the shape `Lang::pair()` returns. */
    public static function pair(string $key, ?string $locale = null): array
    {
        $locale ??= Lang::current();

        return [
            'primary' => self::get($key, $locale),
            'hint' => self::get($key, Lang::other($locale)),
            'lang' => $locale,
            'hintLang' => Lang::other($locale),
        ];
    }

    /** Has the steward reworded this key at all? */
    public static function isOverridden(string $key): bool
    {
        return isset(self::overrides()[$key]);
    }

    /**
     * The catalogue as rows for the editor: key, shipped text, current text, place, edited?
     *
     * @return array<int, array{key: string, en: string, bn: string, place: string, edited: bool}>
     */
    public static function rows(?string $search = null, ?string $place = null): array
    {
        $needle = $search === null ? null : mb_strtolower(trim($search));

        $rows = [];
        foreach (self::CATALOGUE as $key => [$en, $bn, $where]) {
            if ($place !== null && $where !== $place) {
                continue;
            }

            $row = [
                'key' => $key,
                'en' => self::get($key, 'en'),
                'bn' => self::get($key, 'bn'),
                'place' => $where,
                'edited' => self::isOverridden($key),
            ];

            if ($needle !== null && $needle !== '') {
                $haystack = mb_strtolower($row['key'].' '.$row['en'].' '.$row['bn'].' '.$row['place']);
                if (! str_contains($haystack, $needle)) {
                    continue;
                }
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /** Distinct places, in catalogue order — the editor's filter chips. */
    public static function places(): array
    {
        return array_values(array_unique(array_map(fn ($row) => $row[2], self::CATALOGUE)));
    }

    /**
     * Save a batch of edits. An empty box means "put the shipped wording back", and a value
     * identical to the shipped text is not stored at all — overrides stay a list of real
     * changes, which keeps the editor honest about what the steward has touched.
     *
     * @param  array<string, array{en?: string|null, bn?: string|null}>  $edits
     * @return int  how many keys were actually changed
     */
    public static function save(array $edits, ?string $by = null): int
    {
        $overrides = self::overrides();
        $changed = 0;

        foreach ($edits as $key => $pair) {
            if (! isset(self::CATALOGUE[$key]) || ! is_array($pair)) {
                continue;
            }

            [$shippedEn, $shippedBn] = self::CATALOGUE[$key];
            $before = $overrides[$key] ?? null;

            $next = [];
            foreach (['en' => $shippedEn, 'bn' => $shippedBn] as $locale => $shipped) {
                $value = isset($pair[$locale]) ? trim((string) $pair[$locale]) : '';
                if ($value !== '' && $value !== $shipped) {
                    $next[$locale] = $value;
                }
            }

            if ($next === []) {
                unset($overrides[$key]);
            } else {
                $overrides[$key] = $next;
            }

            if (($before ?? null) !== ($overrides[$key] ?? null)) {
                $changed++;
            }
        }

        AdminSetting::put(self::SETTING, $overrides ?: null, $by);
        self::forget();

        return $changed;
    }

    /** Put every reworded string back to the shipped wording. */
    public static function reset(?string $key = null): void
    {
        $overrides = self::overrides();

        if ($key === null) {
            $overrides = [];
        } else {
            unset($overrides[$key]);
        }

        AdminSetting::put(self::SETTING, $overrides ?: null);
        self::forget();
    }

    /**
     * How much of the catalogue carries both languages — the number the Languages screen prints
     * instead of claiming "fully translated".
     *
     * @return array{total: int, both: int, percent: int, edited: int}
     */
    public static function coverage(): array
    {
        $total = count(self::CATALOGUE);
        $both = 0;
        $edited = 0;

        foreach (self::CATALOGUE as $key => $shipped) {
            if (filled(self::get($key, 'en')) && filled(self::get($key, 'bn'))) {
                $both++;
            }
            if (self::isOverridden($key)) {
                $edited++;
            }
        }

        return [
            'total' => $total,
            'both' => $both,
            'percent' => $total === 0 ? 100 : (int) round($both / $total * 100),
            'edited' => $edited,
        ];
    }
}
