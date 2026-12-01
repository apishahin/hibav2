{{--
    PHONE — General settings —
    steward_general_settings_phone_layout_admin_general_settings.

    Header card (System Settings · Ward 15 Hub), the shared settings tab strip,
    then the design's grouped sections: Platform & Identity, support careline,
    primary hub, the handover window and the save action. The form posts to the
    same endpoint as the desktop panel; only the presentation differs.
--}}
<x-admin.settings-tabs active="general" />

<div class="lg:hidden flex flex-col gap-space-md">

    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[13px] text-primary">admin_panel_settings</span> Governance &amp; Controls
            </span>
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">System Settings</h1>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">হীবা অ্যাডমিন কনফিগারেশন · {{ $settings['hub_name'] }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.save') }}" class="flex flex-col gap-space-md">
        @csrf

        <section class="flex flex-col gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
            <div class="flex items-center gap-2">
                <span class="w-9 h-9 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">corporate_fare</span>
                </span>
                <div class="min-w-0">
                    <p class="font-title-sm text-title-sm text-on-surface font-bold">Platform &amp; Identity</p>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">প্ল্যাটফর্ম পরিচিতি</p>
                </div>
            </div>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                Core civic platform credentials, global public contact details and the default communications sent to donors and recipients across Dhaka.
            </p>

            <label class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Platform Name</span>
                <input name="platform_name" maxlength="40" value="{{ $settings['platform_name'] }}"
                       class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant flex items-center gap-1">
                    <span class="material-symbols-outlined text-[13px] text-primary">badge</span>
                    Displays in SMS headers, browser titles and legal civic notices.
                </span>
            </label>

            <label class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Support Careline Email</span>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">mail</span>
                    <input type="email" name="support_email" maxlength="120" value="{{ $settings['support_email'] }}"
                           class="w-full h-11 pl-10 pr-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </div>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant">সহায়তা ইমেল — public inbox monitored by active ward stewards.</span>
            </label>

            <label class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Primary Operational Hub</span>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">hub</span>
                    <select name="hub_name" class="w-full h-11 pl-10 pr-8 appearance-none bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach($wards as $ward)
                            <option value="{{ $ward->name_en }}" @selected($settings['hub_name'] === $ward->name_en)>{{ $ward->name_en }}</option>
                        @endforeach
                        <option value="Dhaka City" @selected($settings['hub_name'] === 'Dhaka City')>Dhaka City</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                </div>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant">প্রধান পরিচালন কেন্দ্র</span>
            </label>
        </section>

        <section class="flex flex-col gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
            <div class="flex items-center gap-2">
                <span class="w-9 h-9 rounded-lg bg-surface-container text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">schedule</span>
                </span>
                <div class="min-w-0">
                    <p class="font-title-sm text-title-sm text-on-surface font-bold">Handover window</p>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">ওটিপি মেয়াদ ও স্লট টেক্সট</p>
                </div>
            </div>
            <label class="flex items-center gap-2">
                <input type="number" name="handover_ttl" min="1" max="168" value="{{ $settings['handover_ttl'] }}"
                       class="w-24 h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                <span class="font-label-md text-label-md text-on-surface-variant">hours before a pass expires</span>
            </label>
            <div class="flex flex-col gap-2 pt-1">
                <label class="flex items-center justify-between gap-2">
                    <span class="font-label-md text-label-md text-on-surface">Show phone on public pages</span>
                    <input type="checkbox" name="show_phone" value="1" @checked($settings['show_phone']) class="w-5 h-5 accent-[color:var(--color-primary)]"/>
                </label>
                <label class="flex items-center justify-between gap-2">
                    <span class="font-label-md text-label-md text-on-surface">Maintenance mode</span>
                    <input type="checkbox" name="maintenance" value="1" @checked($settings['maintenance']) class="w-5 h-5 accent-[color:var(--color-primary)]"/>
                </label>
            </div>
        </section>

        <button type="submit" data-mobile-save="1" class="inline-flex items-center justify-center gap-2 px-space-md py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> Save configuration
        </button>
    </form>
</div>
