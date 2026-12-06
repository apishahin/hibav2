{{--
    Request modal — markup identical to the original prototype.
    Behaviour is upgraded from alert() to a real POST to the requests endpoint.
--}}
<div class="fixed inset-0 z-50 flex items-center justify-center bg-on-background/50 backdrop-blur-sm hidden p-space-md" id="requestModal">
    <div class="bg-surface-container-lowest rounded-2xl shadow-2xl max-w-lg w-full p-space-xl flex flex-col gap-space-md relative animate-in fade-in zoom-in-95 duration-200">

        <button class="absolute top-4 right-4 text-on-surface-variant hover:text-on-surface p-1 rounded-full bg-surface-container-high" onclick="closeRequestModal()" type="button">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>

        <div class="flex flex-col gap-1">
            <div class="inline-flex items-center gap-1 text-primary font-label-sm text-label-sm font-semibold">
                <span class="material-symbols-outlined text-[16px]">handshake</span>
                <span>Dignified Neighbor Request</span>
            </div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold" id="modalItemTitle">
                Item Name
            </h3>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant" id="modalGiverDetail">
                Giver: Tanvir Hasan • Location: Mirpur 10
            </p>
        </div>

        {{-- ধাপ F: the limit is explained here, in Bangla, before the member writes anything —
             not hidden behind a disabled button after they submit. --}}
        @if(isset($requestLimit) && $requestLimit)
            <div class="rounded-xl px-3 py-2.5 font-bilingual-hint text-[11.5px] flex items-start gap-2
                        {{ $requestLimit['allowed'] ? 'bg-primary-fixed/40 text-on-primary-fixed' : 'bg-error-container text-on-error-container' }}">
                <span class="material-symbols-outlined text-[16px] shrink-0">{{ $requestLimit['allowed'] ? 'info' : 'block' }}</span>
                <span>
                    {{ $requestLimit['message'] }}
                    @if($requestLimit['allowed'] && $requestLimit['remaining'] !== null)
                        <span class="block opacity-80">সীমা স্টুয়ার্ড ঠিক করেন — /safety/handover পাতায় নিয়মগুলো লেখা আছে।</span>
                    @endif
                </span>
            </div>
        @endif

        <form id="requestForm" method="POST" action="" class="flex flex-col gap-space-md">
            @csrf
            <input type="hidden" name="handover_window" id="handoverWindow" value="Today Evening (5-8 PM)"/>

            <div class="flex flex-col gap-1">
                <label class="font-label-md text-label-md text-on-surface font-semibold" for="requestMessage">
                    Add a warm, respectful note to the neighbor:
                </label>
                <textarea class="w-full bg-surface-container-low text-on-surface font-body-sm text-body-sm p-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                          id="requestMessage" name="message" rows="3"
                          placeholder="Hello! I would love to receive this for my younger sister's high school classes in Mirpur..."
                          required minlength="10" maxlength="1000"></textarea>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant">
                    আপনার ফোন নম্বর বা ব্যক্তিগত তথ্য এখানে শেয়ার করার প্রয়োজন নেই।
                </span>
            </div>

            {{-- ধাপ C: a real date, not two decorative pills. Optional — a neighbour may ask
                 without naming a time, and the donor still sees their preference on the plan
                 screen. The old `handover_window` value still posts, unchanged, so anything
                 already reading it keeps working. --}}
            <div class="flex flex-col gap-1">
                <label class="font-label-md text-label-md text-on-surface font-semibold" for="requestPreferredAt">
                    কখন নিতে পারবেন? (ঐচ্ছিক)
                </label>
                <input type="datetime-local" id="requestPreferredAt" name="preferred_at"
                       min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                       class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary"/>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant">
                    দাতা এই সময় দেখে হস্তান্তরের তারিখ ঠিক করবেন — আপনি চাইলে না-ও দিতে পারেন।
                </span>
            </div>

            <div class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">কীভাবে নিতে চান?</span>
                <div class="flex flex-wrap gap-2">
                    @foreach(\App\Support\HandoverPolicy::METHODS as $key => [$bn, $en, $icon])
                        @if(\App\Support\HandoverPolicy::allows($key))
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface cursor-pointer">
                                <input type="checkbox" name="handover_methods[]" value="{{ $key }}" class="w-3.5 h-3.5 rounded border-outline text-primary focus:ring-primary/20"/>
                                {{ $bn }}
                            </label>
                        @endif
                    @endforeach
                </div>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant">
                    একাধিক বেছে নিতে পারেন — শেষ সিদ্ধান্ত দাতার।
                </span>
            </div>

            <div class="flex items-center justify-end gap-space-sm pt-space-xs mt-2">
                <button class="px-space-md py-space-xs font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" onclick="closeRequestModal()" type="button">
                    Cancel
                </button>
                @if(isset($requestLimit) && $requestLimit && ! $requestLimit['allowed'])
                    {{-- Honest, not silent: the button stays visible, says why it cannot be used,
                         and the reason is printed above. --}}
                    <button class="inline-flex items-center gap-1.5 px-space-lg py-space-sm rounded-xl bg-surface-container-high text-on-surface-variant font-label-lg text-label-lg cursor-not-allowed"
                            type="button" title="{{ $requestLimit['message'] }}"
                            onclick="alert(@js($requestLimit['message']))">
                        <span class="material-symbols-outlined text-[18px]">block</span>
                        <span>এখন আবেদন করা যাবে না</span>
                    </button>
                @else
                    <button class="inline-flex items-center gap-1.5 px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary transition-all" type="submit">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        <span>Send Free Request</span>
                    </button>
                @endif
            </div>
        </form>

    </div>
</div>
