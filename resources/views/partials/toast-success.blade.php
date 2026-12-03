@php($toastSuccessMsg = session('success') ?? session('sukses'))
<div class="position-fixed no-print" style="bottom: 24px; right: 24px; z-index: 1085; max-width: 380px; width: calc(100% - 32px); pointer-events: none;">
    <div id="globalToastSuccess" class="toast fade {{ $toastSuccessMsg ? 'show' : '' }} border-0 overflow-hidden" role="alert" aria-live="assertive" aria-atomic="true"
         style="{{ $toastSuccessMsg ? '' : 'display: none;' }} pointer-events: auto; border-radius: 12px; background: rgba(255, 255, 255, 0.82); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); box-shadow: 0 8px 24px rgba(15, 66, 41, 0.12); border: 1px solid rgba(52, 142, 56, 0.2) !important;">
        <div class="d-flex align-items-center gap-3 px-3 py-2">
            <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle"
                 style="width: 32px; height: 32px; background: rgba(52, 142, 56, 0.14); color: var(--primary);">
                <i class="fas fa-check" style="font-size: 0.85rem;"></i>
            </div>
            <div class="flex-grow-1" style="min-width: 0;">
                <div style="font-family: 'Jost', sans-serif; font-weight: 700; font-size: 0.88rem; color: var(--dark);">Berhasil</div>
                <div id="globalToastMessage" style="font-size: 0.82rem; color: #3f5148; line-height: 1.35;">{{ $toastSuccessMsg }}</div>
            </div>
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
    window.showActionToast = function (pesan) {
        var toastEl = document.getElementById('globalToastSuccess');
        var msgEl = document.getElementById('globalToastMessage');
        if (!toastEl || !msgEl) return;

        msgEl.textContent = pesan || '';
        toastEl.style.display = 'block';
        toastEl.classList.remove('hide');

        if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
            var toast = bootstrap.Toast.getInstance(toastEl) || new bootstrap.Toast(toastEl, { autohide: true, delay: 3500 });
            toast.show();
        } else {
            toastEl.classList.add('show');
            clearTimeout(window._globalToastTimer);
            window._globalToastTimer = setTimeout(function () {
                toastEl.classList.remove('show');
                toastEl.style.display = 'none';
            }, 3500);
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        var toastEl = document.getElementById('globalToastSuccess');
        var msgEl = document.getElementById('globalToastMessage');
        if (!toastEl || !msgEl) return;

        toastEl.addEventListener('hidden.bs.toast', function () {
            toastEl.style.display = 'none';
        });

        if (msgEl.textContent.trim() !== '') {
            window.showActionToast(msgEl.textContent.trim());
        }
    });
</script>
