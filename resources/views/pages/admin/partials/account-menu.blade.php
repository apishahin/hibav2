@php
    /*
     | ধাপ A7 — the steward's own account menu.
     |
     | Found by the user, not by any crawler: the round avatar at the top right of the admin panel
     | was a plain <div>. No link, no handler, no menu — clicking it did nothing. Worse than it
     | looked: the admin layout had no logout anywhere, and /login bounces a signed-in steward back
     | to the panel, so a steward had **no way to leave the portal** except closing the browser.
     |
     | Two placements, one markup, switched by CSS only (same trick as the member account menu in
     | partials/account-menu.blade.php), so there is never a second copy to keep in sync:
     |
     |   · desktop — a dropdown under the avatar, triggered by the avatar itself
     |   · phone   — the same panel from the top bar, opened as a sheet
     |
     | Everything in it already exists: no new route, no new permission. A menu that links to
     | things which do not work is the bug this is fixing, so nothing speculative is listed.
     */
    $steward = auth()->user();
    $menuId = $variant === 'sheet' ? 'stewardSheet' : 'stewardMenu';

    $row = 'flex items-center gap-2.5 px-3 py-2 rounded-lg text-on-surface hover:bg-surface-container transition-colors';
    $rowIcon = 'material-symbols-outlined text-[19px] text-on-surface-variant shrink-0';

    // Bangla is the primary line, English the small hint — the rule everywhere else in the app.
    $links = [
        ['badge', 'আমার প্রোফাইল', 'My profile', route('profile.show')],
        ['manage_accounts', 'অ্যাকাউন্ট ও পাসওয়ার্ড', 'Account & password', route('profile.account')],
        ['forum', 'বার্তা', 'Messages', route('messages.index')],
        ['notifications', 'বিজ্ঞপ্তি', 'Notifications', route('notifications.index')],
    ];
@endphp

<div data-steward-menu="{{ $variant }}" class="relative">
    {{-- The trigger. On desktop this is wrapped around the avatar and the name; on a phone it is
         the small round button already in the top bar. --}}
    @if($variant === 'sheet')
        <button type="button" data-steward-trigger aria-expanded="false" aria-controls="{{ $menuId }}"
                aria-label="আমার অ্যাকাউন্ট · My account"
                class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-[11px] font-bold shadow-sm">
            {{ $steward->avatarGlyph() }}
        </button>
    @else
        <button type="button" data-steward-trigger aria-expanded="false" aria-controls="{{ $menuId }}"
                class="flex items-center gap-space-sm pl-space-sm lg:pl-space-md lg:border-l border-outline-variant/40 shrink-0 rounded-lg hover:bg-surface-container-high transition-colors py-1 pr-1"
                aria-label="আমার অ্যাকাউন্ট · My account">
            <span class="hidden sm:flex flex-col items-end">
                <span class="font-label-sm text-label-sm text-on-surface font-semibold">{{ $steward->name }}</span>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Lead Admin</span>
            </span>
            <span class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-label-lg text-label-lg">
                {{ $steward->avatarGlyph() }}
            </span>
        </button>
    @endif

    {{-- The panel. Hidden by default; the script toggles `hidden` and keeps aria-expanded honest. --}}
    <div id="{{ $menuId }}" data-steward-panel hidden
         @class([
             'absolute right-0 top-full mt-2 w-[19rem] z-[70] rounded-2xl bg-surface-container-lowest shadow-xl border border-outline-variant/40 overflow-hidden' => $variant !== 'sheet',
             // inset-x-3 keeps it inside the phone screen; the sheet variant sits under the top
             // bar and never off the right edge (a screenshot at 390px caught it half outside).
             'fixed left-3 right-3 top-16 z-[70] rounded-2xl bg-surface-container-lowest shadow-xl border border-outline-variant/40 overflow-hidden' => $variant === 'sheet',
         ])>

        <div class="px-4 py-3 border-b border-outline-variant/40 flex items-center gap-3">
            <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-label-lg text-label-lg shrink-0">
                {{ $steward->avatarGlyph() }}
            </span>
            <span class="min-w-0">
                <span class="block font-label-lg text-label-lg text-on-surface truncate">{{ $steward->name }}</span>
                <span class="block font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">
                    {{ $steward->email }}
                </span>
            </span>
        </div>

        <div class="p-2 flex flex-col">
            @foreach($links as [$icon, $bn, $en, $href])
                <a href="{{ $href }}" role="menuitem" class="{{ $row }}">
                    <span class="{{ $rowIcon }}">{{ $icon }}</span>
                    <span class="min-w-0 flex flex-col">
                        <span class="font-label-md text-label-md truncate">{{ $bn }}</span>
                        <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">{{ $en }}</span>
                    </span>
                </a>
            @endforeach

            <a href="{{ route('admin.settings') }}" role="menuitem" class="{{ $row }}">
                <span class="{{ $rowIcon }}">tune</span>
                <span class="min-w-0 flex flex-col">
                    <span class="font-label-md text-label-md truncate">সেটিংস</span>
                    <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">Settings</span>
                </span>
            </a>

            {{-- The public site, because a steward checking their own work needs it and the panel
                 has no other link out. --}}
            <a href="{{ route('home') }}" role="menuitem" class="{{ $row }}">
                <span class="{{ $rowIcon }}">open_in_new</span>
                <span class="min-w-0 flex flex-col">
                    <span class="font-label-md text-label-md truncate">ওয়েবসাইট</span>
                    <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">Website</span>
                </span>
            </a>
        </div>

        {{-- This is the part that did not exist at all. POST with a CSRF token, so signing out
             cannot be triggered by a stray image tag or a prefetch. --}}
        <form method="POST" action="{{ route('logout') }}" class="p-2 border-t border-outline-variant/40">
            @csrf
            <button type="submit" role="menuitem"
                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-error hover:bg-error/10 transition-colors">
                <span class="material-symbols-outlined text-[19px] shrink-0">logout</span>
                <span class="min-w-0 flex flex-col text-left">
                    <span class="font-label-md text-label-md">লগআউট</span>
                    <span class="font-bilingual-hint text-[11px] opacity-80">Log out</span>
                </span>
            </button>
        </form>
    </div>
</div>

@once
    @push('scripts')
    <script>
    // One handler for every placement: the avatar opens the panel, a click outside or Escape
    // closes it. No framework, no dependency — the panel is in the HTML before this runs.
    (function () {
        document.querySelectorAll('[data-steward-menu]').forEach(function (root) {
            const trigger = root.querySelector('[data-steward-trigger]');
            const panel = root.querySelector('[data-steward-panel]');
            if (!trigger || !panel) return;

            const setOpen = (open) => {
                panel.hidden = !open;
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                setOpen(panel.hidden);
            });

            // Any click that is not inside this menu closes it — including one on the other
            // placement's trigger, which is how a desktop click can close the phone panel.
            document.addEventListener('click', function (e) {
                if (!panel.hidden && !root.contains(e.target)) setOpen(false);
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !panel.hidden) { setOpen(false); trigger.focus(); }
            });
        });
    })();
    </script>
    @endpush
@endonce
