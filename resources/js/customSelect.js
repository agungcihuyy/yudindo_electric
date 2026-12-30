/**
 * Yudindo Elektrik — Unified Custom Select Dropdown System
 *
 * Progressively enhances native <select> elements into animated, accessible,
 * portal-mounted Yudindo dropdowns that never clip inside overflow-x-auto
 * tables or modals, work seamlessly in Light & Dark mode, and stay 100% synced
 * with Alpine.js (x-model, :value, @change, <template x-for>, i18n text).
 */

const ENHANCED_ATTR = 'data-yudindo-select-enhanced';
const OPT_OUT_ATTR = 'data-native-select';
const SEARCH_THRESHOLD = 10;

const instances = new WeakMap();
const scheduledSyncs = new Set();

let portalEl = null;
let activeInstance = null;
let initialized = false;
let prototypesPatched = false;
let syncFrame = null;

const STATUS_DOT_MAP = new Map([
    ['lunas (midtrans)', 'emerald'],
    ['diterima', 'teal'],
    ['terkirim', 'emerald'],
    ['completed', 'emerald'],
    ['selesai', 'emerald'],
    ['menunggu acc', 'amber'],
    ['menunggu pembayaran', 'amber'],
    ['pending', 'amber'],
    ['in review', 'sky'],
    ['proses instalasi', 'sky'],
    ['dikirim', 'sky'],
    ['ditolak', 'rose'],
    ['dibatalkan', 'rose'],
    ['rejected', 'rose'],
    ['tinggi', 'rose'],
    ['sedang', 'amber'],
    ['normal', 'teal'],
]);

function isEnglish() {
    return document.documentElement.getAttribute('lang') === 'en';
}

function getStatusTone(value) {
    if (! value) {
        return null;
    }

    return STATUS_DOT_MAP.get(String(value).trim().toLowerCase()) ?? null;
}

function ensurePortal() {
    if (portalEl && document.body.contains(portalEl)) {
        return portalEl;
    }

    portalEl = document.createElement('div');
    portalEl.className = 'yudindo-select-portal';
    portalEl.setAttribute('data-yudindo-select-portal', 'true');
    document.body.appendChild(portalEl);

    return portalEl;
}

function scheduleSync(select) {
    if (! select || ! instances.has(select)) {
        return;
    }

    scheduledSyncs.add(select);

    if (syncFrame !== null) {
        return;
    }

    syncFrame = window.requestAnimationFrame(() => {
        syncFrame = null;
        const batch = Array.from(scheduledSyncs);
        scheduledSyncs.clear();

        for (const el of batch) {
            const inst = instances.get(el);
            if (inst) {
                inst.sync();
            }
        }
    });
}

function patchSelectPrototypes() {
    if (prototypesPatched) {
        return;
    }
    prototypesPatched = true;

    const selectValueDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
    if (selectValueDesc && selectValueDesc.set && selectValueDesc.get) {
        Object.defineProperty(HTMLSelectElement.prototype, 'value', {
            configurable: true,
            enumerable: true,
            get() {
                return selectValueDesc.get.call(this);
            },
            set(nextVal) {
                selectValueDesc.set.call(this, nextVal);
                if (instances.has(this)) {
                    scheduleSync(this);
                }
            },
        });
    }

    const selectIndexDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'selectedIndex');
    if (selectIndexDesc && selectIndexDesc.set && selectIndexDesc.get) {
        Object.defineProperty(HTMLSelectElement.prototype, 'selectedIndex', {
            configurable: true,
            enumerable: true,
            get() {
                return selectIndexDesc.get.call(this);
            },
            set(nextIdx) {
                selectIndexDesc.set.call(this, nextIdx);
                if (instances.has(this)) {
                    scheduleSync(this);
                }
            },
        });
    }

    const optionSelectedDesc = Object.getOwnPropertyDescriptor(HTMLOptionElement.prototype, 'selected');
    if (optionSelectedDesc && optionSelectedDesc.set && optionSelectedDesc.get) {
        Object.defineProperty(HTMLOptionElement.prototype, 'selected', {
            configurable: true,
            enumerable: true,
            get() {
                return optionSelectedDesc.get.call(this);
            },
            set(nextSelected) {
                optionSelectedDesc.set.call(this, nextSelected);
                const parent = this.parentElement;
                if (parent && parent.tagName === 'SELECT' && instances.has(parent)) {
                    scheduleSync(parent);
                }
            },
        });
    }
}

function createChevronSvg() {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2.25');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    svg.setAttribute('aria-hidden', 'true');
    svg.classList.add('yudindo-select-chevron');

    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    path.setAttribute('d', 'm6 9 6 6 6-6');
    svg.appendChild(path);

    return svg;
}

function createCheckSvg() {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2.6');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    svg.setAttribute('aria-hidden', 'true');
    svg.classList.add('yudindo-select-check');

    const poly = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
    poly.setAttribute('points', '20 6 9 17 4 12');
    svg.appendChild(poly);

    return svg;
}

function createSearchSvg() {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    svg.setAttribute('aria-hidden', 'true');
    svg.classList.add('yudindo-select-search-icon');

    const circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
    circle.setAttribute('cx', '11');
    circle.setAttribute('cy', '11');
    circle.setAttribute('r', '8');
    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    path.setAttribute('d', 'm21 21-4.3-4.3');
    svg.append(circle, path);

    return svg;
}

function extractHostLayoutClasses(select) {
    const hostClasses = [];
    const tokens = (select.getAttribute('class') || '').split(/\s+/).filter(Boolean);

    for (const token of tokens) {
        if (
            token === 'w-full' ||
            token === 'flex-1' ||
            token === 'shrink-0' ||
            /^(mt|mb|ml|mr|mx|my|min-w|max-w|sm:w|md:w|lg:w)-/.test(token)
        ) {
            hostClasses.push(token);
        }
    }

    return hostClasses;
}

function detectTriggerVariant(select) {
    const classStr = select.getAttribute('class') || '';
    const variants = [];

    if (classStr.includes('rounded-full')) {
        variants.push('yudindo-select-trigger--pill');
    } else if (classStr.includes('rounded-lg') && ! classStr.includes('rounded-xl')) {
        variants.push('yudindo-select-trigger--rounded-lg');
    }

    if (classStr.includes('min-h-[48px]') || classStr.includes('py-3') || classStr.includes('py-2.5')) {
        variants.push('yudindo-select-trigger--lg');
    } else if (classStr.includes('text-[11px]') || /\bpy-1\b/.test(classStr)) {
        variants.push('yudindo-select-trigger--sm');
    } else {
        variants.push('yudindo-select-trigger--md');
    }

    if (classStr.includes('w-full')) {
        variants.push('yudindo-select-trigger--full');
    }

    return variants;
}

class CustomSelectInstance {
    constructor(select) {
        this.select = select;
        this.isOpen = false;
        this.highlightedIndex = -1;
        this.searchQuery = '';
        this.typeaheadBuffer = '';
        this.typeaheadTimer = null;
        this.menuEl = null;
        this.searchInputEl = null;
        this.optionsWrapEl = null;
        this.visibleOptions = [];

        this.buildDom();
        this.bindEvents();
        this.sync();
    }

    buildDom() {
        const host = document.createElement('div');
        host.className = 'yudindo-select-host';

        const layoutClasses = extractHostLayoutClasses(this.select);
        if (layoutClasses.length > 0) {
            host.classList.add(...layoutClasses);
        }

        const parent = this.select.parentNode;
        if (parent) {
            parent.insertBefore(host, this.select);
        }

        host.appendChild(this.select);

        this.select.setAttribute(ENHANCED_ATTR, 'true');
        this.select.setAttribute('tabindex', '-1');
        this.select.setAttribute('aria-hidden', 'true');
        this.select.classList.add('yudindo-select-native');

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = ['yudindo-select-trigger', ...detectTriggerVariant(this.select)].join(' ');
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const ariaLabel = this.select.getAttribute('aria-label');
        if (ariaLabel) {
            trigger.setAttribute('aria-label', ariaLabel);
        } else if (this.select.id) {
            const label = document.querySelector(`label[for="${CSS.escape(this.select.id)}"]`);
            if (label) {
                if (! label.id) {
                    label.id = `${this.select.id}-label`;
                }
                trigger.setAttribute('aria-labelledby', label.id);
            }
        }

        const valueWrap = document.createElement('span');
        valueWrap.className = 'yudindo-select-value-wrap';

        const dot = document.createElement('span');
        dot.className = 'yudindo-select-dot';
        dot.hidden = true;
        dot.setAttribute('aria-hidden', 'true');

        const labelSpan = document.createElement('span');
        labelSpan.className = 'yudindo-select-label';

        valueWrap.append(dot, labelSpan);
        trigger.append(valueWrap, createChevronSvg());
        host.appendChild(trigger);

        this.host = host;
        this.trigger = trigger;
        this.dotEl = dot;
        this.labelEl = labelSpan;
    }

    bindEvents() {
        this.onTriggerClick = (event) => {
            event.preventDefault();
            if (this.select.disabled) {
                return;
            }
            if (this.isOpen) {
                this.close(false);
            } else {
                this.open();
            }
        };

        this.onTriggerKeyDown = (event) => {
            if (this.select.disabled) {
                return;
            }

            if (! this.isOpen) {
                if (event.key === 'Enter' || event.key === ' ' || event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    event.stopPropagation();
                    this.open();
                    return;
                }

                if (event.key.length === 1 && ! event.ctrlKey && ! event.metaKey && ! event.altKey) {
                    this.handleTypeahead(event.key);
                }
                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                event.stopPropagation();
                this.moveHighlight(1);
                return;
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();
                event.stopPropagation();
                this.moveHighlight(-1);
                return;
            }

            if (event.key === 'Home') {
                event.preventDefault();
                event.stopPropagation();
                const firstEnabled = this.visibleOptions.findIndex((opt) => ! opt.disabled);
                if (firstEnabled >= 0) {
                    this.setHighlightedIndex(firstEnabled);
                    this.scrollHighlightedIntoView('nearest');
                }
                return;
            }

            if (event.key === 'End') {
                event.preventDefault();
                event.stopPropagation();
                for (let i = this.visibleOptions.length - 1; i >= 0; i -= 1) {
                    if (! this.visibleOptions[i].disabled) {
                        this.setHighlightedIndex(i);
                        this.scrollHighlightedIntoView('nearest');
                        break;
                    }
                }
                return;
            }

            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                event.stopPropagation();
                const opt = this.visibleOptions[this.highlightedIndex];
                if (opt && ! opt.disabled) {
                    this.selectValue(opt.value);
                } else {
                    this.close(true);
                }
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                this.close(true);
            }
        };

        this.onNativeChange = () => {
            scheduleSync(this.select);
        };

        this.onNativeClick = () => {
            // Triggered when a user clicks an associated <label for="id">
            if (this.select.disabled) {
                return;
            }
            this.trigger.focus();
            if (! this.isOpen) {
                this.open();
            }
        };

        this.onNativeFocus = () => {
            if (! this.select.disabled) {
                this.trigger.focus();
            }
        };

        this.trigger.addEventListener('click', this.onTriggerClick);
        this.trigger.addEventListener('keydown', this.onTriggerKeyDown);
        this.select.addEventListener('change', this.onNativeChange);
        this.select.addEventListener('input', this.onNativeChange);
        this.select.addEventListener('click', this.onNativeClick);
        this.select.addEventListener('focus', this.onNativeFocus);

        this.observer = new MutationObserver(() => {
            scheduleSync(this.select);
        });

        this.observer.observe(this.select, {
            childList: true,
            subtree: true,
            characterData: true,
            attributes: true,
            attributeFilter: ['disabled', 'selected', 'value'],
        });
    }

    getOptionsData() {
        return Array.from(this.select.options).map((option, index) => ({
            index,
            value: option.value,
            label: (option.textContent || option.label || option.value || '').trim(),
            disabled: option.disabled,
            selected: option.selected,
            tone: getStatusTone(option.value),
        }));
    }

    getSelectedOption(options) {
        const currentValue = this.select.value;
        const byValue = options.find((opt) => opt.value === currentValue);
        if (byValue) {
            return byValue;
        }
        const bySelected = options.find((opt) => opt.selected);
        if (bySelected) {
            return bySelected;
        }
        return options[0] ?? null;
    }

    sync() {
        if (! document.body.contains(this.select)) {
            this.destroy();
            return;
        }

        const options = this.getOptionsData();
        const selected = this.getSelectedOption(options);

        this.trigger.disabled = this.select.disabled;
        this.trigger.classList.toggle('is-disabled', this.select.disabled);

        if (selected) {
            this.labelEl.textContent = selected.label;
            this.labelEl.classList.remove('is-placeholder');

            if (selected.tone) {
                this.dotEl.hidden = false;
                this.dotEl.setAttribute('data-tone', selected.tone);
            } else {
                this.dotEl.hidden = true;
                this.dotEl.removeAttribute('data-tone');
            }
        } else {
            this.labelEl.textContent = isEnglish() ? 'Select option...' : 'Pilih opsi...';
            this.labelEl.classList.add('is-placeholder');
            this.dotEl.hidden = true;
        }

        if (this.isOpen) {
            this.renderOptions();
            this.positionMenu();
        }
    }

    open() {
        if (activeInstance && activeInstance !== this) {
            activeInstance.close(false);
        }

        const options = this.getOptionsData();
        if (options.length === 0) {
            return;
        }

        this.isOpen = true;
        this.searchQuery = '';
        activeInstance = this;

        this.trigger.setAttribute('aria-expanded', 'true');
        this.trigger.classList.add('is-open');

        this.buildMenu(options.length >= SEARCH_THRESHOLD);
        this.renderOptions();
        this.positionMenu();

        window.requestAnimationFrame(() => {
            if (this.menuEl) {
                this.menuEl.classList.add('is-visible');
            }
            if (this.searchInputEl && window.matchMedia('(pointer: fine)').matches) {
                this.searchInputEl.focus({ preventScroll: true });
            }
            this.scrollHighlightedIntoView('nearest');
        });
    }

    buildMenu(withSearch) {
        const portal = ensurePortal();
        if (this.menuEl) {
            this.menuEl.remove();
        }

        const menu = document.createElement('div');
        menu.className = 'yudindo-select-menu';
        menu.setAttribute('role', 'listbox');

        const ariaLabel = this.trigger.getAttribute('aria-label');
        if (ariaLabel) {
            menu.setAttribute('aria-label', ariaLabel);
        }

        if (withSearch) {
            const searchBar = document.createElement('div');
            searchBar.className = 'yudindo-select-search-bar';

            const searchWrap = document.createElement('div');
            searchWrap.className = 'yudindo-select-search-wrap';

            const input = document.createElement('input');
            input.type = 'text';
            input.className = 'yudindo-select-search-input';
            input.placeholder = isEnglish() ? 'Search options...' : 'Cari pilihan...';
            input.setAttribute('autocomplete', 'off');
            input.setAttribute('aria-label', input.placeholder);

            input.addEventListener('input', (event) => {
                this.searchQuery = event.target.value;
                this.highlightedIndex = 0;
                this.renderOptions();
                this.positionMenu();
            });

            input.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    this.moveHighlight(1);
                } else if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    this.moveHighlight(-1);
                } else if (event.key === 'Enter') {
                    event.preventDefault();
                    const opt = this.visibleOptions[this.highlightedIndex] ?? this.visibleOptions[0];
                    if (opt && ! opt.disabled) {
                        this.selectValue(opt.value);
                    }
                } else if (event.key === 'Escape') {
                    event.preventDefault();
                    this.close(true);
                }
            });

            searchWrap.append(createSearchSvg(), input);
            searchBar.appendChild(searchWrap);
            menu.appendChild(searchBar);
            this.searchInputEl = input;
        } else {
            this.searchInputEl = null;
        }

        const list = document.createElement('div');
        list.className = 'yudindo-select-list';
        list.setAttribute('data-lenis-prevent', '');
        list.addEventListener('wheel', (event) => {
            event.stopPropagation();
        }, { passive: true });
        list.addEventListener('touchmove', (event) => {
            event.stopPropagation();
        }, { passive: true });

        menu.appendChild(list);
        portal.appendChild(menu);

        this.menuEl = menu;
        this.optionsWrapEl = list;
    }

    renderOptions() {
        if (! this.optionsWrapEl) {
            return;
        }

        const allOptions = this.getOptionsData();
        const selected = this.getSelectedOption(allOptions);
        const query = this.searchQuery.trim().toLowerCase();

        const filtered = query === ''
            ? allOptions
            : allOptions.filter((opt) => opt.label.toLowerCase().includes(query) || opt.value.toLowerCase().includes(query));

        this.visibleOptions = filtered;

        if (this.highlightedIndex < 0 || this.highlightedIndex >= filtered.length) {
            const selectedIdx = selected ? filtered.findIndex((opt) => opt.value === selected.value) : -1;
            this.highlightedIndex = selectedIdx >= 0 ? selectedIdx : 0;
        }

        const fragment = document.createDocumentFragment();

        if (filtered.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'yudindo-select-empty';
            empty.textContent = isEnglish() ? 'No matching options' : 'Pilihan tidak ditemukan';
            fragment.appendChild(empty);
        } else {
            filtered.forEach((opt, idx) => {
                const isSelected = selected ? opt.value === selected.value : false;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('role', 'option');
                btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                btn.className = 'yudindo-select-option';
                btn.dataset.optionIndex = String(idx);

                if (isSelected) {
                    btn.classList.add('is-selected');
                }
                if (idx === this.highlightedIndex) {
                    btn.classList.add('is-highlighted');
                }
                if (opt.disabled) {
                    btn.disabled = true;
                    btn.classList.add('is-disabled');
                }

                const content = document.createElement('span');
                content.className = 'yudindo-select-option-main';

                if (opt.tone) {
                    const dot = document.createElement('span');
                    dot.className = 'yudindo-select-dot';
                    dot.setAttribute('data-tone', opt.tone);
                    dot.setAttribute('aria-hidden', 'true');
                    content.appendChild(dot);
                }

                const text = document.createElement('span');
                text.className = 'yudindo-select-option-text';
                text.textContent = opt.label;
                content.appendChild(text);

                btn.appendChild(content);

                if (isSelected) {
                    btn.appendChild(createCheckSvg());
                }

                btn.addEventListener('mouseenter', () => {
                    if (! opt.disabled) {
                        this.setHighlightedIndex(idx);
                    }
                });

                btn.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    if (! opt.disabled) {
                        this.selectValue(opt.value);
                    }
                });

                fragment.appendChild(btn);
            });
        }

        this.optionsWrapEl.replaceChildren(fragment);
    }

    setHighlightedIndex(nextIndex) {
        if (! this.optionsWrapEl) {
            return;
        }
        this.highlightedIndex = nextIndex;
        const buttons = this.optionsWrapEl.querySelectorAll('.yudindo-select-option');
        buttons.forEach((btn, idx) => {
            btn.classList.toggle('is-highlighted', idx === nextIndex);
        });
    }

    moveHighlight(delta) {
        const count = this.visibleOptions.length;
        if (count === 0) {
            return;
        }

        let next = this.highlightedIndex;
        for (let step = 0; step < count; step += 1) {
            next = (next + delta + count) % count;
            if (! this.visibleOptions[next].disabled) {
                this.setHighlightedIndex(next);
                this.scrollHighlightedIntoView('nearest');
                return;
            }
        }
    }

    scrollHighlightedIntoView(block = 'nearest') {
        if (! this.optionsWrapEl) {
            return;
        }
        const activeBtn = this.optionsWrapEl.querySelector(`.yudindo-select-option[data-option-index="${this.highlightedIndex}"]`);
        if (activeBtn && typeof activeBtn.scrollIntoView === 'function') {
            activeBtn.scrollIntoView({ block });
        }
    }

    handleTypeahead(char) {
        const options = this.getOptionsData();
        if (options.length === 0) {
            return;
        }

        this.typeaheadBuffer += char.toLowerCase();
        window.clearTimeout(this.typeaheadTimer);
        this.typeaheadTimer = window.setTimeout(() => {
            this.typeaheadBuffer = '';
        }, 600);

        const match = options.find((opt) => ! opt.disabled && opt.label.toLowerCase().startsWith(this.typeaheadBuffer));
        if (match) {
            this.selectValue(match.value, false);
        }
    }

    selectValue(value, shouldClose = true) {
        const changed = this.select.value !== value;

        Array.from(this.select.options).forEach((option) => {
            option.selected = option.value === value;
        });
        this.select.value = value;

        if (changed) {
            this.select.dispatchEvent(new Event('input', { bubbles: true }));
            this.select.dispatchEvent(new Event('change', { bubbles: true }));
        }

        this.sync();

        if (shouldClose) {
            this.close(true);
        }
    }

    positionMenu() {
        if (! this.menuEl || ! this.isOpen) {
            return;
        }

        const rect = this.trigger.getBoundingClientRect();

        // Close if trigger was hidden (e.g., modal/tab closed)
        if (rect.width === 0 && rect.height === 0) {
            this.close(false);
            return;
        }

        const viewportW = window.innerWidth;
        const viewportH = window.innerHeight;
        const margin = 8;
        const gap = 6;

        const minWidth = Math.max(rect.width, 168);
        const maxWidth = Math.min(340, viewportW - margin * 2);
        const targetWidth = Math.min(Math.max(minWidth, rect.width), maxWidth);

        this.menuEl.style.minWidth = `${Math.round(targetWidth)}px`;
        this.menuEl.style.maxWidth = `${Math.round(maxWidth)}px`;

        const menuRect = this.menuEl.getBoundingClientRect();
        const menuHeight = Math.min(menuRect.height || 260, 320);

        const spaceBelow = viewportH - rect.bottom - margin;
        const spaceAbove = rect.top - margin;
        const openUpward = spaceBelow < Math.min(menuHeight, 220) && spaceAbove > spaceBelow;

        let top;
        if (openUpward) {
            top = Math.max(margin, rect.top - gap - menuRect.height);
            this.menuEl.dataset.placement = 'top';
        } else {
            top = Math.min(viewportH - margin - menuRect.height, rect.bottom + gap);
            this.menuEl.dataset.placement = 'bottom';
        }

        let left = rect.left;
        const actualWidth = Math.max(menuRect.width, targetWidth);
        if (left + actualWidth > viewportW - margin) {
            left = rect.right - actualWidth;
        }
        left = Math.max(margin, Math.min(left, viewportW - margin - actualWidth));

        this.menuEl.style.left = `${Math.round(left)}px`;
        this.menuEl.style.top = `${Math.round(top)}px`;
    }

    close(returnFocus = false) {
        if (! this.isOpen) {
            return;
        }

        this.isOpen = false;
        if (activeInstance === this) {
            activeInstance = null;
        }

        this.trigger.setAttribute('aria-expanded', 'false');
        this.trigger.classList.remove('is-open');

        if (this.menuEl) {
            const closingMenu = this.menuEl;
            this.menuEl = null;
            this.optionsWrapEl = null;
            this.searchInputEl = null;
            closingMenu.classList.remove('is-visible');
            window.setTimeout(() => {
                closingMenu.remove();
            }, 150);
        }

        if (returnFocus && document.body.contains(this.trigger)) {
            this.trigger.focus({ preventScroll: true });
        }
    }

    destroy() {
        this.close(false);
        this.observer?.disconnect();
        this.trigger.removeEventListener('click', this.onTriggerClick);
        this.trigger.removeEventListener('keydown', this.onTriggerKeyDown);
        this.select.removeEventListener('change', this.onNativeChange);
        this.select.removeEventListener('input', this.onNativeChange);
        this.select.removeEventListener('click', this.onNativeClick);
        this.select.removeEventListener('focus', this.onNativeFocus);
        instances.delete(this.select);
    }
}

export function enhanceSelect(select) {
    if (! (select instanceof HTMLSelectElement)) {
        return null;
    }

    if (
        select.multiple ||
        (select.size && select.size > 1) ||
        select.hasAttribute(OPT_OUT_ATTR) ||
        instances.has(select)
    ) {
        return instances.get(select) ?? null;
    }

    // Never enhance inside templates or detached fragments
    if (! document.body.contains(select)) {
        return null;
    }

    const instance = new CustomSelectInstance(select);
    instances.set(select, instance);
    queueMicrotask(() => scheduleSync(select));

    return instance;
}

export function enhanceAllSelects(root = document) {
    if (! root || typeof root.querySelectorAll !== 'function') {
        return;
    }

    const selects = root.querySelectorAll(`select:not([${ENHANCED_ATTR}]):not([${OPT_OUT_ATTR}])`);
    selects.forEach((select) => enhanceSelect(select));
}

export function syncAllCustomSelects() {
    document.querySelectorAll(`select[${ENHANCED_ATTR}]`).forEach((select) => {
        scheduleSync(select);
    });
}

function bindGlobalListeners() {
    document.addEventListener('pointerdown', (event) => {
        if (! activeInstance) {
            return;
        }
        const target = event.target;
        if (
            activeInstance.trigger.contains(target) ||
            (activeInstance.menuEl && activeInstance.menuEl.contains(target))
        ) {
            return;
        }
        activeInstance.close(false);
    }, true);

    document.addEventListener('keydown', (event) => {
        if (! activeInstance) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            activeInstance.close(true);
            return;
        }

        if (event.key === 'Tab') {
            activeInstance.close(false);
            return;
        }

        // When menu is open without search input focused, handle arrow/enter/home/end globally
        if (document.activeElement !== activeInstance.searchInputEl) {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                activeInstance.moveHighlight(1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                activeInstance.moveHighlight(-1);
            } else if (event.key === 'Home') {
                event.preventDefault();
                const firstEnabled = activeInstance.visibleOptions.findIndex((opt) => ! opt.disabled);
                if (firstEnabled >= 0) {
                    activeInstance.setHighlightedIndex(firstEnabled);
                    activeInstance.scrollHighlightedIntoView('nearest');
                }
            } else if (event.key === 'End') {
                event.preventDefault();
                for (let i = activeInstance.visibleOptions.length - 1; i >= 0; i -= 1) {
                    if (! activeInstance.visibleOptions[i].disabled) {
                        activeInstance.setHighlightedIndex(i);
                        activeInstance.scrollHighlightedIntoView('nearest');
                        break;
                    }
                }
            } else if (event.key === 'Enter' && document.activeElement !== activeInstance.trigger) {
                event.preventDefault();
                const opt = activeInstance.visibleOptions[activeInstance.highlightedIndex];
                if (opt && ! opt.disabled) {
                    activeInstance.selectValue(opt.value);
                }
            }
        }
    });

    const handleViewportShift = (event) => {
        if (! activeInstance) {
            return;
        }
        // Ignore scrolls originating inside the dropdown menu itself
        if (event && event.target && activeInstance.menuEl && activeInstance.menuEl.contains(event.target)) {
            return;
        }
        const rect = activeInstance.trigger.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > window.innerHeight || rect.width === 0) {
            activeInstance.close(false);
        } else {
            activeInstance.positionMenu();
        }
    };

    window.addEventListener('resize', handleViewportShift, { passive: true });
    window.addEventListener('scroll', handleViewportShift, { capture: true, passive: true });

    window.addEventListener('yudindo:prefs-changed', () => {
        window.requestAnimationFrame(() => syncAllCustomSelects());
    });

    const domObserver = new MutationObserver((mutations) => {
        let shouldScan = false;
        for (const mutation of mutations) {
            if (mutation.type !== 'childList' || mutation.addedNodes.length === 0) {
                continue;
            }
            for (const node of mutation.addedNodes) {
                if (node.nodeType !== Node.ELEMENT_NODE) {
                    continue;
                }
                if (node.tagName === 'SELECT') {
                    enhanceSelect(node);
                } else if (node.querySelector && node.querySelector('select')) {
                    shouldScan = true;
                }
            }
        }
        if (shouldScan) {
            enhanceAllSelects(document);
        }
    });

    domObserver.observe(document.body, {
        childList: true,
        subtree: true,
    });
}

export function initCustomSelects() {
    if (initialized) {
        enhanceAllSelects(document);
        syncAllCustomSelects();
        return;
    }

    initialized = true;
    patchSelectPrototypes();

    const start = () => {
        enhanceAllSelects(document);
        bindGlobalListeners();
        // Extra sync after Alpine completes initial x-model / x-for hydration
        window.setTimeout(() => {
            enhanceAllSelects(document);
            syncAllCustomSelects();
        }, 60);
        window.setTimeout(() => {
            syncAllCustomSelects();
        }, 280);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
}

window.yudindoCustomSelects = {
    enhance: enhanceSelect,
    enhanceAll: enhanceAllSelects,
    syncAll: syncAllCustomSelects,
};
