@extends('layouts.admin')

@section('title', 'General Settings · Hiba')

@section('content')

{{-- Phone layout — steward_general_settings_phone_layout_admin_general_settings --}}
@include('pages.admin.partials.settings-mobile')

<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['System Settings', 'General Settings']"
        title="General Settings"
        bn="সাধারণ সেটিংস"
        description="Platform identity, the active hub, and the handover window. These values feed the public header, the impact counters, and the OTP expiry copy.">
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.settings.save') }}" class="grid grid-cols-1 xl:grid-cols-12 gap-space-xl items-start">
        @csrf

        <div class="xl:col-span-7 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <div class="flex items-center gap-space-sm mb-space-md">
                <span class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">tune</span>
                </span>
                <div>
                    <h2 class="font-title-md text-title-md text-on-surface">Platform Identity</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Shown in page titles, emails and the public footer.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Platform name</span>
                    <input name="platform_name" value="{{ $settings['platform_name'] }}" maxlength="40"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Support email</span>
                    <input type="email" name="support_email" value="{{ $settings['support_email'] }}" maxlength="120"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Active hub</span>
                    <select name="hub_name" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach($wards as $ward)
                            <option value="{{ $ward->name_en }}" @selected($settings['hub_name'] === $ward->name_en)>{{ $ward->name_en }}</option>
                        @endforeach
                        <option value="Dhaka City" @selected($settings['hub_name'] === 'Dhaka City')>Dhaka City</option>
                    </select>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Handover window (hours)</span>
                    <input type="number" name="handover_ttl" value="{{ $settings['handover_ttl'] }}" min="1" max="168"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>
            </div>

            <div class="mt-space-md space-y-2">
                <label class="flex items-start gap-space-sm cursor-pointer">
                    <input type="checkbox" name="show_phone" value="1" @checked($settings['show_phone'])
                           class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                    <span>
                        <span class="font-body-sm text-body-sm text-on-surface block">Reveal member phone numbers to mediators</span>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Off by default — calls route through the proxy number.</span>
                    </span>
                </label>

                <label class="flex items-start gap-space-sm cursor-pointer">
                    <input type="checkbox" name="maintenance" value="1" @checked($settings['maintenance'])
                           class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                    <span>
                        <span class="font-body-sm text-body-sm text-on-surface block">Maintenance mode (stewards can still sign in)</span>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">The public site shows a notice instead of listings.</span>
                    </span>
                </label>
            </div>

            {{-- ধাপ B — location policy: what the picker does, and how far a distance may travel --}}
            <div class="mt-space-xl pt-space-lg border-t border-outline-variant/40">
                <div class="flex items-center gap-space-sm mb-space-md">
                    <span class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined">pin_drop</span>
                    </span>
                    <div>
                        <h2 class="font-title-md text-title-md text-on-surface">Location &amp; Distance</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">এলাকা ও দূরত্ব — the tree behind every “area” field.</p>
                    </div>
                    <a href="{{ route('admin.locations') }}" class="ml-auto font-label-sm text-label-sm text-primary hover:underline">Manage tree →</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">Default division</span>
                        <select name="default_division" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">— none —</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}" @selected($location['default_division'] === $division->id)>{{ $division->name_bn }} ({{ $division->name_en }})</option>
                            @endforeach
                        </select>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Pre-selected where a member has no saved location.</span>
                    </label>

                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">Distance unit</span>
                        <select name="distance_unit" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="km" @selected($location['distance_unit'] === 'km')>Kilometres (কিমি)</option>
                            <option value="mi" @selected($location['distance_unit'] === 'mi')>Miles (মাইল)</option>
                        </select>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Every distance on the site follows this.</span>
                    </label>

                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">Auto-detect</span>
                        <select name="detect_default" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="auto" @selected($location['detect_default'] === 'auto')>Offer the button (auto)</option>
                            <option value="manual" @selected($location['detect_default'] === 'manual')>Manual only</option>
                        </select>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Manual hides “আমার লোকেশন নিন”.</span>
                    </label>
                </div>

                <label class="flex items-start gap-space-sm cursor-pointer mt-space-md">
                    <input type="checkbox" name="show_distance_public" value="1" @checked($location['show_distance_public'])
                           class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                    <span>
                        <span class="font-body-sm text-body-sm text-on-surface block">Show distance on public gift pages</span>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            Off = guests see the area only. A member always sees their own distance; exact coordinates are never shown to anyone.
                        </span>
                    </span>
                </label>
            </div>

            {{-- ------------------------------------------ ধাপ C: Handover policy --}}
            <div class="mt-space-xl pt-space-lg border-t border-outline-variant/40">
                <div class="flex items-center gap-space-sm mb-space-md">
                    <span class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined">handshake</span>
                    </span>
                    <div>
                        <h2 class="font-title-md text-title-md text-on-surface">Handover policy</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            হস্তান্তরের নিয়ম — কোন মাধ্যম খোলা, কত আগে সময় লাগবে, কতদিন পরে লিস্ট থেকে সরে যাবে।
                        </p>
                    </div>
                </div>

                <span class="font-label-md text-label-md text-on-surface-variant">মাধ্যম (দাতা এগুলোর মধ্য থেকে বেছে নেবেন)</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm mt-1">
                    @foreach($handoverMethods as $key => [$bn, $en, $icon])
                        <label class="flex items-start gap-2 p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer">
                            <input type="checkbox" name="methods[]" value="{{ $key }}" @checked(in_array($key, $handover['methods'], true))
                                   class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                            <span>
                                <span class="flex items-center gap-1.5 font-body-sm text-body-sm text-on-surface">
                                    <span class="material-symbols-outlined text-[16px] text-primary">{{ $icon }}</span> {{ $bn }}
                                </span>
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $en }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-1">
                    অন্তত একটি খোলা থাকবে — সব বন্ধ করলে হাব নিজে থেকেই চালু হয়ে যাবে।
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-space-md mt-space-md">
                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">ডিফল্ট মাধ্যম</span>
                        <select name="default_method" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            @foreach($handoverMethods as $key => [$bn])
                                <option value="{{ $key }}" @selected($handover['default_method'] === $key)>{{ $bn }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">কত ঘণ্টা আগে নোটিশ লাগবে</span>
                        <input type="number" name="min_notice_hours" min="0" max="168" value="{{ $handover['min_notice_hours'] }}"
                               class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">এখন: {{ $handover['min_notice_hours'] }} ঘণ্টা</span>
                    </label>

                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">সর্বোচ্চ কত দিন পরে</span>
                        <input type="number" name="max_days_ahead" min="1" max="365" value="{{ $handover['max_days_ahead'] }}"
                               class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                    </label>

                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">স্লট (মিনিট)</span>
                        <input type="number" name="slot_minutes" min="5" max="240" value="{{ $handover['slot_minutes'] }}"
                               class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                    </label>

                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">কত দিন পরে লিস্ট থেকে সরে যাবে</span>
                        <input type="number" name="expiry_days" min="1" max="365" value="{{ $handover['expiry_days'] }}"
                               class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">দাতা চাইলে বাড়াতে পারবেন</span>
                    </label>

                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">সর্বোচ্চ কতবার তারিখ বদলানো</span>
                        <input type="number" name="max_reschedules" min="0" max="20" value="{{ $handover['max_reschedules'] }}"
                               class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                    </label>
                </div>

                <div class="flex flex-col gap-2 mt-space-md">
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" name="date_required" value="1" @checked($handover['date_required'])
                               class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                        <span class="font-body-sm text-body-sm text-on-surface">তারিখ বাধ্যতামূলক <span class="text-on-surface-variant">(বন্ধ রাখলে দাতা তারিখ ছাড়াও অনুমোদন করতে পারবেন)</span></span>
                    </label>
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" name="reschedule_allowed" value="1" @checked($handover['reschedule_allowed'])
                               class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                        <span class="font-body-sm text-body-sm text-on-surface">পরে তারিখ বদলানোর সুযোগ <span class="text-on-surface-variant">(দুই পক্ষই পারবেন)</span></span>
                    </label>
                </div>

                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-space-sm">
                    সময়মতো না নিলে উপহারটি নিজে থেকেই তালিকা থেকে সরে যাবে (নির্ধারিত হলে হস্তান্তর বাতিল হয়ে উপহার আবার খোলা হবে)।
                    দৈনিক চেক: <code class="px-1 rounded bg-surface-container">php artisan hiba:expire-stale</code>
                </p>
            </div>

            {{-- ============================================ ধাপ F — request limits --}}
            <div class="mt-space-xl pt-space-lg border-t border-outline-variant/40">
                <div class="flex items-center gap-space-sm mb-space-md">
                    <span class="w-10 h-10 rounded-xl bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center">
                        <span class="material-symbols-outlined">rule</span>
                    </span>
                    <div>
                        <h2 class="font-title-md text-title-md text-on-surface">Request limit · কে কতটি উপহার চাইতে পারবেন</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            একটি নিয়ম, সব পথে — উপহারের পেজ, ক্যাটালগ কার্ড, মডাল, এক-চাপের লিঙ্ক।
                            ক্রম: কনফার্ম করা হস্তান্তর → দান-শর্ত → তারিখের সীমা → নির্দিষ্ট তারিখ →
                            সাপ্তাহিক দিন → দৈনিক সীমা → ক্যাটাগরি।
                        </p>
                    </div>
                </div>

                <label class="flex items-start gap-2 cursor-pointer">
                    <input type="checkbox" name="limit_enabled" value="1" @checked($requestLimit['enabled'])
                           class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                    <span class="font-body-sm text-body-sm text-on-surface">সীমা চালু <span class="text-on-surface-variant">(বন্ধ রাখলে কেউ যত ইচ্ছা আবেদন করতে পারবেন)</span></span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md mt-space-md">
                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">মোড</span>
                        <select name="limit_mode" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="daily" @selected($requestLimit['mode'] === 'daily')>প্রতিদিনের সীমা</option>
                            <option value="dates" @selected($requestLimit['mode'] === 'dates')>তারিখভিত্তিক</option>
                            <option value="both" @selected($requestLimit['mode'] === 'both')>দুটোই (তারিখের নিয়ম আগে)</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">প্রতিদিন সর্বোচ্চ</span>
                        <input type="number" name="daily_max" min="0" max="99" value="{{ $requestLimit['daily_max'] }}"
                               class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">০ = ওই দিন সম্পূর্ণ বন্ধ</span>
                    </label>
                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">কোন আবেদন গোনা হবে</span>
                        <select name="count_status" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="pending_approved" @selected($requestLimit['count_status'] === 'pending_approved')>অপেক্ষমাণ + অনুমোদিত</option>
                            <option value="pending" @selected($requestLimit['count_status'] === 'pending')>শুধু অপেক্ষমাণ</option>
                            <option value="active" @selected($requestLimit['count_status'] === 'active')>অপেক্ষমাণ + অনুমোদিত + চলমান</option>
                        </select>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">বাতিল/ফিরিয়ে নেওয়া কখনো গোনা হয় না</span>
                    </label>
                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">দেওয়া হিসাব (give to get)</span>
                        <input type="number" name="given_ratio" min="1" max="20" value="{{ $requestLimit['given_ratio'] }}"
                               class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">১ = একটি দিলে একটি নেওয়ার আবেদন</span>
                    </label>
                </div>

                <div class="flex flex-col gap-2 mt-space-md">
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" name="block_while_handover_open" value="1" @checked($requestLimit['block_while_handover_open'])
                               class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                        <span class="font-body-sm text-body-sm text-on-surface">কনফার্ম করা হস্তান্তর চলাকালে নতুন আবেদন বন্ধ <span class="text-on-surface-variant">(সম্পন্ন/বাতিল হলে আবার খুলে যাবে)</span></span>
                    </label>
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" name="give_to_get" value="1" @checked($requestLimit['give_to_get'])
                               class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                        <span class="font-body-sm text-body-sm text-on-surface">একটি উপহার না দিলে আবেদন করা যাবে না</span>
                    </label>
                </div>

                {{-- exact dates --}}
                <div class="mt-space-md rounded-xl bg-surface-container-low p-space-sm">
                    <span class="font-label-md text-label-md text-on-surface">নির্দিষ্ট তারিখের সীমা</span>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mb-2">যেমন ১০ ডিসেম্বর ৫টি। একই তারিখে নতুন নিয়ম লিখলে সেটি বদলে যাবে।</p>
                    <div class="flex flex-col gap-2">
                        @foreach(array_slice(array_merge($requestLimit['date_limits'], $requestLimit['date_limits'] === [] ? ['' => ''] : []), 0, 12) as $date => $max)
                            <div class="flex items-center gap-2">
                                <input type="date" name="date_limits[{{ $loop->index }}][date]" value="{{ $date ?: '' }}"
                                       class="flex-1 h-10 px-2 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm"/>
                                <input type="number" name="date_limits[{{ $loop->index }}][max]" min="0" max="99" value="{{ $date ? $max : '' }}"
                                       placeholder="কতটি" class="w-24 h-10 px-2 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm"/>
                            </div>
                        @endforeach
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">খালি রাখলে সেই সারি মুছে যাবে।</span>
                    </div>
                </div>

                {{-- date windows --}}
                <div class="mt-space-md rounded-xl bg-surface-container-low p-space-sm">
                    <span class="font-label-md text-label-md text-on-surface">একাধিক দিনের সীমা</span>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mb-2">যেমন ১০–১৪ ডিসেম্বর মিলিয়ে ১টি — এই কয়েক দিনে যত ইচ্ছা নয়।</p>
                    <div class="flex flex-col gap-2">
                        @foreach($requestLimit['window_limits'] === [] ? [['from' => '', 'to' => '', 'max' => '']] : array_merge($requestLimit['window_limits'], [['from' => '', 'to' => '', 'max' => '']]) as $i => $window)
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="date" name="window_limits[{{ $i }}][from]" value="{{ $window['from'] ?? '' }}"
                                       class="flex-1 min-w-[130px] h-10 px-2 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm"/>
                                <span class="text-on-surface-variant text-sm">→</span>
                                <input type="date" name="window_limits[{{ $i }}][to]" value="{{ $window['to'] ?? '' }}"
                                       class="flex-1 min-w-[130px] h-10 px-2 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm"/>
                                <input type="number" name="window_limits[{{ $i }}][max]" min="0" max="99" value="{{ $window['max'] ?? '' }}" placeholder="কতটি"
                                       class="w-24 h-10 px-2 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm"/>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- weekdays --}}
                <div class="mt-space-md rounded-xl bg-surface-container-low p-space-sm">
                    <span class="font-label-md text-label-md text-on-surface">সাপ্তাহিক দিনের সীমা</span>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mb-2">প্রতি সপ্তাহে একই দিনে খাটবে — খালি রাখলে সেই দিন সাধারণ নিয়ম।</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 xl:grid-cols-7 gap-2">
                        @foreach(['রবি', 'সোম', 'মঙ্গল', 'বুধ', 'বৃহঃ', 'শুক্র', 'শনি'] as $dayIndex => $dayName)
                            <label class="block">
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $dayName }}</span>
                                <input type="number" name="weekday_limits[{{ $dayIndex }}]" min="0" max="99"
                                       value="{{ $requestLimit['weekday_limits'][$dayIndex] ?? '' }}" placeholder="—"
                                       class="mt-0.5 w-full h-10 px-2 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm"/>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- civic tiers --}}
                <div class="mt-space-md rounded-xl bg-surface-container-low p-space-sm">
                    <span class="font-label-md text-label-md text-on-surface">ক্যাটাগরি অনুযায়ী সীমা</span>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mb-2">
                        সদস্যের Civic Tier অনুযায়ী দৈনিক সীমা — খালি রাখলে সাধারণ সীমাই খাটবে। (Tier: Gold · Silver · Platinum)
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        @foreach(['Gold', 'Silver', 'Platinum'] as $tier)
                            <label class="block">
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $tier }}</span>
                                <input type="number" name="tier_limits[{{ $tier }}]" min="0" max="99"
                                       value="{{ $requestLimit['tier_limits'][$tier] ?? '' }}" placeholder="—"
                                       class="mt-0.5 w-full h-10 px-2 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm"/>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <button class="mt-space-lg inline-flex items-center gap-2 px-space-lg py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm transition-all">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                Save General Settings
            </button>
        </div>

        <div class="xl:col-span-5 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface mb-1">Active Wards</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Coverage area used by the public “Active Hub” indicator.</p>

            <div class="space-y-1">
                @foreach($wards as $ward)
                    <div class="flex items-center justify-between gap-space-sm py-2 border-b border-outline-variant/30 last:border-0">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">pin_drop</span>
                            <div class="min-w-0">
                                <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $ward->name_en }}</p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $ward->division }}</p>
                            </div>
                        </div>
                        @if($settings['hub_name'] === $ward->name_en)
                            <span class="shrink-0 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">Active</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </form>
</div>
@endsection
