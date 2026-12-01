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

            <div class="flex flex-col gap-1">
                <label class="font-label-md text-label-md text-on-surface font-semibold">
                    Preferred Pickup Window:
                </label>
                <div class="grid grid-cols-2 gap-2">
                    <button class="handover-time-pill active py-2 px-3 rounded-lg text-center font-label-sm text-label-sm bg-primary-container text-on-primary font-semibold" type="button" data-window="Today Evening (5-8 PM)">
                        Today Evening (5-8 PM)
                    </button>
                    <button class="handover-time-pill py-2 px-3 rounded-lg text-center font-label-sm text-label-sm bg-surface-container text-on-surface-variant font-medium" type="button" data-window="Tomorrow Morning">
                        Tomorrow Morning
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-end gap-space-sm pt-space-xs mt-2">
                <button class="px-space-md py-space-xs font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" onclick="closeRequestModal()" type="button">
                    Cancel
                </button>
                <button class="inline-flex items-center gap-1.5 px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary transition-all" type="submit">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                    <span>Send Free Request</span>
                </button>
            </div>
        </form>

    </div>
</div>
