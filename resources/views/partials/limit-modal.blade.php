{{--
    ধাপ F3 — the limit explained when the member asks, not before they ask.

    The grid used to pre-print a grey "সীমা শেষ" button on every card, which reads like a wall.
    The cards now always look like a normal gift card; pressing Request opens this dialog, which
    says in full sentences what the rule is, what has been used, and what the member can do next.
--}}
<div class="fixed inset-0 z-50 flex items-center justify-center bg-on-background/50 backdrop-blur-sm hidden p-space-md"
     id="limitModal" role="dialog" aria-modal="true" aria-labelledby="limitModalTitle">

    <div class="bg-surface-container-lowest rounded-2xl shadow-2xl max-w-lg w-full p-space-xl flex flex-col gap-space-md relative">

        <button class="absolute top-4 right-4 text-on-surface-variant hover:text-on-surface p-1 rounded-full bg-surface-container-high"
                onclick="closeLimitModal()" type="button" aria-label="বন্ধ করুন">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>

        <div class="flex items-start gap-3">
            <span class="w-11 h-11 rounded-full bg-error-container text-on-error-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">
                    {{ ($requestLimit['reason'] ?? null) === 'give_to_get' ? 'volunteer_activism'
                        : (($requestLimit['reason'] ?? null) === 'open_handover' ? 'handshake' : 'schedule') }}
                </span>
            </span>
            <div class="flex flex-col gap-0.5 min-w-0">
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold" id="limitModalTitle">
                    এখনই আবেদন করা যাচ্ছে না
                </h3>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    কারণটা নিচে পরিষ্কার করে লেখা আছে — কোনো কিছু লুকানো নেই।
                </p>
            </div>
        </div>

        <div class="rounded-xl bg-surface-container-low p-space-sm flex flex-col gap-1.5">
            <p class="font-body-sm text-body-sm text-on-surface leading-relaxed">
                {{ $requestLimit['message'] ?? 'এই মুহূর্তে নতুন আবেদন পাঠানো যাবে না।' }}
            </p>

            @if(($requestLimit['limit'] ?? null) !== null)
                <div class="flex flex-wrap items-center gap-2 pt-1 font-bilingual-hint text-[11px]">
                    <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">
                        সীমা: {{ $requestLimit['limit'] }}টি
                    </span>
                    <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">
                        ব্যবহার: {{ $requestLimit['used'] }}টি
                    </span>
                    <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">
                        বাকি: {{ $requestLimit['remaining'] }}টি
                    </span>
                </div>
            @endif

            @if(($requestLimit['reason'] ?? null) === 'open_handover')
                <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
                    হস্তান্তরটি সম্পন্ন, যাচাই বা বাতিল হলেই আবার আবেদন করতে পারবেন — কিছু করার দরকার নেই।
                </p>
            @elseif(($requestLimit['reason'] ?? null) === 'give_to_get')
                <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
                    আপনার দেওয়া উপহারই এই সম্প্রদায়ের ভিত্তি — একটি দিলেই আপনার জন্য পথ খুলে যায়।
                </p>
            @elseif(($requestLimit['limit'] ?? null) !== null)
                <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
                    সীমাটি স্টুয়ার্ড ঠিক করেন — পরিবর্তন হলে এখানেই দেখা যাবে।
                </p>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
            <a href="{{ route('listings.create') }}"
               class="inline-flex items-center justify-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                একটি উপহার দিন
            </a>
            <a href="{{ route('requests.index') }}"
               class="inline-flex items-center justify-center gap-1.5 h-11 px-space-lg rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">event_available</span>
                আমার হস্তান্তরগুলো
            </a>
            <a href="{{ route('safety.handover') }}"
               class="inline-flex items-center justify-center h-11 px-space-md rounded-lg text-primary font-label-lg text-label-lg hover:underline">
                নিয়মগুলো
            </a>
        </div>

        <button type="button" onclick="closeLimitModal()"
                class="text-center font-label-md text-label-md text-on-surface-variant hover:text-on-surface">
            ঠিক আছে, পরে আসছি
        </button>
    </div>
</div>

@push('scripts')
<script>
// The Request button keeps its normal look for everyone. When the steward's rule says no, the
// press is intercepted here (capture phase, so the card's own onclick never runs) and the member
// gets this dialog instead of a form that would be refused — or a button that already looks dead.
(function () {
    function open() {
        const modal = document.getElementById('limitModal');
        if (!modal) return;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        modal.querySelector('button')?.focus();
    }

    window.openLimitModal = open;
    window.closeLimitModal = function () {
        document.getElementById('limitModal')?.classList.add('hidden');
        document.body.style.overflow = '';
    };

    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-limited="1"]');
        if (!trigger) return;
        event.preventDefault();
        event.stopPropagation();
        open();
    }, true);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') window.closeLimitModal();
    });

    // Clicking the dimmed backdrop closes it, the way the request modal does.
    document.getElementById('limitModal')?.addEventListener('click', function (event) {
        if (event.target.id === 'limitModal') window.closeLimitModal();
    });
})();
</script>
@endpush
