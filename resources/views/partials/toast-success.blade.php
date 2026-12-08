@php
    $toastErrorMsg = session('error') ?? ($errors->any() ? $errors->first() : null);
    $toastSuccessMsg = session('success') ?? session('sukses');
    $toastIsError = filled($toastErrorMsg);
    $toastMsg = $toastIsError ? $toastErrorMsg : $toastSuccessMsg;
@endphp
<div class="position-fixed no-print" style="bottom: 24px; right: 24px; z-index: 1085; max-width: 400px; width: calc(100% - 32px); pointer-events: none;">
    <div id="globalToastSuccess"
         data-type="{{ $toastIsError ? 'error' : 'success' }}"
         class="toast fade {{ $toastMsg ? 'show' : '' }} overflow-hidden"
         role="alert" aria-live="assertive" aria-atomic="true"
         style="{{ $toastMsg ? '' : 'display: none;' }} pointer-events: auto; border-radius: 16px; background-color: {{ $toastIsError ? '#fef2f2' : '#f0fdf4' }}; color: {{ $toastIsError ? '#991b1b' : '#166534' }}; border: 1px solid {{ $toastIsError ? '#fecaca' : '#bbf7d0' }} !important; box-shadow: 0 10px 28px {{ $toastIsError ? 'rgba(153, 27, 27, 0.12)' : 'rgba(22, 101, 52, 0.12)' }};">
        <div class="d-flex align-items-center justify-content-between gap-3" style="padding: 0.9rem 1.15rem;">
            <div class="flex-grow-1" style="min-width: 0;">
                <div id="globalToastTitle" style="font-family: 'Jost', sans-serif; font-weight: 700; font-size: 0.9rem; line-height: 1.25; margin-bottom: 2px;">
                    {{ $toastIsError ? 'Peringatan' : 'Berhasil' }}
                </div>
                <div id="globalToastMessage" style="font-size: 0.84rem; line-height: 1.4;">{{ $toastMsg }}</div>
            </div>
            <button type="button" class="btn-close btn-sm flex-shrink-0" data-bs-dismiss="toast" aria-label="Close" style="opacity: 0.65;"></button>
        </div>
    </div>
</div>

<script>
    window.showActionToast = function (pesan, type) {
        var toastEl = document.getElementById('globalToastSuccess');
        var msgEl = document.getElementById('globalToastMessage');
        var titleEl = document.getElementById('globalToastTitle');
        if (!toastEl || !msgEl) return;

        var isError = (type === 'error' || type === 'warning' || type === 'danger');

        msgEl.textContent = pesan || '';
        if (titleEl) {
            titleEl.textContent = isError ? 'Peringatan' : 'Berhasil';
        }
        toastEl.style.backgroundColor = isError ? '#fef2f2' : '#f0fdf4';
        toastEl.style.color = isError ? '#991b1b' : '#166534';
        toastEl.style.border = '1px solid ' + (isError ? '#fecaca' : '#bbf7d0');
        toastEl.style.boxShadow = '0 10px 28px ' + (isError ? 'rgba(153, 27, 27, 0.12)' : 'rgba(22, 101, 52, 0.12)');
        toastEl.style.display = 'block';
        toastEl.classList.remove('hide');

        var delay = isError ? 4500 : 3500;
        if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
            var existing = bootstrap.Toast.getInstance(toastEl);
            if (existing && existing.dispose) {
                existing.dispose();
            }
            var toast = new bootstrap.Toast(toastEl, { autohide: true, delay: delay });
            toast.show();
        } else {
            toastEl.classList.add('show');
            clearTimeout(window._globalToastTimer);
            window._globalToastTimer = setTimeout(function () {
                toastEl.classList.remove('show');
                toastEl.style.display = 'none';
            }, delay);
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        var toastEl = document.getElementById('globalToastSuccess');
        var msgEl = document.getElementById('globalToastMessage');
        if (!toastEl || !msgEl) return;

        toastEl.addEventListener('hidden.bs.toast', function () {
            toastEl.style.display = 'none';
        });

        var initialMsg = msgEl.textContent.trim();
        if (initialMsg !== '') {
            window.showActionToast(initialMsg, toastEl.dataset.type || 'success');
        }
    });
</script>
