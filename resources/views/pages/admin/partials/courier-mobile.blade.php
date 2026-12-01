{{--
    PHONE — Courier & logistics —
    steward_courier_apis_with_rotate_key_sheet_phone_layout_admin_courier_apis.

    Freight header with the on-time figure, the shared settings tab strip, then
    the dispatch mode card, the pickup hub card and the API key block with the
    rotate-key action.
--}}
<x-admin.settings-tabs active="courier" />

<div class="lg:hidden flex flex-col gap-space-md">

    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">Courier APIs</h1>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">কুরিয়ার ও লজিস্টিকস · bulky civic freight</p>
        </div>
        <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold">
            <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span> Live gateway
        </span>
    </div>

    <section class="flex items-center gap-2.5 p-space-md rounded-2xl bg-primary text-on-primary">
        <span class="w-10 h-10 rounded-xl bg-on-primary/15 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]">handshake</span>
        </span>
        <div class="min-w-0">
            <p class="font-title-sm text-title-sm font-bold">Mutual Aid Freight</p>
            <p class="font-bilingual-hint text-bilingual-hint text-on-primary/85">Zero-fee civic dignity transit · 98.4% on-time</p>
        </div>
    </section>

    <form method="POST" action="{{ route('admin.courier.save') }}" class="flex flex-col gap-space-md">
        @csrf

        <section class="flex flex-col gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
            <div class="flex items-center gap-2">
                <span class="w-9 h-9 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">forklift</span>
                </span>
                <div class="min-w-0">
                    <p class="font-title-sm text-title-sm text-on-surface font-bold">Provider &amp; dispatch mode</p>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">সক্রিয় লজিস্টিকস পার্টনার</p>
                </div>
            </div>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                Connect authorised civic delivery partners for bulky donations — hospital beds, mahogany desks — that need motorised transport across metropolitan zones.
            </p>

            <label class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Active logistics partner</span>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">local_shipping</span>
                    <select name="provider" class="w-full h-11 pl-10 pr-8 appearance-none bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach(['pathao' => 'Pathao Logistics', 'steadfast' => 'Steadfast Courier', 'redx' => 'RedX', 'paperfly' => 'Paperfly'] as $value => $label)
                            <option value="{{ $value }}" @selected($settings['provider'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                </div>
            </label>

            <label class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Primary pickup hub</span>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">pin_drop</span>
                    <select name="pickup_hub" class="w-full h-11 pl-10 pr-8 appearance-none bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach($hubs as $hub)
                            <option value="{{ $hub->name_en }}" @selected($settings['pickup_hub'] === $hub->name_en)>{{ $hub->name_en }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                </div>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant">প্রধান পিকআপ হাব কেন্দ্র</span>
            </label>

            <label class="flex items-center justify-between gap-2 py-1">
                <span class="font-label-md text-label-md text-on-surface">Auto-dispatch bulky items</span>
                <input type="checkbox" name="auto_dispatch" value="1" @checked($settings['auto_dispatch']) class="w-5 h-5 accent-[color:var(--color-primary)]"/>
            </label>
        </section>

        <section class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <p class="font-title-sm text-title-sm text-on-surface font-bold">API key</p>
                <span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm {{ $settings['has_key'] ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-error-container text-on-error-container' }}">
                    {{ $settings['has_key'] ? 'Configured' : 'Not set' }}
                </span>
            </div>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                Keys are stored encrypted and never echoed back in full. Rotating a key disables the previous one immediately.
            </p>
            <input name="api_key" type="password" placeholder="•••• •••• •••• ••••" maxlength="255" autocomplete="new-password"
                   class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-mono text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
            <button type="submit" data-mobile-save="1" class="inline-flex items-center justify-center gap-2 px-space-md py-2.5 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">key</span> Save &amp; rotate key
            </button>
        </section>
    </form>
</div>
