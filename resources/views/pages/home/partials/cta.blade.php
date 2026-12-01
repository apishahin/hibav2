<section class="w-full bg-surface-container-high py-space-2xl">
    <div class="max-w-[1280px] mx-auto px-margin">
        <div class="bg-gradient-to-br from-primary via-primary-container to-on-surface text-on-primary p-space-2xl rounded-3xl shadow-xl flex flex-col md:flex-row items-center justify-between gap-space-xl relative overflow-hidden">
            <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-surface-container-lowest/10 blur-2xl pointer-events-none"></div>

            <div class="flex flex-col gap-space-sm max-w-xl z-10">
                <div class="inline-flex items-center gap-2 bg-surface-container-lowest/15 backdrop-blur-md px-3 py-1 rounded-full text-secondary-fixed w-fit font-label-sm text-label-sm font-semibold">
                    <span class="material-symbols-outlined text-[16px]">home_pin</span>
                    <span>Hyper-local Dhaka &amp; Nationwide Mutual Aid</span>
                </div>
                <h2 class="font-display-lg text-display-lg font-bold tracking-tight text-on-primary">
                    Have something sitting idle in your closet?
                </h2>
                <p class="font-headline-sm text-headline-sm text-primary-fixed">
                    আপনার অব্যবহৃত জিনিসটি হতে পারে অন্য কারও জরুরি প্রয়োজন।
                </p>
                <p class="font-body-md text-body-md text-primary-fixed-dim leading-relaxed">
                    It takes under a minute to post a free gift. Experience the quiet dignity of direct neighborly generosity today.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-space-md z-10 w-full md:w-auto">
                <a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs px-space-xl py-space-md rounded-xl bg-secondary-container text-on-secondary font-label-lg text-label-lg shadow-lg hover:brightness-105 transition-all"
                   data-path="give-an-item" href="{{ route('listings.create') }}">
                    <span class="material-symbols-outlined text-[22px]">add_circle</span>
                    <span>List a Free Gift Now</span>
                </a>
                <a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-space-md rounded-xl bg-surface-container-lowest/15 backdrop-blur-md text-on-primary font-label-lg text-label-lg hover:bg-surface-container-lowest/25 transition-all"
                   data-path="safety-and-handover" href="{{ route('safety.index') }}">
                    <span class="material-symbols-outlined text-[20px]">shield</span>
                    <span>Safety Guidelines</span>
                </a>
            </div>
        </div>
    </div>
</section>
