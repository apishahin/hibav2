@extends('layouts.app')

@section('title', 'Schedule Handover · Hiba')

@section('content')
<div class="flex flex-col w-full pb-28">
<!-- Top Progress Bar Step Indicator -->
<div class="px-gutter-mobile pt-3 pb-2 flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-label-sm">2</span>
<span class="font-title-sm text-title-sm text-on-surface">Confirm Hub &amp; Time</span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">ধাপ ২ / ৩ • নিরাপদ হস্তান্তর</span>
</div>
<div class="px-gutter-mobile flex flex-col gap-space-md mt-1">
<!-- 1. Hub Location Header Card (Rabindra Sarobar Lake Pavilion) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden">
<!-- Decorative Emerald Corner Accent -->
<div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-primary-fixed/40 via-surface-container-lowest to-transparent pointer-events-none rounded-bl-full"></div>
<div class="flex items-start justify-between gap-space-sm relative">
<div class="flex items-start gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-primary-container/10 flex items-center justify-center shrink-0 text-primary">
<span class="material-symbols-outlined text-[26px]">water_ec</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5 flex-wrap">
<span class="font-title-md text-title-md text-on-surface font-semibold">Rabindra Sarobar Pavilion</span>
<span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                Verified Hub
              </span>
</div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">রবীন্দ্র সরোবর লেক প্যাভিলিয়ন • ধানমন্ডি লেক পার্ক, রোড ৮</p>
</div>
</div>
<button class="shrink-0 font-label-sm text-label-sm text-primary font-semibold hover:underline px-2 py-1 -mr-1 rounded-lg" type="button">
          Change Hub
        </button>
</div>
<!-- Verified Status Pill & Opening Hours -->
<div class="mt-space-sm pt-space-xs flex flex-wrap items-center gap-y-1.5 gap-x-space-md text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
<span class="font-medium text-primary">Open Daily</span>
<span class="text-outline">• 7:00 AM – 9:00 PM</span>
</div>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">videocam</span>
<span class="font-label-sm text-label-sm">CCTV Monitored Zone</span>
</div>
</div>
<!-- Civic Trust Landmark details -->
<div class="mt-space-sm p-space-sm rounded-lg bg-surface-container-low flex items-start gap-space-xs text-on-surface-variant">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">location_on</span>
<div class="flex flex-col text-on-surface">
<span class="font-label-sm text-label-sm font-semibold">Pavilion Canopy Micro-zone</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Beside Dhanmondi Lake Cha Stalls &amp; Lakeside Solar Pergola. Covered benches, wheelchair ramp accessible.</span>
</div>
</div>
</div>
<!-- 2. Selected Exchange Item & Counterparty Preview -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">Mutual Gift Item • দানকৃত উপহার</span>
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
          ৳0 Zero-Money Gift
        </span>
</div>
<div class="flex items-center gap-space-sm">
<img alt="Warmly lit handcrafted wooden baby convertible crib with smooth polished beige pine slats, clean minimalist Scandinavian design in a peaceful Dhaka residential nursery, soft natura" class="w-16 h-16 rounded-xl object-cover shrink-0 bg-surface-container-high" data-alt="Warmly lit handcrafted wooden baby convertible crib with smooth polished beige pine slats, clean minimalist Scandinavian design in a peaceful Dhaka residential nursery, soft natural daylight" src="/images/b62285b41717.jpg"/>
<div class="flex flex-col min-w-0 flex-1">
<h2 class="font-title-sm text-title-sm text-on-surface font-semibold truncate">Baby Wooden Convertible Crib</h2>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">কাঠের তৈরি শিশুর দোলনা ও খাট • খুব ভালো অবস্থা</span>
<div class="mt-1 flex items-center gap-1.5 flex-wrap">
<span class="font-label-sm text-label-sm text-on-surface font-medium">To: Tasnim Sultana</span>
<span class="w-1 h-1 rounded-full bg-outline-variant"></span>
<span class="font-bilingual-hint text-bilingual-hint text-primary font-medium">Ward 15 Neighbor (৫টি দান গ্রহণ)</span>
</div>
</div>
</div>
<!-- Reciprocity Promise Banner -->
<div class="mt-space-sm py-1.5 px-space-sm bg-surface-container-low rounded-lg flex items-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[18px] text-primary" style="font-variation-settings: 'FILL' 1;">shield_with_heart</span>
<p class="font-bilingual-hint text-bilingual-hint">Hiba Dignity Standard: Pure peer gift. No tips, charges, or barter requested at the hub.</p>
</div>
</div>
<!-- 3. Date & Daylight Slot Picker -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex flex-col">
<span class="font-title-sm text-title-sm text-on-surface font-semibold">Select Day &amp; Slot</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">হস্তান্তরের তারিখ ও সময় নির্ধারণ</span>
</div>
<div class="flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-medium">
<span class="material-symbols-outlined text-[14px]">sunny</span>
<span>Daylight Preferred</span>
</div>
</div>
<!-- Horizontal Date Strip -->
<div class="grid grid-cols-4 gap-2 pt-1">
<!-- Day 1 (Today) -->
<button class="date-chip flex flex-col items-center py-2 px-1 rounded-xl bg-surface-container-low text-on-surface transition-all text-center" type="button">
<span class="font-label-sm text-label-sm text-on-surface-variant">Today</span>
<span class="font-title-sm text-title-sm font-semibold my-0.5">24</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">আজ</span>
</button>
<!-- Day 2 (Tomorrow - Default Selected) -->
<button class="date-chip flex flex-col items-center py-2 px-1 rounded-xl bg-primary text-on-primary shadow-sm ring-0 transition-all text-center" type="button">
<span class="font-label-sm text-label-sm opacity-90">Tomorrow</span>
<span class="font-title-sm text-title-sm font-bold my-0.5">25</span>
<span class="font-bilingual-hint text-bilingual-hint opacity-90 font-medium">শনিবার</span>
</button>
<!-- Day 3 -->
<button class="date-chip flex flex-col items-center py-2 px-1 rounded-xl bg-surface-container-low text-on-surface transition-all text-center" type="button">
<span class="font-label-sm text-label-sm text-on-surface-variant">Sun</span>
<span class="font-title-sm text-title-sm font-semibold my-0.5">26</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">রবিবার</span>
</button>
<!-- Day 4 -->
<button class="date-chip flex flex-col items-center py-2 px-1 rounded-xl bg-surface-container-low text-on-surface transition-all text-center" type="button">
<span class="font-label-sm text-label-sm text-on-surface-variant">Mon</span>
<span class="font-title-sm text-title-sm font-semibold my-0.5">27</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">সোমবার</span>
</button>
</div>
<!-- Time Windows Breakdown -->
<div class="mt-2 flex flex-col gap-2.5">
<div class="flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm pt-1">
<span class="font-medium text-on-surface">Available Handover Windows</span>
<span>Rabindra Sarobar Guarded Zone</span>
</div>
<!-- Morning Slot 1 -->
<label class="slot-option relative flex items-center justify-between p-3 rounded-xl bg-surface-container-low cursor-pointer transition-colors">
<div class="flex items-center gap-space-sm">
<input class="accent-primary w-4 h-4 cursor-pointer" name="handover_slot" type="radio" value="morning_1"/>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-lg text-label-lg font-semibold text-on-surface">9:30 AM – 10:30 AM</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Brisk &amp; Quiet</span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">সকাল • লেকে মর্নিং ওয়াকারদের ভিড় কম</span>
</div>
</div>
<span class="material-symbols-outlined text-outline text-[20px]">wb_twilight</span>
</label>
<!-- Afternoon Slot 2 (Recommended & Selected) -->
<label class="slot-option relative flex items-center justify-between p-3 rounded-xl bg-primary-fixed/25 cursor-pointer shadow-sm">
<div class="flex items-center gap-space-sm">
<input checked="" class="accent-primary w-4 h-4 cursor-pointer" name="handover_slot" type="radio" value="afternoon_1"/>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-lg text-label-lg font-bold text-primary">4:00 PM – 4:30 PM</span>
<span class="px-2 py-0.5 rounded-full bg-primary text-on-primary font-label-sm text-label-sm flex items-center gap-0.5">
<span class="material-symbols-outlined text-[12px]">recommend</span>
                  Mediators On-Site
                </span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">বিকেল ৪:০০ – ৪:৩০ • ছাউনির নিচে সুশীতল বাতাস ও পর্যাপ্ত আলো</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">wb_sunny</span>
</label>
<!-- Late Afternoon Slot 3 -->
<label class="slot-option relative flex items-center justify-between p-3 rounded-xl bg-surface-container-low cursor-pointer transition-colors">
<div class="flex items-center gap-space-sm">
<input class="accent-primary w-4 h-4 cursor-pointer" name="handover_slot" type="radio" value="dusk_1"/>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-lg text-label-lg font-semibold text-on-surface">5:30 PM – 6:15 PM</span>
<span class="px-1.5 py-0.5 rounded bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">Before Dusk</span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">সন্ধ্যা নামার পূর্বে • শেষ দিনের আলো</span>
</div>
</div>
<span class="material-symbols-outlined text-outline text-[20px]">wb_twilight</span>
</label>
</div>
</div>
<!-- 4. Meeting Spot Micro-Pin within Rabindra Sarobar -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
<div class="flex flex-col">
<span class="font-title-sm text-title-sm text-on-surface font-semibold">Pavilion Micro-Spot</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">প্যাভিলিয়নের ভেতরে নির্দিষ্ট সাক্ষাৎ বিন্দু</span>
</div>
<div class="grid grid-cols-1 gap-2 pt-1">
<!-- Spot Option A (Selected) -->
<label class="flex items-start gap-space-sm p-3 rounded-xl bg-surface-container-low cursor-pointer">
<input checked="" class="accent-primary w-4 h-4 mt-1" name="micro_spot" type="radio" value="spot_table_4"/>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-semibold text-on-surface">Table #4 under Rain Canopy</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">ছাউনির নিচে ৪ নম্বর সিমেন্ট টেবিল • সিসিটিভির পরিষ্কার আওতায়</span>
<span class="mt-1 font-label-sm text-label-sm text-primary font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">pin_drop</span>
              Directly across the green park guard booth
            </span>
</div>
</label>
<!-- Spot Option B -->
<label class="flex items-start gap-space-sm p-3 rounded-xl bg-surface-container-low cursor-pointer">
<input class="accent-primary w-4 h-4 mt-1" name="micro_spot" type="radio" value="spot_bench"/>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-semibold text-on-surface">Lakeside Bench near QR Decal #04</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">লেকভিউ বেঞ্চ সারি • খোলামেলা ও শান্ত পরিবেশ</span>
</div>
</label>
<!-- Spot Option C -->
<label class="flex items-start gap-space-sm p-3 rounded-xl bg-surface-container-low cursor-pointer">
<input class="accent-primary w-4 h-4 mt-1" name="micro_spot" type="radio" value="spot_locker"/>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-semibold text-on-surface">Contactless Hub Locker Kiosk</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">লকার ড্রপ-অফ (যদি মুখোমুখি না দেখা করতে চান)</span>
</div>
</label>
</div>
</div>
<!-- 5. Optional Volunteer Mediator Accompaniment -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div class="flex items-start gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-secondary-fixed/50 text-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">diversity_3</span>
</div>
<div class="flex flex-col">
<span class="font-title-sm text-title-sm text-on-surface font-semibold">Civic Mediator Support</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">স্বেচ্ছাসেবী মধ্যস্থতাকারীর বন্ধুত্বপূর্ণ সঙ্গ (বিনামূল্যে)</span>
</div>
</div>
<!-- Toggle Switch -->
<label class="relative inline-flex items-center cursor-pointer shrink-0 mt-1">
<input checked="" class="sr-only peer" id="mediator-toggle" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
        A certified neighborhood elder will be present at Pavilion Canopy Table #4 to warmly welcome both neighbors, help unbox or inspect the crib, and confirm the 6-digit exchange PIN without any pressure.
      </p>
<!-- Active Mediators On-Duty Profile Cards -->
<div class="mt-1 pt-space-xs flex flex-col gap-2" id="mediator-details">
<span class="font-label-sm text-label-sm font-semibold text-on-surface">Scheduled On-Duty Stewards for Saturday:</span>
<div class="flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5">
<img alt="Portrait of Nusrat Jahan, a respected middle-aged Bengali woman community trustee in a graceful light emerald cotton saree smiling warmly and authentically against an outdoor green" class="w-9 h-9 rounded-full object-cover" data-alt="Portrait of Nusrat Jahan, a respected middle-aged Bengali woman community trustee in a graceful light emerald cotton saree smiling warmly and authentically against an outdoor green garden background" src="/images/123130384ce7.jpg"/>
<div class="flex flex-col">
<div class="flex items-center gap-1">
<span class="font-label-md text-label-md font-semibold text-on-surface">Nusrat Jahan</span>
<span class="inline-flex items-center text-secondary font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">star</span>
                  Gold Pillar
                </span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Ward 15 Neighbor Trustee • ৭৪টি সফল সহায়তা</span>
</div>
</div>
<span class="px-2 py-0.5 rounded bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-medium">Confirmed</span>
</div>
<div class="flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5">
<img alt="Warm natural portrait of Tanvir Hasan, a young civic volunteer and university student in a smart navy kurta in Dhaka, outdoors in peaceful ambient park sunlight, calm and trustwort" class="w-9 h-9 rounded-full object-cover" data-alt="Warm natural portrait of Tanvir Hasan, a young civic volunteer and university student in a smart navy kurta in Dhaka, outdoors in peaceful ambient park sunlight, calm and trustworthy" src="/images/7227524bb4a7.jpg"/>
<div class="flex flex-col">
<div class="flex items-center gap-1">
<span class="font-label-md text-label-md font-semibold text-on-surface">Tanvir Hasan</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Civic Volunteer</span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Lakeside Station Steward</span>
</div>
</div>
<span class="text-on-surface-variant font-label-sm text-label-sm">Co-Steward</span>
</div>
</div>
</div>
<!-- 6. Handover Verification Preview & Privacy Safety Notice -->
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px] shrink-0 mt-0.5">lock</span>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-semibold text-on-surface">Privacy-Preserved Handover PIN</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
            Neither party's private phone number or home address will be revealed. A 6-digit handover PIN will be issued inside your app once confirmed.
          </span>
</div>
</div>
<!-- Mock OTP Placeholder Block (Sample Preview) -->
<div class="mt-1 p-space-sm bg-surface-container-lowest rounded-lg flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Example Exchange Pass</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">নিরাপদ কোড হস্তান্তরের সময় প্রদর্শিত হবে</span>
</div>
<div class="flex items-center gap-1 font-title-sm text-title-sm tracking-widest text-primary font-bold bg-surface-container-low px-3 py-1 rounded">
<span>7</span><span>2</span><span>4</span><span>•</span><span>•</span><span>•</span>
</div>
</div>
</div>
<!-- Quick Location Map Peek -->
<div class="rounded-xl overflow-hidden shadow-sm relative h-36 bg-surface-container-high" data-location="Rabindra Sarobar, Dhanmondi 8, Dhaka" style="">
<div class="absolute inset-0 bg-gradient-to-t from-on-background/80 via-transparent to-transparent flex flex-col justify-end p-space-sm">
<div class="flex items-center justify-between text-on-primary">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px]">near_me</span>
<span class="font-label-sm text-label-sm font-medium">Rabindra Sarobar Lake, Dhanmondi 8</span>
</div>
<span class="font-label-sm text-label-sm underline">Open Full Map</span>
</div>
</div>
</div>
</div>
<!-- 7. Sticky Primary Action Bar -->
<div class="fixed bottom-0 left-0 right-0 z-40 bg-surface/95 backdrop-blur-md px-gutter-mobile py-space-sm shadow-[0_-4px_16px_rgba(0,0,0,0.06)]">
<div class="max-w-md mx-auto flex flex-col gap-2">
<!-- Selected Slot Summary Quick Pill -->
<div class="flex items-center justify-between px-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1 text-on-surface font-medium">
<span class="material-symbols-outlined text-primary text-[15px]" style="font-variation-settings: 'FILL' 1;">calendar_month</span>
          Sat, 25 Nov • 4:00 PM – 4:30 PM
        </span>
<span class="text-primary font-medium">Table #4 under Canopy</span>
</div>
<div class="flex items-center gap-space-sm">
<button aria-label="Coordinate via Chat" class="w-12 h-11 rounded-lg bg-surface-container-low text-on-surface flex items-center justify-center shrink-0 hover:bg-surface-container transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">forum</span>
</button>
<button class="flex-1 h-11 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-1.5 shadow-sm active:scale-[0.99] transition-all" id="confirm-btn" type="button">
<span>Confirm Handover Schedule</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
<p class="text-center font-bilingual-hint text-bilingual-hint text-on-surface-variant">সময়সূচী নিশ্চিত করলে তাসনিম সুলতানাকে বার্তা পাঠানো হবে</p>
</div>
</div>
</div>
@endsection
