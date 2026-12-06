{{--
    Safety & handover protocol page. There is no dedicated safety screen in the
    archive; this reuses the "How Hiba works" step cards, the 6-digit handover
    PIN block and the DESIGN.md OTP spec (48x56 cells, rounded-lg, 2px border,
    emerald focus glow) so no new visual language is introduced.
--}}
@extends('layouts.app')

@section('title', 'Safety & 6-Digit Handover Protocol · Hiba')

@section('content')
<div class="flex flex-col w-full">

    <section class="relative w-full overflow-hidden bg-gradient-to-b from-surface-container-low via-surface to-background pb-space-xl pt-space-xl">
        <div class="absolute -top-32 -left-20 w-96 h-96 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
        <div class="max-w-[1280px] mx-auto px-margin relative z-10 flex flex-col gap-space-md">
            <div class="inline-flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-xs rounded-full shadow-sm w-fit">
                <span class="material-symbols-outlined text-[18px] text-primary">security</span>
                <span class="font-label-sm text-label-sm text-primary font-bold uppercase tracking-wider">Protocol for Safe &amp; Dignified Gifting</span>
            </div>
            <h1 class="font-display-lg text-display-lg text-on-surface font-bold tracking-tight max-w-3xl">
                Every handover is verified with a <span class="text-primary font-extrabold">6-digit PIN</span>.
            </h1>
            <p class="font-headline-sm text-headline-sm text-primary-container font-medium">
                ৬ সংখ্যার গোপন কোডে নিরাপদ ও সম্মানজনক হস্তান্তর
            </p>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl leading-relaxed">
                Hiba removes shame and risk from neighborhood gifting. No phone numbers are published, no money changes hands, and every completed gift is confirmed by a private code known only to the giver and the receiver.
            </p>
            {{-- ধাপ E: the page said “read the protocol” and gave nobody a way to read it. --}}
            <div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
                <a href="{{ route('safety.handover') }}"
                   class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg font-semibold">
                    <span class="material-symbols-outlined text-[18px]">policy</span>
                    পুরো পলিসি পড়ুন · Read the handover policy
                </a>
                <a href="#verification"
                   class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-surface-container-lowest text-on-surface font-label-lg text-label-lg">
                    <span class="material-symbols-outlined text-[18px]">fact_check</span>
                    ধাপে ধাপে কী হয়
                </a>
            </div>
        </div>
    </section>

    @include('pages.home.partials.protocol')

    {{-- Verification block --}}
    <section id="verification" class="w-full bg-surface py-space-2xl">
        <div class="max-w-[1280px] mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">

            <div class="lg:col-span-6 flex flex-col gap-space-md">
                <h2 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">The verified handover flow</h2>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">হস্তান্তরের ধাপসমূহ</p>
                <ol class="flex flex-col gap-space-md">
                    @foreach([
                        ['01', 'Schedule at a Safe Hub', 'Pick a public landmark — a lake pavilion, a library bench, a CCTV-covered community gate. Published daylight and footfall scores help you choose.'],
                        ['02', 'Meet & greet with dignity', 'Both neighbors see only first names and neighborhood until the meeting. There is nothing to pay, nothing to prove.'],
                        ['03', 'Share the 6-digit PIN', 'The receiver reads the private code aloud. The giver confirms it, and the handover is instantly marked verified.'],
                        ['04', 'Leave a gratitude note (optional)', 'One warm note closes the loop and adds a blessing to the community wall.'],
                    ] as [$n, $title, $body])
                        <li class="flex gap-space-md bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm">
                            <div class="w-10 h-10 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-title-md font-bold shrink-0">{{ $n }}</div>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-title-md text-title-md text-on-surface font-bold">{{ $title }}</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">{{ $body }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="lg:col-span-6 lg:sticky lg:top-24">
                <div class="bg-surface-container-lowest rounded-2xl shadow-lg p-space-xl flex flex-col gap-space-md items-center text-center">
                    <div class="inline-flex items-center gap-1 text-primary font-label-sm text-label-sm font-semibold">
                        <span class="material-symbols-outlined text-[16px]">verified_user</span>
                        <span>Handover Verification Pass</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">6-Digit Handover PIN</h3>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">শুধু আপনি ও প্রতিবেশী দেখতে পাবেন</p>

                    <div class="flex items-center gap-space-sm justify-center pt-space-sm flex-wrap">
                        @foreach(['7','4','2','-','9','1','8'] as $cell)
                            @if($cell === '-')
                                <span class="text-outline-variant font-bold text-title-md">–</span>
                            @else
                                <span class="handover-pin-cell w-12 h-14 rounded-xl bg-surface-container-low border-2 border-surface-container-high flex items-center justify-center font-mono font-bold text-title-md text-primary">{{ $cell }}</span>
                            @endif
                        @endforeach
                    </div>

                    <div class="flex items-center gap-space-xs bg-primary-container/10 text-primary rounded-xl px-space-md py-space-sm mt-space-sm">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span class="font-label-sm text-label-sm font-semibold">Instant gift verification</span>
                    </div>

                    <a href="{{ route('safety.handover') }}"
                       class="w-full h-11 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">policy</span>
                        পুরো পলিসি পড়ুন · Read the handover policy
                    </a>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm w-full pt-space-sm">
                        <div class="bg-surface-container-low rounded-xl p-space-sm flex flex-col items-center">
                            <span class="material-symbols-outlined text-[20px] text-primary">wb_sunny</span>
                            <span class="font-label-sm text-label-sm font-semibold text-on-surface">Daylight hubs</span>
                        </div>
                        <div class="bg-surface-container-low rounded-xl p-space-sm flex flex-col items-center">
                            <span class="material-symbols-outlined text-[20px] text-primary">videocam</span>
                            <span class="font-label-sm text-label-sm font-semibold text-on-surface">CCTV covered</span>
                        </div>
                        <div class="bg-surface-container-low rounded-xl p-space-sm flex flex-col items-center">
                            <span class="material-symbols-outlined text-[20px] text-primary">umbrella</span>
                            <span class="font-label-sm text-label-sm font-semibold text-on-surface">Rain canopy</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    @include('pages.home.partials.cta')
</div>
@endsection
