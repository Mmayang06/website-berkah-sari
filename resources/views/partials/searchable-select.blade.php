@once
<style>
    .ss-wrapper {
        position: relative;
        width: 100%;
    }
    .ss-native-hidden {
        position: absolute !important;
        left: 0;
        bottom: 0;
        width: 100% !important;
        height: 1px !important;
        opacity: 0 !important;
        pointer-events: none !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
    }
    .ss-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        width: 100%;
        text-align: left;
        cursor: pointer;
        user-select: none;
        background-image: none !important;
        padding-right: 0.9rem !important;
    }
    .ss-trigger.is-placeholder .ss-trigger-text {
        color: #8c9b93;
    }
    .ss-trigger-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .ss-trigger-arrow {
        color: #5f7167;
        font-size: 0.78rem;
        transition: transform 0.15s ease;
        flex-shrink: 0;
    }
    .ss-wrapper.is-open .ss-trigger {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(52, 142, 56, 0.12);
    }
    .ss-wrapper.is-open .ss-trigger-arrow {
        transform: rotate(180deg);
    }
    .ss-dropdown {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 1095;
        background: #ffffff;
        border: 1px solid rgba(15, 66, 41, 0.18);
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(15, 66, 41, 0.14);
        display: none;
        overflow: hidden;
    }
    .ss-wrapper.is-open .ss-dropdown {
        display: block;
    }
    .ss-search-box {
        position: relative;
        padding: 8px 10px;
        background: #f8faf9;
        border-bottom: 1px solid rgba(15, 66, 41, 0.1);
    }
    .ss-search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #6C7E75;
        font-size: 0.82rem;
        pointer-events: none;
    }
    .ss-search-input {
        width: 100%;
        padding: 6px 10px 6px 28px;
        font-size: 0.85rem;
        color: var(--dark);
        background: #ffffff;
        border: 1px solid rgba(15, 66, 41, 0.16);
        border-radius: 6px;
        outline: none;
    }
    .ss-search-input:focus {
        border-color: var(--primary);
    }
    .ss-options {
        max-height: 230px;
        overflow-y: auto;
        padding: 4px 0;
    }
    .ss-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 14px;
        font-size: 0.86rem;
        color: var(--dark);
        cursor: pointer;
        transition: background 0.12s ease;
    }
    .ss-option:hover,
    .ss-option.is-focused {
        background: #eef8ef;
    }
    .ss-option.is-selected {
        background: #e8f5e9;
        font-weight: 600;
        color: var(--dark);
    }
    .ss-option.is-empty-opt {
        color: #6C7E75;
    }
    .ss-no-result {
        padding: 12px 14px;
        font-size: 0.83rem;
        color: #6C7E75;
        text-align: center;
    }
</style>

<script>
    window.initSearchableSelect = function (selectEl, searchPlaceholder, emptyMessage) {
        if (!selectEl || selectEl.dataset.ssInitialized === '1') return;
        selectEl.dataset.ssInitialized = '1';

        var wrapper = document.createElement('div');
        wrapper.className = 'ss-wrapper';
        selectEl.parentNode.insertBefore(wrapper, selectEl);
        wrapper.appendChild(selectEl);

        selectEl.classList.add('ss-native-hidden');
        selectEl.tabIndex = -1;

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'form-select-custom ss-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        var triggerText = document.createElement('span');
        triggerText.className = 'ss-trigger-text';
        var triggerArrow = document.createElement('i');
        triggerArrow.className = 'fas fa-chevron-down ss-trigger-arrow';

        trigger.appendChild(triggerText);
        trigger.appendChild(triggerArrow);
        wrapper.appendChild(trigger);

        var dropdown = document.createElement('div');
        dropdown.className = 'ss-dropdown';
        dropdown.innerHTML =
            '<div class="ss-search-box">' +
                '<i class="bi bi-search ss-search-icon"></i>' +
                '<input type="text" class="ss-search-input" autocomplete="off" placeholder="' + (searchPlaceholder || 'Cari pilihan...') + '">' +
            '</div>' +
            '<div class="ss-options" role="listbox"></div>';
        wrapper.appendChild(dropdown);

        var searchInput = dropdown.querySelector('.ss-search-input');
        var optionsBox = dropdown.querySelector('.ss-options');
        var focusedIndex = -1;

        function syncTrigger() {
            var opt = selectEl.options[selectEl.selectedIndex];
            var text = opt ? opt.text.trim() : '';
            var val = opt ? opt.value : '';
            triggerText.textContent = text;
            trigger.classList.toggle('is-placeholder', val === '');
        }

        function renderOptions(query) {
            var q = (query || '').trim().toLowerCase();
            optionsBox.innerHTML = '';
            focusedIndex = -1;
            var visibleCount = 0;

            Array.prototype.forEach.call(selectEl.options, function (opt) {
                if (opt.disabled) return;
                var label = opt.text.trim();
                if (q !== '' && opt.value !== '' && label.toLowerCase().indexOf(q) === -1) {
                    return;
                }
                if (q !== '' && opt.value === '') {
                    return;
                }

                var item = document.createElement('div');
                item.className = 'ss-option';
                if (opt.value === '') item.classList.add('is-empty-opt');
                if (opt.value === selectEl.value) item.classList.add('is-selected');
                item.dataset.value = opt.value;
                item.setAttribute('role', 'option');

                var span = document.createElement('span');
                span.textContent = label;
                item.appendChild(span);

                if (opt.value === selectEl.value && opt.value !== '') {
                    var check = document.createElement('i');
                    check.className = 'fas fa-check text-success';
                    check.style.fontSize = '0.75rem';
                    item.appendChild(check);
                }

                item.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    selectOption(opt.value);
                });

                optionsBox.appendChild(item);
                visibleCount++;
            });

            if (visibleCount === 0) {
                var emptyDiv = document.createElement('div');
                emptyDiv.className = 'ss-no-result';
                emptyDiv.textContent = emptyMessage || 'Data tidak ditemukan.';
                optionsBox.appendChild(emptyDiv);
            }
        }

        function selectOption(val) {
            selectEl.value = val;
            syncTrigger();
            closeDropdown();
            selectEl.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function openDropdown() {
            document.querySelectorAll('.ss-wrapper.is-open').forEach(function (other) {
                if (other !== wrapper) {
                    other.classList.remove('is-open');
                    var otherBtn = other.querySelector('.ss-trigger');
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                }
            });
            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            searchInput.value = '';
            renderOptions('');
            setTimeout(function () {
                searchInput.focus();
            }, 10);
        }

        function closeDropdown() {
            wrapper.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
        }

        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (wrapper.classList.contains('is-open')) {
                closeDropdown();
            } else {
                openDropdown();
            }
        });

        searchInput.addEventListener('input', function () {
            renderOptions(this.value);
        });

        searchInput.addEventListener('keydown', function (e) {
            var items = optionsBox.querySelectorAll('.ss-option');
            if (e.key === 'Escape') {
                e.preventDefault();
                closeDropdown();
                trigger.focus();
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (items.length > 0) {
                    focusedIndex = Math.min(focusedIndex + 1, items.length - 1);
                    items.forEach(function (el, idx) { el.classList.toggle('is-focused', idx === focusedIndex); });
                    items[focusedIndex].scrollIntoView({ block: 'nearest' });
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (items.length > 0) {
                    focusedIndex = Math.max(focusedIndex - 1, 0);
                    items.forEach(function (el, idx) { el.classList.toggle('is-focused', idx === focusedIndex); });
                    items[focusedIndex].scrollIntoView({ block: 'nearest' });
                }
            } else if (e.key === 'Enter') {
                e.preventDefault();
                var target = focusedIndex >= 0 ? items[focusedIndex] : items[0];
                if (target) {
                    selectOption(target.dataset.value);
                    trigger.focus();
                }
            }
        });

        dropdown.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        document.addEventListener('click', function (e) {
            if (!wrapper.contains(e.target)) {
                closeDropdown();
            }
        });

        if (selectEl.id) {
            var labelEl = document.querySelector('label[for="' + selectEl.id + '"]');
            if (labelEl) {
                labelEl.addEventListener('click', function (e) {
                    e.preventDefault();
                    openDropdown();
                });
            }
        }

        selectEl.addEventListener('change', syncTrigger);
        syncTrigger();
    };
</script>
@endonce
