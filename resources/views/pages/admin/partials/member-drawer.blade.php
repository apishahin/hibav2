{{--
    v2 screen 38 — member drawer (drawer_member_profile_detail_side_sheet_admin_users).

    Opened from the desktop table's "Manage" button. One controller dataset
    ($users + $summary) feeds both the table and this sheet, so nothing is
    fetched twice and nothing on it is invented:
      · masked phone, area/ward, tier, karma, gifts given/received  → users + handovers
      · last active + IP                                            → sessions table
      · open cases                                                  → moderation_cases
      · suspension note                                             → users.suspended_reason
    Numbers we do not hold (e.g. no session row yet) render an em dash, not a zero.
--}}
<div id="member-drawer" class="hidden fixed inset-0 z-[75]" data-drawer>
    <div class="absolute inset-0 bg-on-background/40 backdrop-blur-[2px]" data-drawer-close></div>

    <aside id="member-drawer-panel"
           class="absolute inset-y-0 right-0 w-full max-w-[26rem] bg-surface-container-lowest shadow-2xl flex flex-col translate-x-full transition-transform duration-300"
           role="dialog" aria-modal="true" aria-labelledby="member-drawer-name">

        <header class="flex items-start gap-space-sm px-space-md pt-space-md pb-space-sm border-b border-outline-variant/40">
            <span id="member-drawer-glyph"
                  class="w-11 h-11 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-base shrink-0">?</span>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1 min-w-0">
                    <h2 id="member-drawer-name" class="font-title-md text-title-md text-on-surface font-bold truncate">Member</h2>
                    <span id="member-drawer-verified" class="material-symbols-outlined text-primary text-[16px] shrink-0 hidden">verified</span>
                </div>
                <p id="member-drawer-meta" class="font-label-sm text-label-sm text-on-surface-variant truncate"></p>
                <p id="member-drawer-bn" class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate"></p>
            </div>
            <button type="button" data-drawer-close
                    class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant shrink-0"
                    aria-label="Close member drawer">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </header>

        <div class="flex-1 overflow-y-auto overscroll-contain px-space-md py-space-md flex flex-col gap-space-md">

            {{-- Status strip --}}
            <div class="flex items-center gap-2 flex-wrap">
                <span id="member-drawer-state" class="px-2.5 py-1 rounded-full font-label-sm text-label-sm"></span>
                <span id="member-drawer-role" class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant"></span>
                <span id="member-drawer-cases" class="px-2.5 py-1 rounded-full font-label-sm text-label-sm text-on-surface-variant"></span>
            </div>

            {{-- Contact: the phone never leaves the server in the clear. --}}
            <section class="rounded-xl bg-surface-container-low p-space-sm">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Phone (masked) · ফোন</p>
                    <span id="member-drawer-phone-full" class="hidden font-mono text-label-sm text-on-surface"></span>
                </div>
                <p id="member-drawer-phone" class="font-title-sm text-title-sm text-on-surface font-semibold tracking-wide">—</p>
                <p id="member-drawer-phone-note" class="font-label-sm text-label-sm text-on-surface-variant">
                    Revealed only through a verified handover PIN.
                </p>
            </section>

            <section class="grid grid-cols-2 gap-space-sm">
                <div class="rounded-xl bg-surface-container-lowest border border-outline-variant/40 p-space-sm">
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Last session</p>
                    <p id="member-drawer-active" class="font-title-sm text-title-sm text-on-surface font-semibold">—</p>
                    <p id="member-drawer-ip" class="font-label-sm text-label-sm text-on-surface-variant truncate"></p>
                </div>
                <div class="rounded-xl bg-surface-container-lowest border border-outline-variant/40 p-space-sm">
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Joined</p>
                    <p id="member-drawer-joined" class="font-title-sm text-title-sm text-on-surface font-semibold">—</p>
                    <p id="member-drawer-area" class="font-label-sm text-label-sm text-on-surface-variant truncate"></p>
                </div>
                <div class="rounded-xl bg-surface-container-lowest border border-outline-variant/40 p-space-sm">
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Handovers as donor</p>
                    <p id="member-drawer-given" class="font-title-sm text-title-sm text-on-surface font-semibold">—</p>
                </div>
                <div class="rounded-xl bg-surface-container-lowest border border-outline-variant/40 p-space-sm">
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Handovers as recipient</p>
                    <p id="member-drawer-received" class="font-title-sm text-title-sm text-on-surface font-semibold">—</p>
                </div>
            </section>

            <div class="flex items-center justify-between gap-2 rounded-xl bg-surface-container-low p-space-sm">
                <div>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Karma · ট্রাস্ট স্কোর</p>
                    <p id="member-drawer-karma" class="font-title-md text-title-md text-on-surface font-bold">—</p>
                </div>
                <div class="text-right">
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Trust label</p>
                    <p id="member-drawer-trust" class="font-label-lg text-label-lg text-on-surface">—</p>
                </div>
            </div>

            {{-- Suspension note, only when there is one. --}}
            <section id="member-drawer-suspension" class="hidden rounded-xl bg-error-container/70 p-space-sm">
                <p class="font-label-sm text-label-sm text-on-error-container font-semibold">Suspension record</p>
                <p id="member-drawer-suspension-text" class="font-body-sm text-body-sm text-on-error-container"></p>
            </section>

            {{-- Actions --}}
            <form method="POST" action="" id="member-drawer-form" class="flex flex-col gap-space-sm border-t border-outline-variant/40 pt-space-md">
                @csrf
                <input type="hidden" name="action" id="member-drawer-action" value="suspend"/>

                <div id="member-drawer-reason-wrap" class="flex flex-col gap-1.5">
                    <label for="member-drawer-reason" class="font-label-md text-label-md text-on-surface font-semibold">
                        Reason (written, min 10 chars) · কারণ
                    </label>
                    <textarea id="member-drawer-reason" name="reason" rows="3" minlength="10" maxlength="500"
                              class="w-full px-3 py-2.5 rounded-lg bg-surface-container-low font-body-sm text-body-sm resize-none focus:outline-none focus:ring-2 focus:ring-primary/30"
                              placeholder="What did this member do? Cite the report or handover…"></textarea>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">
                        The reason is stored on the account and shown to the member.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" id="member-drawer-submit"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-md py-2.5 rounded-lg bg-tertiary-container text-on-tertiary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]" id="member-drawer-submit-icon">block</span>
                        <span id="member-drawer-submit-label">Suspend account</span>
                    </button>
                    <button type="button" data-drawer-close
                            class="px-space-md py-2.5 rounded-lg bg-surface-container text-on-surface-variant font-label-lg text-label-lg">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </aside>
</div>

@push('scripts')
<script>
(function () {
    const data = @json($drawerData);
    const root = document.querySelector('[data-drawer]');
    if (!root) return;
    const panel = document.getElementById('member-drawer-panel');
    const form = document.getElementById('member-drawer-form');
    const actionInput = document.getElementById('member-drawer-action');
    const reasonWrap = document.getElementById('member-drawer-reason-wrap');
    const reason = document.getElementById('member-drawer-reason');

    const set = (id, text) => {
        const el = document.getElementById(id);
        if (el) el.textContent = text === null || text === undefined || text === '' ? '—' : text;
    };

    function paint(m) {
        document.getElementById('member-drawer-glyph').textContent = m.glyph || '?';
        set('member-drawer-name', m.name);
        set('member-drawer-meta', [m.area, m.email].filter(Boolean).join(' · '));
        set('member-drawer-bn', m.name_bn);
        document.getElementById('member-drawer-verified').classList.toggle('hidden', !m.verified);

        const state = document.getElementById('member-drawer-state');
        state.textContent = m.suspended ? 'Suspended' : 'Active';
        state.className = 'px-2.5 py-1 rounded-full font-label-sm text-label-sm ' +
            (m.suspended ? 'bg-error-container text-on-error-container' : 'bg-primary-fixed text-on-primary-fixed');

        set('member-drawer-role', m.role);
        set('member-drawer-cases', m.open_cases > 0 ? m.open_cases + ' open case' + (m.open_cases === 1 ? '' : 's') : 'No open cases');

        set('member-drawer-phone', m.phone);
        set('member-drawer-phone-note', m.has_phone
            ? 'Masked by default — the full number shows after a verified handover PIN.'
            : 'No number on file. Ask the member to add one at their next handover.');

        set('member-drawer-active', m.last_active);
        set('member-drawer-ip', m.ip
            ? m.ip + ' · updated ' + (m.profile_updated || '—')
            : 'No session on file · updated ' + (m.profile_updated || '—'));
        set('member-drawer-joined', m.joined);
        set('member-drawer-area', [m.area, m.ward].filter(Boolean).join(' · '));
        set('member-drawer-given', m.given);
        set('member-drawer-received', m.received);
        set('member-drawer-karma', m.karma);
        set('member-drawer-trust', m.trust);

        const suspension = document.getElementById('member-drawer-suspension');
        if (m.suspended && m.suspended_reason) {
            suspension.classList.remove('hidden');
            set('member-drawer-suspension-text', m.suspended_reason + (m.suspended_at ? ' — ' + m.suspended_at : ''));
        } else {
            suspension.classList.add('hidden');
        }

        form.action = '/admin/users/' + m.id + '/trust';
        actionInput.value = m.suspended ? 'reinstate' : 'suspend';
        reasonWrap.classList.toggle('hidden', m.suspended);
        reason.required = !m.suspended;
        document.getElementById('member-drawer-submit-label').textContent = m.suspended ? 'Reinstate member' : 'Suspend account';
        document.getElementById('member-drawer-submit-icon').textContent = m.suspended ? 'how_to_reg' : 'block';
    }

    window.openMemberDrawer = function (id) {
        const member = data[id];
        if (!member) return;
        paint(member);
        root.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => panel.classList.remove('translate-x-full'));
        panel.querySelector('[data-drawer-close]').focus();
    };

    window.closeMemberDrawer = function () {
        panel.classList.add('translate-x-full');
        document.body.style.overflow = '';
        setTimeout(() => root.classList.add('hidden'), 250);
    };

    root.querySelectorAll('[data-drawer-close]').forEach((el) => el.addEventListener('click', window.closeMemberDrawer));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !root.classList.contains('hidden')) window.closeMemberDrawer();
    });
})();
</script>
@endpush
