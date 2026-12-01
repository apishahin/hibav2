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

/* --------------------------------------- Steward palette & token configurator
 * Drives the Branding & Appearance screen that shipped in the design export.
 * Every control the original mock-up had now writes into the real
 * #paletteForm so "Save Palette Configuration" persists via the controller.
 */
(function initBrandingPalette() {
    const form = document.getElementById('paletteForm');
    if (!form) return;

    const masterSwitch = document.getElementById('masterOverrideSwitch');
    const toggleKnob = document.getElementById('toggleKnob');
    const statusLabel = document.getElementById('toggleStatusLabel');
    const enabledField = document.getElementById('overrideEnabledField');
    const jsonPreview = document.getElementById('jsonPreview');

    const tokenIds = [
        'color_primary',
        'color_primary_hover',
        'color_primary_light',
        'color_secondary',
        'color_secondary_light',
        'color_canvas',
        'color_card',
    ];

    const defaults = {
        color_primary: form.querySelector('#in_color_primary')?.defaultValue || '#0D725C',
        color_primary_hover: form.querySelector('#in_color_primary_hover')?.defaultValue || '#095242',
        color_primary_light: form.querySelector('#in_color_primary_light')?.defaultValue || '#E6F4F1',
        color_secondary: form.querySelector('#in_color_secondary')?.defaultValue || '#D97706',
        color_secondary_light: form.querySelector('#in_color_secondary_light')?.defaultValue || '#FEF3C7',
        color_canvas: form.querySelector('#in_color_canvas')?.defaultValue || '#F8FAF9',
        color_card: form.querySelector('#in_color_card')?.defaultValue || '#FFFFFF',
    };

    // The colour pickers in the markup use these ids.
    const pickerMap = {
        primaryColorPicker: 'color_primary',
        primaryHoverColorPicker: 'color_primary_hover',
        primaryLightColorPicker: 'color_primary_light',
        secondaryColorPicker: 'color_secondary',
        secondaryLightColorPicker: 'color_secondary_light',
        canvasColorPicker: 'color_canvas',
        cardSurfaceColorPicker: 'color_card',
    };

    function hex(id) {
        const field = document.getElementById('in_' + id);
        return field ? field.value : defaults[id];
    }

    function setToken(id, value) {
        const field = document.getElementById('in_' + id);
        if (field) field.value = value;

        const text = document.getElementById('primaryColorInput');
        if (text && id === 'color_primary') text.value = value;

        const picker = Object.keys(pickerMap).find((key) => pickerMap[key] === id);
        const pickerEl = picker ? document.getElementById(picker) : null;
        if (pickerEl) pickerEl.value = value;

        paint();
    }

    /* Live preview: repaint the sandbox with the selected tokens. */
    function paint() {
        const primary = hex('color_primary');

        // The sandbox panel keeps the designed neutral surface — only the
        // accents inside it follow the selected tokens.

        document.querySelectorAll('#sandboxCanvas .bg-primary, #previewTagDot').forEach((el) => {
            el.style.backgroundColor = primary;
        });

        const requestBtn = document.getElementById('previewBtnRequest');
        if (requestBtn) requestBtn.style.backgroundColor = primary;

        const thanksBtn = document.getElementById('previewBtnThanks');
        if (thanksBtn) {
            thanksBtn.style.backgroundColor = hex('color_secondary_light');
            thanksBtn.style.color = hex('color_secondary');
        }

        const donorBadge = document.getElementById('previewDonorBadge');
        if (donorBadge) donorBadge.style.backgroundColor = hex('color_secondary_light');

        renderJson();
    }

    function renderJson() {
        if (!jsonPreview) return;

        const payload = {
            theme_override_enabled: !!masterSwitch?.getAttribute('aria-checked')?.includes('true'),
            palette_version: '2.4.0',
            updated_by: form.dataset.updatedBy || 'steward',
            active_tokens: Object.fromEntries(tokenIds.map((id) => [id, hex(id)])),
        };

        jsonPreview.textContent = JSON.stringify(payload, null, 2);
    }

    /* Master enable/disable switch. */
    function setEnabled(on) {
        if (masterSwitch) {
            masterSwitch.setAttribute('aria-checked', on ? 'true' : 'false');
            masterSwitch.classList.toggle('bg-primary', on);
            masterSwitch.classList.toggle('bg-surface-container-highest', !on);
        }
        if (toggleKnob) {
            toggleKnob.classList.toggle('translate-x-5', on);
            toggleKnob.classList.toggle('translate-x-0', !on);
        }
        if (statusLabel) statusLabel.textContent = on ? 'Enabled' : 'Disabled';
        if (enabledField) {
            enabledField.disabled = !on;
            enabledField.value = '1';
        }
    }

    masterSwitch?.addEventListener('click', () => {
        setEnabled(masterSwitch.getAttribute('aria-checked') !== 'true');
    });

    /* Preset quick-starters -> real preset routes (session-scoped, then Save). */
    document.querySelectorAll('.preset-card').forEach((card) => {
        card.addEventListener('click', (event) => {
            if (event.target.closest('button') || card.dataset.presetRoute === undefined) {
                return;
            }
        });
    });

    document.querySelectorAll('.preset-card button').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.preventDefault();
            const card = btn.closest('.preset-card');
            if (!card) return;

            const map = {
                'data-preset-primary': 'color_primary',
                'data-preset-hover': 'color_primary_hover',
                'data-preset-light': 'color_primary_light',
                'data-preset-secondary': 'color_secondary',
                'data-preset-sec-container': 'color_secondary_light',
            };

            Object.entries(map).forEach(([attr, token]) => {
                const value = card.getAttribute(attr);
                if (value) setToken(token, value);
            });

            document.querySelectorAll('.preset-card').forEach((c) => c.classList.remove('active-preset'));
            card.classList.add('active-preset');
            setEnabled(true);
        });
    });

    /* Fine-grained colour pickers. */
    Object.entries(pickerMap).forEach(([pickerId, token]) => {
        const el = document.getElementById(pickerId);
        el?.addEventListener('input', (event) => {
            setToken(token, event.target.value.toUpperCase());
        });
    });

    /* "Use Default" checkboxes per token row. */
    document.querySelectorAll('[id^="chkDefault"]').forEach((box) => {
        const token = {
            chkDefaultPrimary: 'color_primary',
            chkDefaultHover: 'color_primary_hover',
            chkDefaultPrimaryLight: 'color_primary_light',
            chkDefaultSecondary: 'color_secondary',
            chkDefaultSecondaryLight: 'color_secondary_light',
            chkDefaultCanvas: 'color_canvas',
            chkDefaultCard: 'color_card',
        }[box.id];

        if (!token) return;

        box.addEventListener('change', () => {
            if (box.checked) setToken(token, defaults[token]);
        });
    });

    /* Copy the generated config to the clipboard. */
    document.getElementById('btnCopyJson')?.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(jsonPreview?.textContent || '');
            const label = document.getElementById('copyBtnLabel');
            if (label) {
                const original = label.textContent;
                label.textContent = 'Copied';
                setTimeout(() => { label.textContent = original; }, 1600);
            }
        } catch (err) {
            /* clipboard blocked — leave the preview selectable */
        }
    });

    /* Prime the screen with the saved state. */
    tokenIds.forEach((id) => {
        const picker = Object.keys(pickerMap).find((key) => pickerMap[key] === id);
        const pickerEl = picker ? document.getElementById(picker) : null;
        if (pickerEl) pickerEl.value = hex(id);
    });

    const primaryText = document.getElementById('primaryColorInput');
    if (primaryText) primaryText.value = hex('color_primary');

    setEnabled(masterSwitch?.getAttribute('aria-checked') === 'true');
    paint();
})();
