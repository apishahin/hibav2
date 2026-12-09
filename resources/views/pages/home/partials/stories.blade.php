<section class="w-full bg-surface py-space-2xl">
    <div class="max-w-[1280px] mx-auto px-margin">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
            <div class="flex flex-col">
                <div class="inline-flex items-center gap-space-xs text-secondary font-label-sm text-label-sm font-bold uppercase tracking-wider mb-1">
                    <span class="material-symbols-outlined text-[18px]">favorite</span>
                    <span>Wall of Neighborly Blessings</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">
                    Voices of gratitude &amp; quiet generosity
                </h2>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">
                    প্রতিবেশীদের উষ্ণ ধন্যবাদ ও সম্প্রীতির বার্তা
                </p>
            </div>
            <a class="inline-flex items-center gap-1 font-label-lg text-label-lg text-primary hover:text-primary-container font-semibold transition-colors"
               data-path="stories-and-gratitude" href="{{ route('stories.index') }}">
                <span>{{ \App\Support\Lang::t('Read all '.$counts['stories'].' stories', 'সব গল্প পড়ুন ('.\App\Support\Lang::number($counts['stories']).'টি)') }}</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <!-- Gratitude Cards Mosaic -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            @foreach($stories as $story)
                @php
                    $avatarClass = match ($story->avatar_tone) {
                        'secondary' => 'bg-secondary-fixed text-on-secondary-fixed',
                        'solid' => 'bg-primary text-on-primary',
                        default => 'bg-primary-fixed text-on-primary-fixed',
                    };
                @endphp
                <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between">
                    <div class="flex flex-col gap-space-sm">
                        <div class="flex items-center gap-space-xs text-secondary">
                            @for($i = 0; $i < $story->stars; $i++)
                                <span class="material-symbols-outlined text-[18px]">star</span>
                            @endfor
                            <span class="material-symbols-outlined text-[18px]">favorite</span>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface italic leading-relaxed">
                            "{{ $story->note_text }}"
                        </p>
                    </div>
                    <div class="flex items-center gap-space-sm pt-space-md mt-space-md bg-surface-container-low -mx-space-lg -mb-space-lg p-space-md rounded-b-2xl">
                        <div class="w-10 h-10 rounded-full {{ $avatarClass }} flex items-center justify-center font-bold">
                            {{ $story->author_initial }}
                        </div>
                        <div class="flex flex-col">
                            <span class="font-title-sm text-title-sm font-bold text-on-surface">{{ $story->author->name }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $story->credit_line }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
