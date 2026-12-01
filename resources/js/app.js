/**
 * Hiba — front-end interactions.
 *
 * The original prototype wired these behaviours with inline <script> blocks.
 * They are preserved here (same class swaps, same DOM ids) so nothing about the
 * visual behaviour changes; the request modal now posts to the backend instead
 * of calling alert().
 */

/* ------------------------------------------------------------------ modal */
let activeListingId = null;

function openRequestModal(listingId, itemTitle, giverName, locationName) {
    const modal = document.getElementById('requestModal');
    if (!modal) return;

    activeListingId = listingId;

    document.getElementById('modalItemTitle').textContent = itemTitle;
    document.getElementById('modalGiverDetail').textContent =
        'Giver: ' + giverName + ' • Safe Pickup Area: ' + locationName;

    const form = document.getElementById('requestForm');
    if (form && listingId) {
        form.action = '/listings/' + listingId + '/request';
    }

    const message = document.getElementById('requestMessage');
    if (message) message.value = '';

    modal.classList.remove('hidden');
    window.setTimeout(() => document.getElementById('requestMessage')?.focus(), 60);
}

function closeRequestModal() {
    const modal = document.getElementById('requestModal');
    if (modal) modal.classList.add('hidden');
}

window.openRequestModal = openRequestModal;
window.closeRequestModal = closeRequestModal;

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeRequestModal();
});

/* ------------------------------------------- handover window pill toggle */
document.querySelectorAll('.handover-time-pill').forEach((btn) => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.handover-time-pill').forEach((b) => {
            b.classList.remove('bg-primary-container', 'text-on-primary', 'font-semibold');
            b.classList.add('bg-surface-container', 'text-on-surface-variant', 'font-medium');
        });
        this.classList.add('bg-primary-container', 'text-on-primary', 'font-semibold');
        this.classList.remove('bg-surface-container', 'text-on-surface-variant', 'font-medium');

        const hidden = document.getElementById('handoverWindow');
        if (hidden) hidden.value = this.dataset.window || this.textContent.trim();
    });
});

/* ------------------------------------------------- category pill toggle */
// Pills are now anchors that round-trip through the backend; this only keeps the
// original hover/active class behaviour responsive before navigation completes.
document.querySelectorAll('.category-pill').forEach((pill) => {
    pill.addEventListener('click', function () {
        if (this.tagName !== 'BUTTON') return;
        document.querySelectorAll('.category-pill').forEach((p) => {
            p.classList.remove('bg-primary-container', 'text-on-primary', 'font-semibold');
            p.classList.add('bg-surface-container-lowest', 'text-on-surface-variant', 'font-medium');
        });
        this.classList.add('bg-primary-container', 'text-on-primary', 'font-semibold');
        this.classList.remove('bg-surface-container-lowest', 'text-on-surface-variant', 'font-medium');
    });
});

/* ------------------------------------------------------- flash dismissal */
document.querySelectorAll('[data-flash-dismiss]').forEach((btn) => {
    btn.addEventListener('click', () => btn.closest('[data-flash]')?.remove());
});

/* ------------------------------------------------------------- bootstrap */
import './bootstrap';

/* ------------------------------------------- Livewire page transitions */
document.addEventListener('livewire:navigated', () => {
    closeRequestModal();
});

/* ---------------------------------------------- 6-digit handover PIN pad */
(function initPinPad() {
    const group = document.getElementById('pin-display-group');
    const keypad = document.getElementById('keypad');
    const hidden = document.getElementById('pin-value');
    if (!group || !keypad || !hidden) return;

    const slots = Array.from(group.querySelectorAll('.pin-slot'));
    const form = document.getElementById('pin-form');
    let pin = '';

    function render() {
        slots.forEach((slot, i) => {
            slot.textContent = '';
            slot.classList.toggle('bg-surface-container-high', i === pin.length);
            slot.classList.toggle('shadow-sm', i === pin.length);

            if (i < pin.length) {
                slot.textContent = pin[i];
            } else if (i === pin.length) {
                const cursor = document.createElement('span');
                cursor.className = 'w-2.5 h-6 rounded-full bg-primary animate-pulse';
                slot.appendChild(cursor);
            }
        });
        hidden.value = pin;
    }

    function push(digit) {
        if (pin.length < 6) pin += digit;
        render();
        // Auto-submit at 6 digits, exactly as the prototype's flow implies.
        if (pin.length === 6 && form) {
            window.setTimeout(() => form.requestSubmit(), 220);
        }
    }

    function pop() {
        pin = pin.slice(0, -1);
        render();
    }

    keypad.addEventListener('click', (event) => {
        const key = event.target.closest('.key-btn');
        if (!key) return;
        event.preventDefault();
        const value = key.dataset.key;
        if (value === 'backspace') pop();
        else if (value === 'clear') pin = '';
        else if (/^\d$/.test(value || '')) push(value);
        render();
    });

    // Physical keyboard support.
    document.addEventListener('keydown', (event) => {
        if (/^\d$/.test(event.key)) push(event.key);
        else if (event.key === 'Backspace') pop();
    });

    render();
})();
