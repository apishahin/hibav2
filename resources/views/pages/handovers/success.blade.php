@extends('layouts.app')

@section('title', 'Handover Complete · Hiba')

@section('content')
<div class="flex flex-col w-full px-space-md pb-space-2xl gap-space-lg">
<!-- Celebration Hero Banner -->
<div class="relative overflow-hidden bg-primary-container text-on-primary rounded-xl p-space-lg shadow-md flex flex-col items-center text-center">
<!-- Ambient Festive Pattern Overlay -->
<div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-on-primary-container/15 blur-2xl pointer-events-none"></div>
<div class="absolute -left-6 -bottom-6 w-28 h-28 rounded-full bg-primary/20 blur-xl pointer-events-none"></div>
<!-- Celebratory Icon Badge -->
<div class="relative mb-space-sm">
<div class="w-16 h-16 rounded-full bg-on-primary-container/20 flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-[36px] text-on-primary-container" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<div class="absolute -top-1 -right-1 bg-secondary text-on-secondary rounded-full w-6 h-6 flex items-center justify-center text-[12px] shadow-sm">
<span class="material-symbols-outlined text-[14px]">celebration</span>
</div>
</div>
<!-- Title & Dual Script -->
<h2 class="font-headline-lg-mobile text-headline-lg-mobile text-on-primary tracking-tight">
      Handover Completed!
    </h2>
<span class="font-title-sm text-title-sm text-on-primary-container mt-space-xs font-medium">
      সফল হস্তান্তর সম্পন্ন • Ward 15
    </span>
<div class="mt-space-sm inline-flex items-center gap-space-xs bg-on-primary/10 px-space-md py-space-xs rounded-full">
<span class="material-symbols-outlined text-[16px] text-on-primary-container">pin_drop</span>
<span class="font-label-md text-label-md text-on-primary tracking-normal">
        Rabindra Sarobar Pavilion • Table #4
      </span>
</div>
<div class="flex items-center gap-space-xs mt-space-xs text-on-primary-container/90">
<span class="material-symbols-outlined text-[14px]">schedule</span>
<p class="font-body-sm text-body-sm">
        Saturday, 25 Nov • 4:18 PM • No Financial Exchange
      </p>
</div>
</div>
<!-- Verified Exchange & Mediator Credentials Card -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-md">
<!-- Item Mini Summary -->
<div class="flex items-center gap-space-md bg-surface-container-low p-space-sm rounded-lg">
<div class="w-14 h-14 rounded-lg bg-surface-container flex-shrink-0 overflow-hidden shadow-inner">
<img alt="A crafted clean wooden infant convertible crib cot gently wrapped with protective cloth in warm afternoon natural daylight at an outdoor Dhaka community pavilion table" class="w-full h-full object-cover" data-alt="A crafted clean wooden infant convertible crib cot gently wrapped with protective cloth in warm afternoon natural daylight at an outdoor Dhaka community pavilion table" src="/images/b1f1c16f004c.jpg"/>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider">Gifted Item</span>
<h3 class="font-title-sm text-title-sm text-on-surface truncate">Baby Wooden Convertible Crib</h3>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">শিশুর কাঠের সুন্দর দোলনা ও খাট</p>
</div>
</div>
<!-- Peer Participants Flow -->
<div class="grid grid-cols-2 gap-space-sm pt-space-xs">
<div class="flex flex-col p-space-sm rounded-lg bg-surface-container-low">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-primary">volunteer_activism</span> Giver
        </span>
<p class="font-title-sm text-title-sm text-on-surface truncate mt-1">Nusrat Jahan</p>
<span class="font-bilingual-hint text-bilingual-hint text-secondary font-medium mt-0.5 inline-flex items-center gap-0.5">
<span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">verified</span> Ward 15 Trustee
        </span>
</div>
<div class="flex flex-col p-space-sm rounded-lg bg-surface-container-low">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-primary">favorite</span> Recipient
        </span>
<p class="font-title-sm text-title-sm text-on-surface truncate mt-1">Tasnim Sultana</p>
<span class="font-bilingual-hint text-bilingual-hint text-primary font-medium mt-0.5 inline-flex items-center gap-0.5">
<span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">check</span> Verified Neighbor
        </span>
</div>
</div>
<!-- Official Field Mediator Badge -->
<div class="bg-surface-container-high/60 rounded-lg p-space-sm flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center flex-shrink-0">
<span class="material-symbols-outlined text-on-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
</div>
<div class="flex flex-col min-w-0">
<p class="font-label-md text-label-md text-on-surface font-semibold truncate">
            Verified by Tanvir Hasan
          </p>
<p class="font-label-sm text-label-sm text-on-surface-variant truncate">
            On-Site Mediator • HIB-MED-2024-DH15
          </p>
</div>
</div>
<div class="bg-primary/10 text-primary px-space-xs py-0.5 rounded text-center shrink-0">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wide">PIN 724916</span>
</div>
</div>
</div>
<!-- Impact & Mutual Solidarity Summary Card -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-title-sm text-title-sm text-on-surface">Community Impact</span>
<span class="font-bilingual-hint text-bilingual-hint text-primary font-medium">সামাজিক প্রভাব</span>
</div>
<div class="grid grid-cols-3 gap-space-xs text-center">
<div class="bg-surface-container-low rounded-lg p-space-sm flex flex-col items-center">
<span class="material-symbols-outlined text-[20px] text-secondary">handshake</span>
<span class="font-title-sm text-title-sm text-on-surface mt-1">৳0 Spent</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">100% Peer Gift</span>
</div>
<div class="bg-surface-container-low rounded-lg p-space-sm flex flex-col items-center">
<span class="material-symbols-outlined text-[20px] text-primary">eco</span>
<span class="font-title-sm text-title-sm text-on-surface mt-1">14 kg</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Waste Diverted</span>
</div>
<div class="bg-surface-container-low rounded-lg p-space-sm flex flex-col items-center">
<span class="material-symbols-outlined text-[20px] text-secondary-container">stars</span>
<span class="font-title-sm text-title-sm text-on-surface mt-1">+25 Karma</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">To Nusrat</span>
</div>
</div>
<!-- Privacy Guard Reassurance Pill -->
<div class="flex items-center gap-space-xs bg-surface-container-low text-on-surface-variant px-space-sm py-space-xs rounded-lg mt-space-xs">
<span class="material-symbols-outlined text-[16px] text-primary">shield</span>
<span class="font-label-sm text-label-sm">
        Protected: Personal phone numbers and home addresses were never exposed.
      </span>
</div>
</div>
<!-- Interactive Gratitude Wall Composer -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-md">
<!-- Header of Composer -->
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[22px]">format_quote</span>
<h3 class="font-title-md text-title-md text-on-surface">Leave a Gratitude Note</h3>
</div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
        নুসরাতকে ধন্যবাদ বার্তা জানান • Post publicly to Dhanmondi Ward 15 Wall
      </p>
</div>
<!-- Suggested Quick Reflection Tags -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Quick Reflections (ট্যাপ করে যুক্ত করুন):</span>
<div class="flex flex-wrap gap-1.5" id="tag-container">
<button class="tag-chip inline-flex items-center gap-1 bg-surface-container text-on-surface px-space-sm py-1 rounded-full text-label-sm font-label-sm active:scale-95 transition-transform" type="button">
<span>❤️ পরম যত্নে রাখা খাট</span>
</button>
<button class="tag-chip inline-flex items-center gap-1 bg-surface-container text-on-surface px-space-sm py-1 rounded-full text-label-sm font-label-sm active:scale-95 transition-transform" type="button">
<span>🌟 সময়নিষ্ঠ ও অমায়িক</span>
</button>
<button class="tag-chip inline-flex items-center gap-1 bg-surface-container text-on-surface px-space-sm py-1 rounded-full text-label-sm font-label-sm active:scale-95 transition-transform" type="button">
<span>🍼 সন্তানের শ্রেষ্ঠ উপহার</span>
</button>
<button class="tag-chip inline-flex items-center gap-1 bg-surface-container text-on-surface px-space-sm py-1 rounded-full text-label-sm font-label-sm active:scale-95 transition-transform" type="button">
<span>🤝 মর্যাদাপূর্ণ সহায়তা</span>
</button>
</div>
</div>
<!-- Gratitude Textarea -->
<div class="flex flex-col gap-1">
<div class="bg-surface-container-low rounded-lg p-space-sm focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all">
<textarea class="w-full bg-transparent resize-none outline-none font-body-md text-body-md text-on-surface placeholder:text-outline" id="gratitude-input" placeholder="Write your heartfelt note..." rows="4">নুসরাত আপু, খাটটি অসম্ভব সুন্দর এবং নিখুঁত অবস্থায় পেয়েছি। আমাদের ছোট্ট সন্তানের জন্য এটি এক দারুণ আশীর্বাদ। রবীন্দ্র সরোবরের উন্মুক্ত পরিবেশে তানভীর ভাইয়ের সহায়তায় খুব সহজ ও মর্যাদাপূর্ণ হস্তান্তর হলো। অনেক অনেক কৃতজ্ঞতা! 🌸</textarea>
</div>
<div class="flex justify-between items-center px-1">
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Dual-script friendly (Bangla / English)</span>
<span class="font-label-sm text-label-sm text-on-surface-variant" id="char-counter">182 / 300</span>
</div>
</div>
<!-- Kindness Token / Cultural Sticker Selector -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Attach a Kindness Token (কৃতজ্ঞতার উপহার প্রতীক):</span>
<div class="grid grid-cols-3 gap-space-xs">
<label class="cursor-pointer">
<input checked="" class="peer sr-only" name="token" type="radio" value="garland"/>
<div class="peer-checked:bg-primary-container peer-checked:text-on-primary bg-surface-container-low text-on-surface p-space-xs rounded-lg flex flex-col items-center justify-center text-center transition-colors">
<span class="text-[20px] mb-0.5">🌸</span>
<span class="font-label-sm text-label-sm font-medium">Beli Garland</span>
<span class="font-bilingual-hint text-[10px] opacity-80">বেলি ফুলের মালা</span>
</div>
</label>
<label class="cursor-pointer">
<input class="peer sr-only" name="token" type="radio" value="tea"/>
<div class="peer-checked:bg-primary-container peer-checked:text-on-primary bg-surface-container-low text-on-surface p-space-xs rounded-lg flex flex-col items-center justify-center text-center transition-colors">
<span class="text-[20px] mb-0.5">☕</span>
<span class="font-label-sm text-label-sm font-medium">Clay Chai Cup</span>
<span class="font-bilingual-hint text-[10px] opacity-80">মাটির চায়ের কাপ</span>
</div>
</label>
<label class="cursor-pointer">
<input class="peer sr-only" name="token" type="radio" value="sprout"/>
<div class="peer-checked:bg-primary-container peer-checked:text-on-primary bg-surface-container-low text-on-surface p-space-xs rounded-lg flex flex-col items-center justify-center text-center transition-colors">
<span class="text-[20px] mb-0.5">🌱</span>
<span class="font-label-sm text-label-sm font-medium">Green Sprout</span>
<span class="font-bilingual-hint text-[10px] opacity-80">সবুজ চারাগাছ</span>
</div>
</label>
</div>
</div>
<!-- Optional Photo of Assembly / Receipt -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Nursery Picture (Optional):</span>
<div class="p-space-sm bg-surface-container-low rounded-lg flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-11 h-11 rounded-lg bg-surface-container flex items-center justify-center text-primary flex-shrink-0">
<span class="material-symbols-outlined text-[24px]">add_a_photo</span>
</div>
<div class="flex flex-col min-w-0">
<p class="font-label-md text-label-md text-on-surface font-semibold truncate">
              Show Crib in Nursery Room
            </p>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">
              শিশুর ঘরে সাজানোর ছবি দিন (ঐচ্ছিক)
            </p>
</div>
</div>
<button class="bg-surface-container-highest text-on-surface px-space-sm py-1.5 rounded-lg text-label-sm font-label-sm hover:bg-surface-container transition-colors shrink-0" type="button">
          Upload
        </button>
</div>
</div>
<!-- Visibility Radios -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Visibility (প্রকাশ্যতা):</span>
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low cursor-pointer">
<input checked="" class="mt-1 accent-primary" name="wall_visibility" type="radio" value="public"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Public on Dhanmondi Wall (উন্মুক্ত প্রকাশনা)</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Inspires neighbors across Ward 15 with civic generosity</span>
</div>
</label>
<label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low cursor-pointer">
<input class="mt-1 accent-primary" name="wall_visibility" type="radio" value="private"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Private Note to Nusrat Only (ব্যক্তিগত বার্তা)</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Visible solely in Nusrat's mutual aid inbox</span>
</div>
</label>
</div>
</div>
<!-- Bottom CTA Actions -->
<div class="flex flex-col gap-space-sm mt-space-xs">
<!-- Primary CTA: Publish Gratitude Note -->
<button class="w-full bg-primary text-on-primary py-3.5 px-space-md rounded-xl font-label-lg text-label-lg shadow-md active:scale-[0.99] transition-transform flex items-center justify-center gap-space-xs" id="publish-btn" type="button">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">favorite</span>
<span>Publish to Gratitude Wall • কৃতজ্ঞতা প্রকাশ করুন</span>
</button>
<!-- Secondary CTA: View Feed -->
<button class="w-full bg-secondary-fixed text-on-secondary-fixed py-3 px-space-md rounded-xl font-label-lg text-label-lg active:scale-[0.99] transition-transform flex items-center justify-center gap-space-xs" type="button">
<span class="material-symbols-outlined text-[20px]">explore</span>
<span>View Ward 15 Stories (গল্পের ফিড দেখুন)</span>
</button>
<!-- Tertiary Dismiss Link -->
<button class="w-full py-2 text-center text-on-surface-variant font-label-md text-label-md hover:text-on-surface transition-colors" onclick="history.back()" type="button">
      Skip for Now • পরবর্তীতে লিখব
    </button>
</div>
</div>
@endsection
