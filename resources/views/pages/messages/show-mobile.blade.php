@extends('layouts.app')

@section('title', 'Messages · Hiba')

@section('content')
<div class="flex flex-col w-full relative">
<!-- Interactive Handover Code Modal (Triggered by Header Button) -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-space-md bg-inverse-surface/60 backdrop-blur-sm transition-opacity duration-200" id="otpModal">
<div class="w-full max-w-sm bg-surface-container-lowest rounded-xl shadow-2xl p-space-lg flex flex-col gap-space-md text-center">
<div class="flex justify-between items-center">
<div class="flex items-center gap-space-xs text-primary">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
<span class="font-label-lg text-label-lg font-semibold text-primary">Handoff Verification</span>
</div>
<button class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors" onclick="toggleOtpModal(false)">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<div>
<p class="font-headline-sm text-headline-sm text-on-surface">6-Digit Handover Code</p>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-1">Show this OTP to Fahim upon exchanging books in person</p>
</div>
<!-- OTP Monospace Array -->
<div class="flex justify-center items-center gap-1.5 py-space-xs">
<div class="w-11 h-14 rounded-lg bg-surface-container flex items-center justify-center font-headline-md text-headline-md text-primary font-bold shadow-sm">7</div>
<div class="w-11 h-14 rounded-lg bg-surface-container flex items-center justify-center font-headline-md text-headline-md text-primary font-bold shadow-sm">4</div>
<div class="w-11 h-14 rounded-lg bg-surface-container flex items-center justify-center font-headline-md text-headline-md text-primary font-bold shadow-sm">2</div>
<div class="w-11 h-14 rounded-lg bg-surface-container flex items-center justify-center font-headline-md text-headline-md text-primary font-bold shadow-sm">9</div>
<div class="w-11 h-14 rounded-lg bg-surface-container flex items-center justify-center font-headline-md text-headline-md text-primary font-bold shadow-sm">1</div>
<div class="w-11 h-14 rounded-lg bg-surface-container flex items-center justify-center font-headline-md text-headline-md text-primary font-bold shadow-sm">0</div>
</div>
<div class="bg-surface-container-low rounded-lg p-space-sm flex items-start gap-space-xs text-left">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">security_update_good</span>
<p class="font-label-sm text-label-sm text-on-surface-variant">Only verify when you hold the item. This confirms successful delivery and releases community trust points.</p>
</div>
<button class="w-full h-11 bg-primary text-on-primary font-label-lg text-label-lg rounded-lg shadow-sm hover:opacity-90 active:scale-[0.98] transition-all" onclick="toggleOtpModal(false)">
        Done / সম্পন্ন
      </button>
</div>
</div>
<!-- Chat Top Meta Bar (Integrated with Shell flow) -->
<section class="w-full bg-surface-container-lowest px-gutter-mobile py-space-sm shadow-sm flex items-center justify-between gap-space-sm sticky top-0 z-20">
<div class="flex items-center gap-space-sm min-w-0">
<div class="relative shrink-0">
<div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center font-title-sm text-title-sm font-bold text-on-secondary-fixed shadow-sm">
          FA
        </div>
<span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-primary-container ring-2 ring-surface-container-lowest"></span>
</div>
<div class="flex flex-col min-w-0">
<h2 class="font-title-sm text-title-sm text-on-surface font-semibold truncate leading-tight">
          Fahim Ahmed <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-normal">(ফাহিম আহমেদ)</span>
</h2>
<div class="flex items-center gap-1.5 mt-0.5 truncate">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container shrink-0"></span>
<span class="font-label-sm text-label-sm text-primary font-medium truncate">Active Handover Today 5:30 PM</span>
</div>
</div>
</div>
<!-- OTP Quick Access Button -->
<button class="shrink-0 h-9 px-space-sm bg-secondary-container text-on-secondary-container rounded-lg font-label-md text-label-md flex items-center gap-1 shadow-sm active:scale-95 transition-transform hover:opacity-95" onclick="toggleOtpModal(true)">
<span class="material-symbols-outlined text-[16px]">key</span>
<span>OTP (742910)</span>
</button>
</section>
<!-- Pinned Context Item Mini-Card -->
<div class="w-full px-gutter-mobile pt-space-sm pb-space-xs bg-surface">
<div class="w-full bg-surface-container-lowest rounded-xl p-space-sm shadow-sm flex items-center justify-between gap-space-sm hover:shadow-md transition-shadow">
<div class="flex items-center gap-space-sm min-w-0">
<img alt="Neat stack of Grade 9 and 10 NCTB secondary school textbooks tied with a cotton ribbon, clean educational setup, studio warm lighting, Bengali school books with colorful covers on " class="w-12 h-12 rounded-lg object-cover shrink-0 bg-surface-container-high" data-alt="Neat stack of Grade 9 and 10 NCTB secondary school textbooks tied with a cotton ribbon, clean educational setup, studio warm lighting, Bengali school books with colorful covers on clean desk" src="/images/4333be8be281.jpg"/>
<div class="flex flex-col min-w-0">
<span class="font-title-sm text-title-sm text-on-surface font-semibold truncate">Full Set Grade 9-10 NCTB Textbooks</span>
<div class="flex items-center gap-1 text-on-surface-variant font-bilingual-hint text-bilingual-hint mt-0.5 truncate">
<span class="material-symbols-outlined text-[14px] text-primary shrink-0">location_on</span>
<span class="truncate">Rabindra Sarobar Gate</span>
</div>
</div>
</div>
<div class="shrink-0 flex flex-col items-end gap-1">
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold tracking-wide flex items-center gap-1 shadow-xs">
<span class="material-symbols-outlined text-[12px]">schedule</span>
          In 35 mins
        </span>
</div>
</div>
</div>
<!-- Privacy Shield Safeguard Alert -->
<div class="w-full px-gutter-mobile py-space-xs">
<div class="w-full bg-surface-container-low rounded-xl p-space-sm flex items-start gap-space-xs shadow-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">shield</span>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-snug">
<strong class="font-semibold text-on-surface">Privacy Protection Active:</strong> Phone numbers, bKash/Nagad IDs, and exact addresses are automatically masked. Always meet at verified public hubs.
      </p>
</div>
</div>
<!-- Chat Messages Stream -->
<div class="flex flex-col w-full px-gutter-mobile py-space-md gap-space-md flex-grow" id="messagesContainer">
<!-- Recipient Message (Left) -->
<div class="flex flex-col items-start max-w-[85%] self-start gap-1">
<div class="flex items-center gap-space-xs px-1">
<span class="font-label-sm text-label-sm font-semibold text-on-surface">Fahim Ahmed</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">2:15 PM</span>
</div>
<div class="bg-surface-container-lowest text-on-surface rounded-2xl rounded-tl-sm p-space-md shadow-sm">
<p class="font-body-md text-body-md leading-relaxed">
          Salam Aapa! Thank you so much for selecting my request. I will be near Dhanmondi 27 around 4:30 PM right after my coaching class at UCC.
        </p>
</div>
</div>
<!-- Donor Message (Right) -->
<div class="flex flex-col items-end max-w-[85%] self-end gap-1">
<div class="flex items-center gap-space-xs px-1">
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">2:22 PM</span>
<span class="font-label-sm text-label-sm font-semibold text-primary">You (Nusrat)</span>
</div>
<div class="bg-primary text-on-primary rounded-2xl rounded-tr-sm p-space-md shadow-sm">
<p class="font-body-md text-body-md leading-relaxed">
          Wa Alaikum Assalam Fahim, that works wonderfully. I have packed all 8 books and notes in a beige tote bag. I will stand near the Rabindra Sarobar Main Gate at 5:30 PM.
        </p>
</div>
<span class="material-symbols-outlined text-[14px] text-primary -mt-0.5 mr-1" title="Delivered &amp; Read">done_all</span>
</div>
<!-- System Event Card (Public Meetup Confirmed) -->
<div class="w-full my-space-xs flex justify-center">
<div class="w-full max-w-sm bg-surface-container rounded-xl p-space-md shadow-xs flex items-center gap-space-sm text-left">
<div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center shrink-0 text-on-primary-fixed">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">pin_drop</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1">
<span class="font-label-md text-label-md font-semibold text-on-surface">Public Meetup Hub Confirmed</span>
<span class="material-symbols-outlined text-primary text-[14px]">check_circle</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant font-medium mt-0.5 truncate">
            Rabindra Sarobar Main Gate • Today, 5:30 PM BST
          </p>
<span class="font-bilingual-hint text-bilingual-hint text-secondary mt-0.5">নিরাপদ পাবলিক হাবে সাক্ষাৎ নিশ্চিত করা হয়েছে</span>
</div>
</div>
</div>
<!-- Recipient Message (Left) -->
<div class="flex flex-col items-start max-w-[85%] self-start gap-1">
<div class="flex items-center gap-space-xs px-1">
<span class="font-label-sm text-label-sm font-semibold text-on-surface">Fahim Ahmed</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">2:30 PM</span>
</div>
<div class="bg-surface-container-lowest text-on-surface rounded-2xl rounded-tl-sm p-space-md shadow-sm">
<p class="font-body-md text-body-md leading-relaxed">
          Alhamdulillah, see you at 5:30 PM Aapa! I have the 6-digit handover screen ready on my phone.
        </p>
</div>
</div>
<!-- Dynamic Injected Messages Area -->
<div class="flex flex-col gap-space-md w-full" id="dynamicMessages"></div>
</div>
<!-- Sticky Bottom Engagement Dock -->
<div class="sticky bottom-0 inset-x-0 w-full bg-surface-container-lowest/95 backdrop-blur-md pt-space-xs pb-space-sm px-gutter-mobile shadow-[0_-4px_16px_rgba(0,0,0,0.04)] flex flex-col gap-space-xs z-30">
<!-- Quick Reply Chips Carousel -->
<div class="w-full flex items-center gap-space-xs overflow-x-auto no-scrollbar py-0.5">
<button class="shrink-0 h-8 px-space-sm bg-surface-container rounded-full text-on-surface font-label-md text-label-md flex items-center gap-1 active:bg-primary active:text-on-primary transition-colors shadow-xs" onclick="sendQuickReply('আমি আসছি (On my way)')">
<span>🚀</span>
<span>আমি আসছি (On my way)</span>
</button>
<button class="shrink-0 h-8 px-space-sm bg-surface-container rounded-full text-on-surface font-label-md text-label-md flex items-center gap-1 active:bg-primary active:text-on-primary transition-colors shadow-xs" onclick="sendQuickReply('গেটে পৌঁছেছি (At landmark)')">
<span>📍</span>
<span>গেটে পৌঁছেছি (At landmark)</span>
</button>
<button class="shrink-0 h-8 px-space-sm bg-surface-container rounded-full text-on-surface font-label-md text-label-md flex items-center gap-1 active:bg-primary active:text-on-primary transition-colors shadow-xs" onclick="sendQuickReply('১০ মিনিট দেরি হবে (10m late)')">
<span>⏳</span>
<span>১০ মিনিট দেরি হবে (10m late)</span>
</button>
</div>
<!-- Input Bar -->
<form class="w-full flex items-center gap-space-xs pt-1" id="chatForm" onsubmit="handleMessageSubmit(event)">
<button aria-label="Attach Photo" class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container active:scale-95 transition-all shrink-0" type="button">
<span class="material-symbols-outlined text-[22px]">photo_camera</span>
</button>
<div class="relative flex-1">
<input autocomplete="off" class="w-full h-11 bg-surface-container-low rounded-xl px-space-md text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary shadow-xs" id="messageInput" placeholder="Write a respectful message... (বার্তা লিখুন)" type="text"/>
</div>
<button aria-label="Send Message" class="w-11 h-11 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-sm hover:opacity-90 active:scale-95 transition-all" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span>
</button>
</form>
</div>
</div>
@endsection
