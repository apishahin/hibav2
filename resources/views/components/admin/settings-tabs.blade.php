{{--
    Phone tab strip for the four System Settings screens —
    steward_general_settings_phone_layout_admin_general_settings,
    steward_languages_localization_phone_layout_admin_languages,
    steward_courier_apis_with_rotate_key_sheet_phone_layout_admin_courier_apis,
    steward_branding_appearance_phone_layout_admin_branding_and_appearance.

    The designs share this strip (General · Languages · SMS/OTP · Courier APIs ·
    Branding); only the active pill changes, so it lives in one component.
    Shown below lg only — desktop already has the sidebar.
--}}
@props(['active' => 'general'])

@php
    $tabs = [
        'general'   => ['tune', 'General', route('admin.settings')],
        'languages' => ['translate', 'Languages', route('admin.languages')],
        'sms'       => ['sms', 'SMS / OTP', route('admin.sms')],
        'courier'   => ['local_shipping', 'Courier APIs', route('admin.courier')],
        'branding'  => ['palette', 'Branding', route('admin.branding')],
    ];
@endphp

<div class="lg:hidden -mx-0 mb-space-md">
    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1 -mx-gutter-mobile px-gutter-mobile">
        @foreach($tabs as $key => [$icon, $label, $href])
            <a href="{{ $href }}"
               @if($active === $key) aria-current="page" @endif
               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-full font-label-md text-label-md transition-colors
                      {{ $active === $key ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant' }}">
                <span class="material-symbols-outlined text-[17px]">{{ $icon }}</span>
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>
