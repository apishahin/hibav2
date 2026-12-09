@extends('layouts.admin')

@section('title', 'Announcements & Popups · Steward Portal')

@section('content')
@php
    $block = 'rounded-xl bg-surface-container-lowest shadow-sm p-space-lg flex flex-col gap-space-md';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $input = 'h-11 w-full rounded-lg bg-surface-container-low px-space-md font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary';
    $area = 'w-full rounded-lg bg-surface-container-low p-space-md font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary';
    $e = $editing;
    $val = fn ($f, $d = '') => old($f, $e?->{$f} ?? $d);
    $on = fn ($f) => (bool) old($f, $e?->{$f} ?? false);
    $picked = fn ($f) => (array) old($f, $e?->{$f} ?? []);
@endphp

<div class="w-full px-gutter-mobile lg:px-space-xl py-space-lg flex flex-col gap-space-lg">

    {{-- ---------------------------------------------------------------- header --}}
    <div class="flex flex-col xl:flex-row xl:items-start justify-between gap-space-lg mb-space-md">
        <div class="min-w-0">
            <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-1.5 flex-wrap">
                <span>Steward</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span>Community &amp; Growth</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-primary font-semibold">Announcements</span>
            </div>
            <div class="flex items-baseline gap-space-sm flex-wrap">
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Announcements &amp; Popups</h1>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant hidden md:inline">ঘোষণা ও পপআপ</span>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-1">
                What appears over the page, to whom, on which pages, and how often. Every rule below is
                enforced by the server, and the popup itself is drawn only when the rules allow it.
            </p>
        </div>
        <div class="flex items-center gap-space-sm shrink-0">
            <a href="{{ route('admin.announcements', ['edit' => 'new']) }}" class="inline-flex items-center gap-1.5 h-11 px-space-md rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">add</span>
                নতুন ঘোষণা
            </a>
        </div>
    </div>

    @if(session('status'))
        <div class="rounded-xl bg-primary-fixed text-on-primary-fixed px-space-lg py-space-md font-body-sm text-body-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl bg-error-container text-on-error-container px-space-lg py-space-md">
            <p class="font-label-lg text-label-lg font-semibold mb-1">সংরক্ষণ করা যায়নি</p>
            <ul class="list-disc pl-5 font-body-sm text-body-sm">
                @foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- ---------------------------------------------------------------- system switches --}}
    <form method="POST" action="{{ route('admin.announcements.settings') }}" class="{{ $block }}">
        @csrf
        <div class="flex items-start justify-between gap-space-sm flex-wrap">
            <div>
                <h2 class="font-title-md text-title-md text-on-surface font-bold">পুরো ব্যবস্থার সুইচ</h2>
                <p class="{{ $hint }} mt-0.5">এই পর্দার উপরের সুইচ বন্ধ থাকলে নিচের কোনো ঘোষণা কোথাও দেখাবে না — কোডে কিছু বদলাতে হবে না।</p>
            </div>
            <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-md rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">save</span>
                সংরক্ষণ
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
            <label class="flex items-start gap-space-sm p-space-md rounded-lg bg-surface-container-low cursor-pointer">
                <input type="checkbox" name="on" value="1" @checked($settings['on']) class="w-5 h-5 rounded accent-primary mt-0.5"/>
                <span class="flex flex-col">
                    <span class="{{ $label }}">পপআপ চালু</span>
                    <span class="{{ $hint }}">বন্ধ করলে পুরো ব্যবস্থা নীরব — জরুরি অবস্থায় এক চেপে থামানোর সুইচ।</span>
                </span>
            </label>
            <label class="flex items-start gap-space-sm p-space-md rounded-lg bg-surface-container-low cursor-pointer">
                <input type="checkbox" name="first_visit" value="1" @checked($settings['first_visit']) class="w-5 h-5 rounded accent-primary mt-0.5"/>
                <span class="flex flex-col">
                    <span class="{{ $label }}">প্রথম ভিজিটে স্বাগতম</span>
                    <span class="{{ $hint }}">নতুন দর্শক একবার স্বাগতম-বার্তা পাবে, তারপর আর নয়।</span>
                </span>
            </label>
            <label class="flex items-start gap-space-sm p-space-md rounded-lg bg-surface-container-low cursor-pointer">
                <input type="checkbox" name="respect_reduced_motion" value="1" @checked($settings['respect_reduced_motion']) class="w-5 h-5 rounded accent-primary mt-0.5"/>
                <span class="flex flex-col">
                    <span class="{{ $label }}">কম-অ্যানিমেশন মানুন</span>
                    <span class="{{ $hint }}">ফোনের “motion কমাও” সেটিংস থাকলে অ্যানিমেশন ছাড়াই খুলবে।</span>
                </span>
            </label>
        </div>
        <p class="{{ $hint }}">
            একসাথে সর্বোচ্চ <strong>একটাই</strong> পপআপ দেখা যাবে — এটি বন্ধ করা যায় না (দুটি ডায়ালগ একসাথে মানে একটিও পড়া হয় না)।
        </p>
    </form>

    {{-- ---------------------------------------------------------------- the list --}}
    <div class="{{ $block }}">
        <div class="flex items-center justify-between gap-space-sm flex-wrap">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">সব ঘোষণা ({{ $announcements->count() }})</h2>
            <span class="{{ $hint }}">উপরেরটি আগে দেখানো হয় (priority), একসাথে কেবল একটি</span>
        </div>

        @forelse($announcements as $a)
            @php($s = $stats[$a->getKey()])
            <div class="rounded-xl border {{ $e && $e->getKey() === $a->getKey() ? 'border-primary' : 'border-outline-variant/50' }} p-space-md flex flex-col lg:flex-row lg:items-center gap-space-md" data-announcement-row="{{ $a->getKey() }}">
                <div class="flex items-start gap-space-sm min-w-0 flex-1">
                    <span class="material-symbols-outlined text-primary shrink-0 mt-0.5">{{ ['modal'=>'web_asset','banner'=>'campaign','sheet'=>'vertical_align_bottom','toast'=>'notifications'][$a->kind] ?? 'web_asset' }}</span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-space-xs flex-wrap">
                            <span class="font-label-lg text-label-lg text-on-surface font-semibold truncate">{{ $a->name }}</span>
                            <span class="px-2 py-0.5 rounded-full font-label-sm text-[10px] {{ $a->is_active ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-high text-on-surface-variant' }}">
                                {{ $a->is_active ? 'চালু' : 'বন্ধ' }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-[10px]">{{ $a->kind }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-[10px]">{{ $a->audience }}</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate mt-0.5">{{ $a->text('title') }}</p>
                        {{-- why it is not showing, in one line, when it is not --}}
                        @php($reason = $a->is_active ? \App\Support\Popups::why($a, request()->route()?->getName() ?? 'home', auth()->user(), 'preview-token') : 'ঘোষণাটি বন্ধ আছে।')
                        @if($reason)
                            <p class="font-bilingual-hint text-[11px] text-on-surface-variant mt-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">info</span>{{ $reason }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-4 gap-space-sm text-center shrink-0">
                    @foreach(['impressions'=>'দেখা','people'=>'জন','clicks'=>'চাপ','dismissals'=>'বন্ধ'] as $k=>$lab)
                        <div class="rounded-lg bg-surface-container-low px-space-sm py-1.5">
                            <p class="font-label-lg text-label-lg text-on-surface font-semibold">{{ \App\Support\Lang::number($s[$k] ?? 0) }}</p>
                            <p class="font-bilingual-hint text-[10px] text-on-surface-variant">{{ $lab }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center gap-space-xs shrink-0 flex-wrap">
                    @if($s['ctr'] !== null)
                        <span class="{{ $hint }}">CTR {{ $s['ctr'] }}%</span>
                    @endif
                    <a href="{{ route('admin.announcements', ['edit' => $a->getKey()]) }}" class="h-9 px-space-sm inline-flex items-center rounded-lg bg-surface-container font-label-sm text-label-sm">সম্পাদনা</a>
                    <form method="POST" action="{{ route('admin.announcements.toggle', $a) }}">@csrf
                        <button type="submit" class="h-9 px-space-sm rounded-lg bg-surface-container font-label-sm text-label-sm">{{ $a->is_active ? 'বন্ধ করুন' : 'চালু করুন' }}</button>
                    </form>
                    @if($s['dismissals'] > 0)
                        <form method="POST" action="{{ route('admin.announcements.rearm', $a) }}">@csrf
                            <button type="submit" class="h-9 px-space-sm rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm" title="যাঁরা “আর দেখাবে না” চেপেছেন, তাঁদের আবার দেখান">আবার দেখাও ({{ \App\Support\Lang::number($s['dismissals']) }})</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.announcements.destroy', $a) }}" onsubmit="return confirm('ঘোষণাটি মুছে ফেলবেন? এর পরিসংখ্যানও মুছে যাবে।')">@csrf @method('DELETE')
                        <button type="submit" class="h-9 px-space-sm rounded-lg bg-surface-container text-on-surface-variant hover:text-error font-label-sm text-label-sm">মুছুন</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-xl bg-surface-container-low p-space-lg text-center">
                <p class="font-label-lg text-label-lg text-on-surface">এখনো কোনো ঘোষণা নেই।</p>
                <p class="{{ $hint }} mt-1">একটি তৈরি করুন — “নতুন ঘোষণা” বোতাম, তারপর নিচের ফর্মটি পূরণ করুন। বন্ধ (inactive) অবস্থায় তৈরি হয়, তাই ভুল করে কিছুই প্রকাশ পাবে না।</p>
            </div>
        @endforelse
    </div>

    {{-- ---------------------------------------------------------------- the form --}}
    <form method="POST" action="{{ route('admin.announcements.save') }}" class="flex flex-col gap-space-lg">
        @csrf
        @if($e)<input type="hidden" name="id" value="{{ $e->getKey() }}"/>@endif

        <div class="{{ $block }}">
            <div class="flex items-center justify-between gap-space-sm flex-wrap">
                <h2 class="font-title-md text-title-md text-on-surface font-bold">{{ $e ? 'ঘোষণাটি সম্পাদনা' : 'নতুন ঘোষণা' }}</h2>
                <label class="flex items-center gap-space-sm cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked($on('is_active')) class="w-5 h-5 rounded accent-primary"/>
                    <span class="{{ $label }}">চালু</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">নাম (স্টুয়ার্ডের জন্য) *</span>
                    <input class="{{ $input }}" name="name" value="{{ $val('name') }}" maxlength="120" required/>
                    <span class="{{ $hint }}">এটি কেবল এই পর্দায় দেখা যায়, দর্শক কখনো দেখে না।</span>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">ধরন *</span>
                    <select class="{{ $input }}" name="kind">
                        @foreach($kinds as $k => $lab)
                            <option value="{{ $k }}" @selected($val('kind','modal') === $k)>{{ $lab }}</option>
                        @endforeach
                    </select>
                    <span class="{{ $hint }}">ব্যানার ও টোস্ট কিবোর্ড আটকে রাখে না; মোডাল ও শিট আটকে রাখে (নিচে দেখুন)।</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">কে দেখবে *</span>
                    <select class="{{ $input }}" name="audience">
                        @foreach($audiences as $k => $lab)
                            <option value="{{ $k }}" @selected($val('audience','everyone') === $k)>{{ $lab }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">প্রাথমিক (priority)</span>
                    <input class="{{ $input }}" type="number" name="priority" min="-99" max="99" value="{{ $val('priority', 0) }}"/>
                    <span class="{{ $hint }}">বড় সংখ্যা আগে — একসাথে কেবল একটি দেখানো হয়।</span>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">ছবি (ঐচ্ছিক)</span>
                    <input class="{{ $input }}" name="image" value="{{ $val('image') }}" placeholder="drive.jpg" maxlength="120"/>
                    <span class="{{ $hint }}">শুধু ফাইলের নাম — `public/images/`-এর ভেতরে।</span>
                </label>
            </div>
        </div>

        {{-- words, both languages --}}
        <div class="{{ $block }}">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">লেখা (বাংলা ও ইংরেজি)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">শিরোনাম — বাংলা *</span>
                    <input class="{{ $input }}" name="title_bn" value="{{ $val('title_bn') }}" maxlength="160" required/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">Title — English *</span>
                    <input class="{{ $input }}" name="title_en" value="{{ $val('title_en') }}" maxlength="160" required/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">বর্ণনা — বাংলা</span>
                    <textarea class="{{ $area }}" name="body_bn" rows="4" maxlength="600">{{ $val('body_bn') }}</textarea>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">Body — English</span>
                    <textarea class="{{ $area }}" name="body_en" rows="4" maxlength="600">{{ $val('body_en') }}</textarea>
                </label>
            </div>
            <p class="{{ $hint }}">দর্শক নিজের ভাষায় লেখাটি দেখবে; এক ভাষা খালি থাকলে অন্যটি দেখানো হবে — কখনো ফাঁকা শিরোনাম নয়।</p>
        </div>

        {{-- buttons --}}
        <div class="{{ $block }}">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">বোতাম</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">প্রধান বোতাম — বাংলা</span>
                    <input class="{{ $input }}" name="primary_label_bn" value="{{ $val('primary_label_bn') }}" maxlength="60" placeholder="ক্যাম্পেইন দেখুন"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">Primary label — English</span>
                    <input class="{{ $input }}" name="primary_label_en" value="{{ $val('primary_label_en') }}" maxlength="60" placeholder="See the campaign"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">প্রধান বোতামের গন্তব্য</span>
                    <select class="{{ $input }}" name="primary_route">
                        <option value="">— কিছু না —</option>
                        @foreach($routes as $name => $lab)
                            <option value="{{ $name }}" @selected($val('primary_route') === $name)>{{ $lab }} ({{ $name }})</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">দ্বিতীয় বোতাম — বাংলা</span>
                    <input class="{{ $input }}" name="secondary_label_bn" value="{{ $val('secondary_label_bn') }}" maxlength="60" placeholder="পরে"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">Secondary label — English</span>
                    <input class="{{ $input }}" name="secondary_label_en" value="{{ $val('secondary_label_en') }}" maxlength="60" placeholder="Later"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">দ্বিতীয় বোতামের গন্তব্য</span>
                    <select class="{{ $input }}" name="secondary_route">
                        <option value="">— কিছু না —</option>
                        @foreach($routes as $name => $lab)
                            <option value="{{ $name }}" @selected($val('secondary_route') === $name)>{{ $lab }} ({{ $name }})</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">“আর দেখাবে না” — বাংলা</span>
                    <input class="{{ $input }}" name="dismiss_label_bn" value="{{ $val('dismiss_label_bn') }}" maxlength="60" placeholder="আর দেখাবে না"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">“Do not show again” — English</span>
                    <input class="{{ $input }}" name="dismiss_label_en" value="{{ $val('dismiss_label_en') }}" maxlength="60" placeholder="Do not show again"/>
                </label>
                <div class="rounded-lg bg-surface-container-low p-space-sm">
                    <p class="{{ $hint }}">বোতামের গন্তব্য অ্যাপের নিজের পাতার তালিকা থেকে — বাইরের কোনো লিংক লেখা যায় না, তাই এই পর্দা দিয়ে দর্শককে অন্য কোথাও পাঠানো সম্ভব নয়।</p>
                </div>
            </div>
        </div>

        {{-- where --}}
        <div class="{{ $block }}">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">কোথায় দেখাবে</h2>
            <p class="{{ $hint }}">কিছুই না বাছলে সব পাতায় (নিচের নিষিদ্ধ পাতাগুলো ছাড়া)।</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1">
                    <span class="{{ $label }}">শুধু এই পাতাগুলোতে</span>
                    <div class="rounded-lg bg-surface-container-low p-space-sm grid grid-cols-1 sm:grid-cols-2 gap-1 max-h-64 overflow-y-auto">
                        @foreach($pages as $name => $lab)
                            <label class="flex items-center gap-space-xs cursor-pointer">
                                <input type="checkbox" name="pages_on[]" value="{{ $name }}" @checked(in_array($name, $picked('pages_on'), true)) class="w-4 h-4 rounded accent-primary"/>
                                <span class="font-body-sm text-body-sm">{{ $lab }}</span>
                                @if(in_array($name, $never, true))<span class="font-bilingual-hint text-[10px] text-error">নিষিদ্ধ</span>@endif
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="{{ $label }}">এই পাতাগুলোতে কখনো নয়</span>
                    <div class="rounded-lg bg-surface-container-low p-space-sm grid grid-cols-1 sm:grid-cols-2 gap-1 max-h-64 overflow-y-auto">
                        @foreach($pages as $name => $lab)
                            <label class="flex items-center gap-space-xs cursor-pointer">
                                <input type="checkbox" name="pages_off[]" value="{{ $name }}" @checked(in_array($name, $picked('pages_off'), true)) class="w-4 h-4 rounded accent-primary"/>
                                <span class="font-body-sm text-body-sm">{{ $lab }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="rounded-lg bg-error-container/40 p-space-sm">
                <p class="font-label-sm text-label-sm text-on-surface flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">block</span>
                    সবসময় নিষিদ্ধ (কোডে আটকানো): {{ implode(' · ', $never) }}
                </p>
                <p class="{{ $hint }}">উপহার দেওয়ার তিন ধাপের ফর্ম, আর হস্তান্তরের PIN-এর পর্দা — সেখানে পপআপ কখনো আসবে না, সেটিংসে কিছু বাছলেও।</p>
            </div>
        </div>

        {{-- when / how often --}}
        <div class="{{ $block }}">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">কখন ও কতবার</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-space-md">
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">কত সেকেন্ড পরে</span>
                    <input class="{{ $input }}" type="number" name="delay_seconds" min="0" max="60" value="{{ $val('delay_seconds', 0) }}"/>
                    <span class="{{ $hint }}">০ = সাথে সাথে</span>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">স্ক্রল কত % হলে</span>
                    <input class="{{ $input }}" type="number" name="scroll_percent" min="0" max="100" value="{{ $val('scroll_percent', 0) }}"/>
                    <span class="{{ $hint }}">০ = স্ক্রলেনির জন্য অপেক্ষা নয়</span>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">কত ঘণ্টায় একবার</span>
                    <input class="{{ $input }}" type="number" name="frequency_hours" min="0" max="720" value="{{ $val('frequency_hours', 0) }}"/>
                    <span class="{{ $hint }}">০ = সীমা নেই</span>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">সর্বোচ্চ কতবার</span>
                    <input class="{{ $input }}" type="number" name="max_views" min="1" max="99" value="{{ $val('max_views') }}"/>
                    <span class="{{ $hint }}">খালি = সীমা নেই</span>
                </label>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-space-md">
                <label class="flex items-center gap-space-sm p-space-md rounded-lg bg-surface-container-low cursor-pointer">
                    <input type="checkbox" name="first_visit_only" value="1" @checked($on('first_visit_only')) class="w-5 h-5 rounded accent-primary"/>
                    <span class="{{ $label }}">শুধু প্রথম ভিজিটে</span>
                </label>
                <label class="flex items-center gap-space-sm p-space-md rounded-lg bg-surface-container-low cursor-pointer">
                    <input type="checkbox" name="once_per_session" value="1" @checked($on('once_per_session')) class="w-5 h-5 rounded accent-primary"/>
                    <span class="{{ $label }}">প্রতি সেশনে একবার</span>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">শুরু</span>
                    <input class="{{ $input }}" type="datetime-local" name="starts_at" value="{{ $val('starts_at') ? \Illuminate\Support\Carbon::parse($val('starts_at'))->format('Y-m-d\TH:i') : '' }}"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="{{ $label }}">শেষ</span>
                    <input class="{{ $input }}" type="datetime-local" name="ends_at" value="{{ $val('ends_at') ? \Illuminate\Support\Carbon::parse($val('ends_at'))->format('Y-m-d\TH:i') : '' }}"/>
                    <span class="{{ $hint }}">শেষের পরে নিজে থেকেই বন্ধ — মুছতে হবে না।</span>
                </label>
            </div>
            <div class="rounded-lg bg-surface-container-low p-space-sm">
                <p class="font-label-sm text-label-sm text-on-surface flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">accessibility_new</span>
                    অ্যাক্সেসিবিলিটি (কোডে আটকানো, বন্ধ করা যায় না)
                </p>
                <p class="{{ $hint }}">Esc বন্ধ করে · কিবোর্ড ফোকাস ডায়ালগের ভেতরে থাকে · ফোনে ৬০%-এর বেশি ঢাকে না · “আর দেখাবে না” সার্ভারে সংরক্ষিত · একসাথে একটি · অনলাইন-অফলাইন পাতায় কিছুই না।</p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-space-sm">
            @if($e)
                <a href="{{ route('admin.announcements') }}" class="h-11 px-space-md inline-flex items-center rounded-lg bg-surface-container font-label-md text-label-md">বাতিল</a>
            @endif
            <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">save</span>
                {{ $e ? 'সংরক্ষণ করুন' : 'তৈরি করুন' }}
            </button>
        </div>
    </form>
</div>
@endsection
