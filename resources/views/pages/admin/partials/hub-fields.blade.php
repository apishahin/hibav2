@php
    $field = 'mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20';
    $hint = 'font-bilingual-hint text-bilingual-hint text-on-surface-variant';
    $spots = collect($hub?->micro_spots ?? [])->pluck('name')->implode(', ');
@endphp

<label class="block sm:col-span-2">
    <span class="font-label-sm text-label-sm text-on-surface-variant">এলাকা (the area this hub serves) *</span>
    {{-- The same cascade as the publish form: a hub is attached to a real node, never to text. --}}
    <div class="mt-1">
        <x-location-picker :chain="$chain" :detect="false" lat-name="area_lat" lng-name="area_lng" />
    </div>
    <span class="{{ $hint }}">উপজেলা বা ইউনিয়ন বেছে নিন — ওই এলাকার দাতাকে এই হাবটাই আগে দেখানো হবে।</span>
</label>

<label class="block">
    <span class="font-label-sm text-label-sm text-on-surface-variant">নাম (বাংলা) *</span>
    <input name="name_bn" value="{{ old('name_bn', $hub?->name_bn) }}" required class="{{ $field }}"/>
</label>

<label class="block">
    <span class="font-label-sm text-label-sm text-on-surface-variant">Name (English) *</span>
    <input name="name_en" value="{{ old('name_en', $hub?->name_en) }}" required class="{{ $field }}"/>
</label>

<label class="block sm:col-span-2">
    <span class="font-label-sm text-label-sm text-on-surface-variant">ঠিকানা / চেনার উপায় *</span>
    <input name="address" value="{{ old('address', $hub?->address) }}" required
           placeholder="যেমন: লেক রোড ২৭, ধানমন্ডি — লেকের পাশে প্যাভিলিয়ন" class="{{ $field }}"/>
    <span class="{{ $hint }}">মিডিয়েটর এই লাইনটাই পড়ে শোনাবেন, তাই বাসা নম্বর নয় — পাবলিক চিহ্ন লিখুন।</span>
</label>

<div class="grid grid-cols-2 gap-space-md sm:col-span-2">
    <label class="block">
        <span class="font-label-sm text-label-sm text-on-surface-variant">গেট / চিহ্ন</span>
        <input name="gate_identifier" value="{{ old('gate_identifier', $hub?->gate_identifier) }}" placeholder="Gate 3" class="{{ $field }}"/>
    </label>
    <label class="block">
        <span class="font-label-sm text-label-sm text-on-surface-variant">দিনের আলো (%)</span>
        <input name="daylight_score" type="number" min="0" max="100" value="{{ old('daylight_score', $hub?->daylight_score ?? 95) }}" class="{{ $field }}"/>
    </label>
</div>

<div class="grid grid-cols-2 gap-space-md sm:col-span-2">
    <label class="block">
        <span class="font-label-sm text-label-sm text-on-surface-variant">অক্ষাংশ (latitude)</span>
        <input name="latitude" value="{{ old('latitude', $hub?->latitude) }}" placeholder="খালি রাখলে এলাকার কেন্দ্র" class="{{ $field }}"/>
    </label>
    <label class="block">
        <span class="font-label-sm text-label-sm text-on-surface-variant">দ্রাঘিমাংশ (longitude)</span>
        <input name="longitude" value="{{ old('longitude', $hub?->longitude) }}" placeholder="খালি রাখলে এলাকার কেন্দ্র" class="{{ $field }}"/>
    </label>
</div>

<label class="block sm:col-span-2">
    <span class="font-label-sm text-label-sm text-on-surface-variant">মাইক্রো-স্পট (কমা দিয়ে আলাদা)</span>
    <input name="spots" value="{{ old('spots', $spots) }}" placeholder="Table #1 Lake Walk, Table #4 Rain Canopy" class="{{ $field }}"/>
    <span class="{{ $hint }}">হস্তান্তরের সময় কোন টেবিল/বেঞ্চে দাঁড়াবেন — ফাঁকা রাখলে হাবের নামই যথেষ্ট।</span>
</label>

<div class="flex flex-wrap items-center gap-space-lg sm:col-span-2">
    <label class="inline-flex items-center gap-2 font-bilingual-hint text-bilingual-hint text-on-surface">
        <input type="checkbox" name="has_cctv" value="1" @checked(old('has_cctv', $hub?->has_cctv)) class="w-4 h-4 rounded border-outline text-primary focus:ring-primary/20"/> CCTV আছে
    </label>
    <label class="inline-flex items-center gap-2 font-bilingual-hint text-bilingual-hint text-on-surface">
        <input type="checkbox" name="has_rain_canopy" value="1" @checked(old('has_rain_canopy', $hub?->has_rain_canopy)) class="w-4 h-4 rounded border-outline text-primary focus:ring-primary/20"/> বৃষ্টির ছাউনি আছে
    </label>
    <label class="inline-flex items-center gap-2 font-bilingual-hint text-bilingual-hint text-on-surface">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $hub?->is_active ?? true)) class="w-4 h-4 rounded border-outline text-primary focus:ring-primary/20"/> সদস্যদের দেখানো হবে
    </label>
</div>
