import { lockOverlayScroll, unlockOverlayScroll } from './overlay-scroll';

const compact = window.matchMedia('(max-width: 1023px)');
const plain = element => {
    const copy = element.cloneNode(true);
    copy.querySelectorAll('.material-symbols-outlined, input, button').forEach(node => node.remove());
    return copy.textContent.replace(/\s+/g, ' ').trim();
};
const node = (tag, className, text) => {
    const element = document.createElement(tag);
    if (className) element.className = className;
    if (text) element.textContent = text;
    return element;
};
const button = (label, action, className = '') => {
    const element = node('button', className, label);
    element.type = 'button';
    element.addEventListener('click', action);
    return element;
};

function wireSheet(dialog) {
    let trigger;
    const open = () => {
        if (dialog.open) return;
        trigger = document.activeElement;
        dialog.showModal();
        lockOverlayScroll(dialog);
        dialog.querySelector('button, input, select')?.focus({ preventScroll: true });
    };
    dialog.addEventListener('close', () => {
        unlockOverlayScroll(dialog);
        const anotherOverlay = [...document.querySelectorAll('dialog[open], .bk-modal')].some(element => element !== dialog && element.getClientRects().length > 0);
        if (!anotherOverlay) {
            if (document.activeElement === document.body) trigger?.focus({ preventScroll: true });
        }
    });
    dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
    dialog.querySelectorAll('[data-close-sheet]').forEach(close => close.addEventListener('click', () => dialog.close()));
    compact.addEventListener('change', () => { if (!compact.matches) dialog.close(); });
    return open;
}

function sheet(parent, title, full = false) {
    const dialog = node('dialog', `staff-sheet${full ? ' staff-full-sheet' : ''}`);
    const heading = node('div', 'staff-sheet-heading');
    const label = node('h2', '', title);
    label.id = `staff-sheet-${document.querySelectorAll('.staff-sheet').length}`;
    dialog.setAttribute('aria-labelledby', label.id);
    const close = button('×', () => dialog.close());
    close.setAttribute('aria-label', 'Tutup');
    heading.append(label, close);
    const content = node('div', 'staff-sheet-content');
    dialog.append(heading, content);
    parent.append(dialog);
    return { dialog, content, open: wireSheet(dialog) };
}

function responsiveMove(Alpine, elements, destination, media = compact) {
    const entries = elements.filter(Boolean).map(element => {
        const anchor = document.createComment('staff-responsive-position');
        element.before(anchor);
        return { element, anchor };
    });
    const update = () => Alpine.mutateDom(() => {
        entries.forEach(({ element, anchor }) => {
            if (media.matches) destination.append(element);
            else anchor.after(element);
        });
    });
    media.addEventListener('change', update);
    update();
}

function enhanceTables(main) {
    const bound = new WeakSet();
    const annotate = () => main.querySelectorAll('table').forEach(table => {
        table.classList.add('staff-card-table');
        table.setAttribute('role', 'table');
        const headings = [...(table.tHead?.rows[0]?.cells || [])].map(plain);
        [...table.tBodies].forEach(body => [...body.rows].forEach(row => {
            if (bound.has(row)) return;
            bound.add(row);
            row.setAttribute('role', 'row');
            [...row.cells].forEach((cell, index) => {
                const label = headings[index] || '';
                cell.dataset.label = label;
                cell.setAttribute('role', 'cell');
                let kind = 'field';
                if (!label && cell.querySelector('input[type="checkbox"]')) kind = 'selection';
                else if (/kode tiket|laporan terkait/i.test(label)) kind = 'ticket';
                else if (/urgensi/i.test(label)) kind = 'urgency';
                else if (/cuplikan/i.test(label)) kind = 'story';
                else if (/aksi/i.test(label) && !/sistem/i.test(label)) kind = 'actions';
                else if (/urutan/i.test(label)) kind = 'order';
                else if (/nama|jenis kejadian/i.test(label)) kind = 'title';
                cell.dataset.cell = kind;
            });
            if (row.dataset.danger === 'true' || row.querySelector('[data-cell="urgency"]')?.textContent.includes('Darurat')) row.classList.add('staff-danger-card');
            row.addEventListener('click', event => {
                if (!compact.matches || event.target.closest('a, button, input, select, label, textarea')) return;
                row.querySelector('[data-cell="actions"] a')?.click();
            });
        }));
    });
    annotate();
    new MutationObserver(annotate).observe(main, { childList: true, subtree: true });
}

function enhanceFilters(main, Alpine) {
    if (main.querySelector('.report-filters')) return;
    const state = main.getAttribute('x-data') || '';
    if (!/bkTable|kesiswaanTable|bkStatistics/.test(state) && document.body.dataset.staffPage !== 'access-log') return;
    const controls = [...main.querySelectorAll('select')].filter(select => !select.options[0]?.textContent.includes('/ halaman'));
    if (!controls.length) return;
    const audit = document.body.dataset.staffPage === 'access-log';
    const filterSheet = sheet(main, audit ? 'Filter log akses' : 'Filter');
    filterSheet.dialog.classList.add('staff-filter-sheet');
    const groups = controls.map(select => {
        let group = select.closest('label') || select.parentElement;
        if (group.querySelectorAll('select').length > 1) group = select;
        group.classList.add('staff-filter-field');
        return group;
    });
    // In the audit dialog, keep the choices inside its scrollable content.
    const auditOptions = [];
    if (audit) {
        controls.forEach((select, index) => {
            groups[index].classList.add('audit-native-field');
            const field = node('fieldset', 'audit-choices');
            field.append(node('legend', '', select.id === 'roleFilter' ? 'Peran pengguna' : 'Pengguna'));
            for (const option of select.options) {
                const label = node('label', 'audit-choice');
                const radio = node('input');
                radio.type = 'radio';
                radio.name = 'audit-choice-' + index;
                radio.checked = option.selected;
                radio.addEventListener('change', () => {
                    select.value = option.value;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                });
                label.append(radio, node('span', '', option.textContent.trim()));
                field.append(label);
                auditOptions.push({ radio, option });
            }
            filterSheet.content.append(field);
        });
    }
    const dates = [...main.querySelectorAll('input[type="date"]')];
    main.querySelectorAll('button').forEach(element => {
        if ((element.getAttribute('@click') || '').includes('dateFilterOpen')) element.classList.add('staff-desktop-only');
    });
    dates.forEach(input => {
        const group = input.closest('label') || input;
        if (group.parentElement.hasAttribute('x-show')) group.parentElement.classList.add('staff-desktop-only');
        if (!groups.some(parent => parent.contains(group))) groups.push(group);
        input.addEventListener('change', () => {
            if (!compact.matches || !input.value) return;
            const period = controls.find(select => [...select.options].some(option => option.value === 'custom'));
            if (period && period.value !== 'custom') {
                period.value = 'custom';
                period.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });
    // Keep the filter dialog before the table so existing select-index filters keep their order.
    const firstGroup = groups[0];
    firstGroup.before(filterSheet.dialog);
    const toolbar = node('div', 'staff-mobile-filter-toolbar staff-mobile-only');
    const show = button('Filter', filterSheet.open, 'staff-filter-button');
    const chips = node('div', 'staff-filter-chips staff-mobile-only');
    const search = main.querySelector('input[type="search"], input[x-model="query"]');
    const searchGroup = search?.closest('label') || search?.parentElement;
    if (searchGroup) searchGroup.after(toolbar, chips);
    else filterSheet.dialog.before(toolbar, chips);
    toolbar.append(show);
    const clearControl = control => {
        control.value = control.tagName === 'SELECT' ? control.options[0].value : '';
        control.dispatchEvent(new Event('input', { bubbles: true }));
        control.dispatchEvent(new Event('change', { bubbles: true }));
    };
    const refresh = () => {
        for (const { radio, option } of auditOptions) radio.checked = option.selected;
        chips.replaceChildren();
        const active = [...controls, ...dates].filter(control => control.tagName === 'SELECT' ? control.selectedIndex > 0 : !!control.value);
        show.textContent = active.length ? `Filter · ${active.length}` : 'Filter';
        active.forEach(control => {
            const label = control.tagName === 'SELECT' ? control.selectedOptions[0].textContent.trim() : control.value;
            const chip = button(`${label} ×`, () => { clearControl(control); refresh(); });
            chip.setAttribute('aria-label', `Hapus filter ${label}`);
            chips.append(chip);
        });
    };
    const footer = node('div', 'staff-sheet-footer');
    footer.append(button('Reset', () => { [...controls, ...dates].forEach(clearControl); refresh(); }), button('Terapkan', () => filterSheet.dialog.close(), 'staff-primary'));
    filterSheet.dialog.append(footer);
    responsiveMove(Alpine, [...new Set(groups)], filterSheet.content);
    main.addEventListener('change', refresh);
    filterSheet.dialog.addEventListener('close', refresh);
    refresh();
    compact.addEventListener('change', () => { if (!compact.matches) filterSheet.dialog.close(); });
}

function enhanceSelection(main, Alpine) {
    if (document.body.dataset.staffPage !== 'dashboard' || document.body.dataset.staffPortal === 'walas') return;
    const action = main.querySelector('#bulkActionBtn, button[aria-controls="bulk-iseng"]');
    if (!action) return;
    action.classList.add('staff-desktop-only');

    const state = Alpine.$data(main);
    const bar = node('div', 'staff-selection-bar');
    const count = node('span');
    count.setAttribute('aria-live', 'polite');
    const clear = () => { state.selected = []; };
    bar.setAttribute('role', 'group');
    bar.setAttribute('aria-label', 'Aksi laporan terpilih');
    bar.append(count, button('Tandai iseng', () => action.click(), 'staff-primary'), button('Batal', clear));
    main.append(bar);

    let press;
    let heldRow;
    const cancelPress = () => {
        clearTimeout(press?.timer);
        press = null;
    };
    const selectRow = row => row.querySelector('input[type="checkbox"]')?.click();
    main.addEventListener('pointerdown', event => {
        heldRow = null;
        cancelPress();
        const row = event.target.closest('tr[data-id]');
        if (!compact.matches || !row || !event.isPrimary || event.button !== 0 ||
            state.selected.length || event.target.closest('a, button, input, label')) return;
        press = {
            id: event.pointerId, x: event.clientX, y: event.clientY,
            timer: setTimeout(() => {
                heldRow = row;
                selectRow(row);
                press = null;
            }, 480),
        };
    });
    window.addEventListener('pointermove', event => {
        if (press?.id === event.pointerId && Math.hypot(event.clientX - press.x, event.clientY - press.y) > 8) cancelPress();
    }, { passive: true });
    window.addEventListener('pointerup', cancelPress);
    window.addEventListener('pointercancel', cancelPress);
    window.addEventListener('blur', cancelPress);
    main.addEventListener('contextmenu', event => {
        if (compact.matches && (press || heldRow) && event.target.closest('tr[data-id]')) event.preventDefault();
    });
    main.addEventListener('click', event => {
        const row = event.target.closest('tr[data-id]');
        if (!compact.matches || !row || event.target.closest('input, label')) return;
        if (heldRow !== row && !state.selected.length && !event.target.closest('[data-select-report]')) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        if (heldRow !== row) selectRow(row);
        heldRow = null;
    }, true);
    compact.addEventListener('change', () => {
        cancelPress();
        heldRow = null;
        if (main.classList.contains('staff-selecting')) clear();
        syncSelection();
    });
    const syncSelection = () => {
        const length = state.selected.length;
        const active = compact.matches && length > 0;
        count.textContent = `${length} dipilih`;
        bar.classList.toggle('is-visible', active);
        main.classList.toggle('staff-selecting', active);
    };
    Alpine.effect(syncSelection);
}

function enhanceSummaryStrip(main, Alpine) {
    if (document.body.dataset.staffPage !== 'dashboard' || document.body.dataset.staffPortal === 'walas') return;
    const strip = main.querySelector(':scope > section.grid');
    if (!strip) return;
    const state = Alpine.$data(main);
    const clear = button('Semua prioritas ×', () => { state.priorityFilter = ''; clear.hidden = true; }, 'staff-priority-chip staff-mobile-only');
    clear.hidden = true; strip.after(clear);
    strip.querySelectorAll('[data-priority]').forEach(card => {
        const apply = () => {
            state.priorityFilter = state.priorityFilter === card.dataset.priority ? '' : card.dataset.priority;
            if ('currentPage' in state) state.currentPage = 1;
            if ('statusTab' in state) state.statusTab = 0;
            if ('status' in state) state.status = 'belum_dibaca';
            state.selected = [];
            clear.hidden = !state.priorityFilter;
            clear.textContent = `${card.dataset.priority === 'danger' ? 'Darurat' : 'Tanpa update >3 hari'} ×`;
        };
        card.addEventListener('click', apply);
    });
    main.querySelectorAll('button').forEach(tab => {
        if (/statusTab\s*=|status\s*=/.test(tab.getAttribute('@click') || '')) {
            tab.parentElement.classList.add('staff-list-tabs');
            tab.parentElement.parentElement.classList.add('staff-list-tabs-shell');
        }
    });
}

function preserveListState(main, Alpine) {
    if (!/bkTable|kesiswaanTable|walasDashboard/.test(main.getAttribute('x-data') || '')) return;
    const fields = ['categoryFilter', 'roleFilter', 'urgencyFilter', 'contactFilter', 'timeFilter', 'query', 'status', 'statusTab', 'filters', 'dateFrom', 'dateTo', 'period', 'filter', 'priorityFilter'];
    const state = Alpine.$data(main);
    const saved = history.state?.staffList;
    if (saved?.path === location.pathname) {
        fields.forEach(key => { if (saved.values[key] !== undefined && key in state) state[key] = saved.values[key]; });
        [...main.querySelectorAll('select')].forEach((select, index) => { if (saved.selects[index] !== undefined) select.value = saved.selects[index]; });
        const order = main.querySelector('.report-order select');
        if (order?.value === 'priority' && !compact.matches) order.value = 'default';
        if (order && order.value !== 'default') state.sortReports(order.value);
        requestAnimationFrame(() => window.scrollTo(0, saved.scroll));
        main.dispatchEvent(new Event('change', { bubbles: true }));
    }
    document.addEventListener('click', event => {
        if (!event.target.closest('a[href]')) return;
        const values = {};
        fields.forEach(key => { if (key in state) values[key] = state[key]; });
        history.replaceState({ ...history.state, staffList: JSON.parse(JSON.stringify({ path: location.pathname, values, limit: Number(main.dataset.mobileLimit || 6), selects: [...main.querySelectorAll('select')].map(select => select.value), scroll: window.scrollY })) }, '');
    }, true);
}

function enhancePagination(main) {
    if (document.body.dataset.staffPortal === 'bk' && document.body.dataset.staffPage === 'dashboard') return;
    if (!['dashboard', 'archive', 'access-log'].includes(document.body.dataset.staffPage)) return;
    const rowSelector = '[data-preview-row], [data-report-row], [data-summary-card]';
    const rows = [...main.querySelectorAll(rowSelector)];
    if (!rows.length) return;
    let limit = history.state?.staffList?.limit || 6;
    const load = button('Muat lebih banyak', () => { limit += 6; update(); }, 'staff-load-more staff-mobile-only');
    const count = node('p', 'staff-mobile-count staff-mobile-only');
    main.append(count, load);
    main.querySelectorAll('[x-text]').forEach(element => {
        if ((element.getAttribute('x-text') || '').includes('visibleCount') && !element.closest('button')) {
            const paragraph = element.closest('p') || element.closest('.font-body-sm') || element;
            paragraph.classList.add('staff-desktop-only');
        }
    });
    main.querySelector('[aria-label="Filter Ringkasan"]')?.classList.add('staff-list-tabs');
    const update = () => {
        const visible = [...main.querySelectorAll(rowSelector)].filter(row => row.style.display !== 'none');
        rows.forEach(row => row.classList.remove('staff-extra-row'));
        if (compact.matches) visible.slice(limit).forEach(row => row.classList.add('staff-extra-row'));
        load.hidden = visible.length <= limit;
        count.hidden = visible.length === 0;
        count.textContent = `${Math.min(visible.length, limit)} dari ${visible.length} ditampilkan`;
        main.dataset.mobileLimit = String(limit);
    };
    let frame;
    const queue = () => { cancelAnimationFrame(frame); frame = requestAnimationFrame(update); };
    main.querySelector('.report-order select')?.addEventListener('change', queue);
    rows.forEach(row => new MutationObserver(queue).observe(row, { attributes: true, attributeFilter: ['style'] }));
    compact.addEventListener('change', update);
    main.querySelectorAll('select').forEach(select => {
        if (select.options[0]?.textContent.includes('/ halaman')) select.parentElement.classList.add('staff-desktop-only');
    });
    main.querySelectorAll('button').forEach(element => {
        if ((element.getAttribute('@click') || '').includes('Halaman data berikutnya')) element.classList.add('staff-desktop-only');
    });
    update();
}

function formAndNetworkStates(main) {
    const changed = new Set();
    const originals = new WeakMap();
    const fields = 'form input:not([type="hidden"]), form textarea, textarea, .bk-modal input:not([type="hidden"])';
    document.querySelectorAll(fields).forEach(input => originals.set(input, input.value));
    document.addEventListener('input', event => {
        const input = event.target;
        if (!originals.has(input)) return;
        if (input.value !== originals.get(input)) changed.add(input); else changed.delete(input);
        const error = document.getElementById(`${input.id}-mobile-error`);
        if (error && input.validity.valid) {
            input.setAttribute('aria-describedby', (input.getAttribute('aria-describedby') || '').split(' ').filter(id => id !== error.id).join(' '));
            error.remove(); input.removeAttribute('aria-invalid');
        }
    });
    document.addEventListener('click', event => {
        const link = event.target.closest('a[href]');
        if (!link || link.target === '_blank' || link.hasAttribute('download') || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
        const target = new URL(link.href, location.href);
        if (target.pathname === location.pathname && target.hash) return;
        if (compact.matches && target.origin === location.origin) document.body.classList.add('staff-navigating');
        if (['report', 'summary'].includes(document.body.dataset.staffPage) && document.referrer && new URL(document.referrer).href === target.href && history.length > 1) {
            event.preventDefault(); event.stopImmediatePropagation(); history.back();
        }
    }, true);
    let fieldNumber = 0;
    document.addEventListener('invalid', event => {
        const input = event.target;
        if (!input.id) {
            do { input.id = `staff-input-${++fieldNumber}`; }
            while (document.querySelectorAll(`#${input.id}`).length > 1);
        }
        let error = document.getElementById(`${input.id}-mobile-error`);
        if (!error) { error = node('p', 'staff-field-error'); error.id = `${input.id}-mobile-error`; error.setAttribute('aria-live', 'polite'); (input.closest('.relative') || input).after(error); }
        error.textContent = input.validationMessage;
        input.setAttribute('aria-invalid', 'true');
        input.setAttribute('aria-describedby', [...new Set([...(input.getAttribute('aria-describedby') || '').split(' ').filter(Boolean), error.id])].join(' '));
    }, true);
    const offline = node('div', 'staff-network-banner');
    offline.setAttribute('role', 'status'); offline.append(node('span', '', 'Koneksi terputus.'), button('Coba lagi', () => location.reload()));
    document.body.append(offline);
    const update = () => { offline.hidden = navigator.onLine; };
    window.addEventListener('online', update); window.addEventListener('offline', update); update();
    // The authenticated backend can emit this event after receiving a session-expired response.
    window.addEventListener('staff:session-expired', () => {
        const expired = sheet(document.body, 'Sesi berakhir');
        expired.content.append(node('p', '', 'Silakan masuk kembali untuk melanjutkan.'));
        const login = node('a', 'staff-primary', 'Masuk kembali');
        login.href = document.body.dataset.staffLogin;
        expired.content.append(login);
        expired.open();
    }, { once: true });
    window.addEventListener('pageshow', () => document.body.classList.remove('staff-navigating'));
}

export function setupStaffMobile(Alpine) {
    if (!document.body.dataset.staffPortal) return;
    const main = document.querySelector('#bk-content main');
    if (!main) return;
    const menu = document.getElementById('staff-more-menu');
    if (menu) {
        const open = wireSheet(menu);
        const trigger = document.querySelector('[data-staff-menu]');
        trigger.addEventListener('click', () => { trigger.setAttribute('aria-expanded', 'true'); open(); });
        menu.addEventListener('close', () => trigger.setAttribute('aria-expanded', 'false'));
    }
    enhanceTables(main);
    enhanceFilters(main, Alpine);
    enhanceSelection(main, Alpine);
    enhanceSummaryStrip(main, Alpine);
    enhancePagination(main);
    preserveListState(main, Alpine);
    formAndNetworkStates(main);
    const keyboard = () => {
        const editing = document.activeElement?.matches('input, textarea, select');
        document.body.classList.toggle('staff-keyboard-open', !!editing && (window.visualViewport?.height || innerHeight) < innerHeight * .8);
        document.body.classList.toggle('staff-reply-focused', document.activeElement?.id === 'counselorReply');
        document.documentElement.style.setProperty('--staff-viewport-height', `${window.visualViewport?.height || innerHeight}px`);
        document.documentElement.style.setProperty('--staff-keyboard-inset', `${Math.max(0, innerHeight - (window.visualViewport?.height || innerHeight) - (window.visualViewport?.offsetTop || 0))}px`);
    };
    window.visualViewport?.addEventListener('resize', keyboard);
    document.addEventListener('focusout', keyboard);
    document.addEventListener('focusin', keyboard);
    keyboard();
}
