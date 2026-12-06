@php
    use App\Models\AdminSetting;

    /*
     | ধাপ K — the account menu.
     |
     | Before this, the round avatar in the header was a plain link to /profile: on a desktop
     | there was no way to reach messages, saved gifts, settings or the steward panel from the
     | header at all, and on a phone the bottom bar hid most of them too.
     |
     | One partial serves both shapes:
     |   · desktop / tablet — a dropdown under the avatar (`position: absolute`)
     |   · phone            — the same panel as a bottom sheet (`position: fixed`)
     | The switch is pure CSS via the `data-variant` attribute, so there is no second copy
     | of the markup to keep in sync.
     */

    $user = auth()->user();

    // Real counters, from the same columns the pages use — nothing invented.
    $unreadMessages = \App\Models\Conversation::forUser($user)->get()
        ->sum(fn ($conversation) => $conversation->unreadFor($user));
    $unreadNotifications = $user->unreadNotificationsCount();

    $menuId = $variant === 'sheet' ? 'accountSheet' : 'accountMenu';
    $panelPosition = $variant === 'sheet'
        ? 'fixed inset-x-0 bottom-0 z-[70] rounded-t-2xl max-h-[85vh] overflow-y-auto'
        : 'absolute right-0 top-full mt-2 w-[19rem] z-[70] rounded-2xl max-h-[80vh] overflow-y-auto';

    $row = 'flex items-center gap-2.5 px-3 py-2 rounded-lg text-on-surface hover:bg-surface-container transition-colors';
    $rowIcon = 'material-symbols-outlined text-[19px] text-on-surface-variant shrink-0';
    $badge = 'ml-auto min-w-[20px] h-5 px-1.5 rounded-full bg-primary text-on-primary font-label-sm text-[11px] flex items-center justify-center';

    $links = [
        ['person', 'প্রোফাইল ও ব্যাজ', 'Profile & badges', route('profile.show'), null],
        ['inventory_2', 'আমার উপহার', 'My gifts', route('dashboard'), null],
        ['handshake', 'হস্তান্তর ডেস্ক', 'Handover desk', route('requests.index'), null],
        ['chat_bubble', 'বার্তা', 'Messages', route('messages.index'), $unreadMessages],
        ['bookmark', 'সংরক্ষিত উপহার', 'Saved gifts', route('saved.index'), null],
        ['notifications', 'বিজ্ঞপ্তি', 'Notifications', route('notifications.index'), $unreadNotifications],
        ['volunteer_activism', 'কৃতজ্ঞতা ও স্টোরি', 'Gratitude & stories', route('stories.index'), null],
        ['workspace_premium', 'সম্মাননা ও সনদ', 'Honors & certificate', route('honors.show'), null],
    ];

    $settingsLinks = [
        ['manage_accounts', 'সেটিংস ও গোপনীয়তা', 'Settings & privacy', route('profile.account')],
        ['translate', 'ভাষা', 'Language', route('locale.switch', session('locale', AdminSetting::get('locale.default', 'en')) === 'bn' ? 'en' : 'bn')],
    ];
    $isSteward = in_array($user->role, ['steward', 'admin', 'super_admin'], true);
@endphp

<div id="{{ $menuId }}"
     class="hidden {{ $panelPosition }} bg-surface-container-lowest shadow-[0_12px_40px_rgba(0,0,0,0.18)] border border-outline-variant/40"
     role="menu" aria-label="অ্যাকাউন্ট মেনু">

    {{-- who you are --}}
    <div class="px-3 pt-3 pb-2 border-b border-outline-variant/40 flex items-center gap-2.5">
        <span class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-lg text-label-lg shrink-0">
            {{ $user->avatarGlyph() ?? '—' }}
        </span>
        <div class="min-w-0">
            <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $user->name }}</p>
            {{-- trustLine() is the model's own single source for this line; it used to be
                 duplicated here with a fallback that printed a stray box glyph. --}}
            <p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">
                {{ $user->area ?? 'ঢাকা' }} · {!! $user->trustLine() !!}
            </p>
        </div>
    </div>

    <div class="p-1.5">
        @foreach($links as [$icon, $bn, $en, $href, $count])
            <a href="{{ $href }}" role="menuitem" class="{{ $row }}">
                <span class="{{ $rowIcon }}">{{ $icon }}</span>
                <span class="font-label-md text-label-md truncate">{{ $bn }}</span>
                @if($count)
                    <span class="{{ $badge }}">{{ $count }}</span>
                @endif
            </a>
        @endforeach
    </div>

    <div class="p-1.5 border-t border-outline-variant/40">
        @foreach($settingsLinks as [$icon, $bn, $en, $href])
            <a href="{{ $href }}" role="menuitem" class="{{ $row }}">
                <span class="{{ $rowIcon }}">{{ $icon }}</span>
                <span class="font-label-md text-label-md truncate">{{ $bn }}</span>
            </a>
        @endforeach

        @if($isSteward)
            <a href="{{ route('admin.dashboard') }}" role="menuitem" class="{{ $row }}">
                <span class="{{ $rowIcon }}">admin_panel_settings</span>
                <span class="font-label-md text-label-md truncate">স্টুয়ার্ড প্যানেল</span>
            </a>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" role="menuitem"
                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-error hover:bg-error/10 transition-colors">
                <span class="material-symbols-outlined text-[19px] shrink-0">logout</span>
                <span class="font-label-md text-label-md">লগআউট</span>
            </button>
        </form>
    </div>

    @if($variant === 'sheet')
        <button type="button" data-account-close
                class="w-full py-3 border-t border-outline-variant/40 font-label-md text-label-md text-on-surface-variant">
            বন্ধ করুন
        </button>
    @endif
</div>
