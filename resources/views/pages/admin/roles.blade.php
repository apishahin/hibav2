@extends('layouts.admin')

@section('title', 'Roles & Permissions · Steward Portal')

@section('content')
@php
    $block = 'rounded-xl bg-surface-container-lowest shadow-sm p-space-lg flex flex-col gap-space-md';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $input = 'h-11 w-full rounded-lg bg-surface-container-low px-space-md font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary';
    $e = $editing;
    $val = fn ($f, $d = '') => old($f, $e?->{$f} ?? $d);
    $picked = (array) old('permissions', $e ? ($e->permissions ?? []) : []);
    $isOwnerRow = $e && $e->name === 'super_admin';
@endphp

<div class="w-full px-gutter-mobile lg:px-space-xl py-space-lg flex flex-col gap-space-lg">

    {{-- header --}}
    <div class="flex flex-col xl:flex-row xl:items-start justify-between gap-space-lg mb-space-md">
        <div class="min-w-0">
            <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-1.5 flex-wrap">
                <span>Steward</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span>Governance</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-primary font-semibold">Roles &amp; Permissions</span>
            </div>
            <div class="flex items-baseline gap-space-sm flex-wrap">
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Roles &amp; Permissions</h1>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant hidden md:inline">রোল ও অনুমতি</span>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-1">
                Make a role, choose which parts of the panel it opens, and hand it to someone by email
                or by a link. Nothing here needs a code change.
            </p>
        </div>
        <div class="flex items-center gap-space-sm shrink-0">
            <a href="{{ route('admin.roles', ['edit' => 'new']) }}" class="inline-flex items-center gap-1.5 h-11 px-space-md rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">add</span>
                নতুন রোল
            </a>
        </div>
    </div>

    @if(session('status'))
        <div class="rounded-xl bg-primary-fixed text-on-primary-fixed px-space-lg py-space-md font-body-sm text-body-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>{{ session('status') }}
        </div>
    @endif
    @if($errors->any())
        <div class="rounded-xl bg-error-container text-on-error-container px-space-lg py-space-md">
            <ul class="list-disc pl-5 font-body-sm text-body-sm">
                @foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- a freshly minted link, shown once --}}
    @if($link)
        <div class="{{ $block }} border border-primary" data-role-link>
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">link</span>
                <h2 class="font-title-md text-title-md text-on-surface font-bold">“{{ $link['label'] }}” রোলের লিংক</h2>
            </div>
            <p class="{{ $hint }}">যে কেউ এই লিংক খুলে সাইন ইন করলে এই রোলটি পাবেন — <strong>একবারই</strong>। নতুন লিংক বানালে এটি বাতিল হয়ে যাবে।</p>
            <input class="h-11 w-full rounded-lg bg-surface-container-low px-space-md font-mono text-[12px] text-on-surface" readonly value="{{ $link['url'] }}" onclick="this.select()"/>
        </div>
    @endif

    {{-- the role list --}}
    <div class="{{ $block }}">
        <h2 class="font-title-md text-title-md text-on-surface font-bold">সব রোল ({{ $roles->count() }})</h2>

        <div class="flex flex-col gap-space-sm">
            @foreach($roles as $role)
                <div class="rounded-xl border {{ $e && $e->getKey() === $role->getKey() ? 'border-primary' : 'border-outline-variant/50' }} p-space-md flex flex-col lg:flex-row lg:items-center gap-space-md" data-role-row="{{ $role->name }}">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-space-xs flex-wrap">
                            <span class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $role->label_bn }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $role->label_en }}</span>
                            @if($role->is_builtin)
                                <span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-[10px]">সিস্টেম</span>
                            @endif
                            @if($role->name === 'super_admin')
                                <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-[10px]">সব কিছু, সবসময়</span>
                            @endif
                            <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-[10px] text-on-surface-variant">{{ \App\Support\Lang::number($holders[$role->name] ?? 0) }} জন</span>
                        </div>
                        <p class="{{ $hint }} mt-0.5">
                            {{ $role->name === 'super_admin'
                                ? 'সব অংশ, সবসময় — কোনো তালিকা মানে না।'
                                : count($role->areas()).'টি অংশ: '.collect($role->areas())->map(fn($a) => \App\Support\Permissions::AREAS[$a][0] ?? $a)->implode(' · ') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-space-xs shrink-0 flex-wrap">
                        <a href="{{ route('admin.roles', ['edit' => $role->getKey()]) }}" class="h-9 px-space-sm inline-flex items-center rounded-lg bg-surface-container font-label-sm text-label-sm">সম্পাদনা</a>
                        @if($role->name !== 'super_admin')
                            <form method="POST" action="{{ route('admin.roles.link', $role) }}">@csrf
                                <button type="submit" class="h-9 px-space-sm rounded-lg bg-surface-container font-label-sm text-label-sm">লিংক তৈরি</button>
                            </form>
                        @endif
                        @if(! $role->is_builtin)
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('রোলটি মুছে ফেলবেন?')">@csrf @method('DELETE')
                                <button type="submit" class="h-9 px-space-sm rounded-lg bg-surface-container text-on-surface-variant hover:text-error font-label-sm text-label-sm">মুছুন</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- the role form --}}
    <form method="POST" action="{{ route('admin.roles.save') }}" class="flex flex-col gap-space-lg">
        @csrf
        @if($e)<input type="hidden" name="id" value="{{ $e->getKey() }}"/>@endif

        <div class="{{ $block }}">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">{{ $e ? 'রোল সম্পাদনা' : 'নতুন রোল' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-space-md">
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">নাম (ভেতরে) *</span>
                    <input class="{{ $input }}" name="name" value="{{ $val('name') }}" maxlength="40" required
                           @if($e?->is_builtin) readonly @endif placeholder="content_editor"/>
                    <span class="{{ $hint }}">ছোট হাতের ইংরেজি, সংখ্যা, _ — ব্যবহারকারীর সারিতে এটাই লেখা থাকে।</span>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">বাংলা নাম *</span>
                    <input class="{{ $input }}" name="label_bn" value="{{ $val('label_bn') }}" maxlength="80" required placeholder="কনটেন্ট সম্পাদক"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">English name *</span>
                    <input class="{{ $input }}" name="label_en" value="{{ $val('label_en') }}" maxlength="80" required placeholder="Content editor"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">এক লাইনে কাজ</span>
                    <input class="{{ $input }}" name="description" value="{{ $val('description') }}" maxlength="300" placeholder="হোম পেজ আর ঘোষণা দেখেন, ব্যস।"/>
                </label>
            </div>
        </div>

        {{-- the permission matrix, grouped exactly like the left menu --}}
        <div class="{{ $block }}">
            <div class="flex items-start justify-between gap-3 flex-wrap">
                <div>
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">কোন কোন অংশ খুলবে</h2>
                    <p class="{{ $hint }} mt-0.5">প্রতিটি সারি বাঁ মেনুর একটি গ্রুপ — যা টিক দেবেন, ঠিক ততটুকুই দেখতে পাবেন। বাকিগুলো ৪০৩, শুধু লুকানো নয়।</p>
                </div>
                <span class="{{ $hint }}">টিক দেওয়া: <strong data-perm-count>{{ count($picked) }}</strong></span>
            </div>

            @if($isOwnerRow)
                <div class="rounded-lg bg-primary-fixed/60 p-space-md">
                    <p class="font-label-md text-label-md text-on-surface flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">verified_user</span>
                        সুপার অ্যাডমিনের অনুমতি বদলানো যায় না — এটি একটি তালিকা নয়, মালিকানা। যদি বদলানো যেত, শেষ টিকটা তুলে দিয়ে প্যানেল থেকে বেরোনোর কোনো পথ থাকত না।
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-space-md">
                    @foreach($groups as $key => $group)
                        <div class="rounded-lg bg-surface-container-low p-space-md flex flex-col gap-1.5">
                            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">{{ $group['label_bn'] }}</p>
                            @foreach($group['areas'] as $area => [$bn, $en, $section])
                                @php $canDelegate = in_array($area, $delegable, true); @endphp
                                <label class="flex items-start gap-space-xs {{ $canDelegate ? 'cursor-pointer' : 'opacity-50' }}">
                                    <input type="checkbox" name="permissions[]" value="{{ $area }}"
                                           @checked(in_array($area, $picked, true)) @disabled(! $canDelegate)
                                           class="w-4 h-4 rounded accent-primary mt-0.5"/>
                                    <span class="flex flex-col">
                                        <span class="font-body-sm text-body-sm text-on-surface">{{ $bn }}</span>
                                        @if(! $canDelegate)
                                            <span class="font-bilingual-hint text-[10px] text-on-surface-variant">কেবল সুপার অ্যাডমিন</span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="flex items-center justify-end gap-space-sm">
            @if($e)<a href="{{ route('admin.roles') }}" class="h-11 px-space-md inline-flex items-center rounded-lg bg-surface-container font-label-md text-label-md">বাতিল</a>@endif
            <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">save</span>{{ $e ? 'সংরক্ষণ করুন' : 'তৈরি করুন' }}
            </button>
        </div>
    </form>

    {{-- hand the role out --}}
    @if($e && $e->name !== 'super_admin')
        <div class="{{ $block }}">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">“{{ $e->label_bn }}” রোলটি কাকে দেবেন</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-md">
                <form method="POST" action="{{ route('admin.roles.assign', $e) }}" class="flex flex-col gap-2">
                    @csrf
                    <label class="flex flex-col gap-1">
                        <span class="{{ $label }}">ইমেইল দিয়ে সরাসরি</span>
                        <input class="{{ $input }}" type="email" name="email" placeholder="name@hiba.org" required/>
                    </label>
                    <button type="submit" class="h-11 rounded-lg bg-primary text-on-primary font-label-md text-label-md">রোলটি দিন</button>
                    <span class="{{ $hint }}">অ্যাকাউন্টটি আগেই থাকতে হবে — না থাকলে নিচের লিংকটি পাঠান।</span>
                </form>
                <form method="POST" action="{{ route('admin.roles.link', $e) }}" class="flex flex-col gap-2">
                    @csrf
                    <span class="{{ $label }}">অথবা লিংক দিয়ে</span>
                    <button type="submit" class="h-11 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">link</span>লিংক তৈরি করুন
                    </button>
                    <span class="{{ $hint }}">লিংক খুলে যে সাইন ইন করবেন তিনি এই রোল পাবেন — একবার, তারপর বাতিল।</span>
                </form>
            </div>
        </div>
    @endif

    {{-- who holds a custom role --}}
    @if($recent->isNotEmpty())
        <div class="{{ $block }}">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">সাম্প্রতিক রোল-পরিবর্তন</h2>
            <div class="flex flex-col divide-y divide-outline-variant/40">
                @foreach($recent as $u)
                    <div class="flex items-center justify-between gap-space-sm py-2">
                        <div class="min-w-0">
                            <p class="font-body-sm text-body-sm text-on-surface truncate">{{ $u->name }} · {{ $u->email }}</p>
                            <p class="{{ $hint }}">{{ $u->role }} · {{ \App\Support\Lang::date($u->updated_at, 'short') }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.roles.revoke', $u) }}">@csrf
                            <button type="submit" class="h-9 px-space-sm rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm">সদস্য করুন</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <p class="{{ $hint }}">
        যে রোলটি এই পর্দাটি চালায়, সে-ই কেবল এই পর্দাটি দেখে — “রোল ও অনুমতি” কোনো রোলে দেওয়া যায় না।
        সুপার অ্যাডমিনকে লিংক দিয়ে বা এই পর্দা দিয়ে বদলানো যায় না।
    </p>
</div>

@push('scripts')
<script>
(function () {
    var boxes = document.querySelectorAll('input[name="permissions[]"]');
    var out = document.querySelector('[data-perm-count]');
    if (!out) { return; }
    var paint = function () {
        var n = 0; boxes.forEach(function (b) { if (b.checked) { n++; } });
        out.textContent = n;
    };
    boxes.forEach(function (b) { b.addEventListener('change', paint); });
    paint();
})();
</script>
@endpush
@endsection
