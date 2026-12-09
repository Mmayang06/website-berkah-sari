<div class="sidebar-backdrop no-print" id="sidebarBackdrop"></div>

<script>
    (function () {
        const sidebar = document.getElementById('adminSidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const closeBtn = document.getElementById('sidebarClose');
        const backdrop = document.getElementById('sidebarBackdrop');

        if (!sidebar || !toggleBtn || !backdrop) return;

        const setOpen = function (open) {
            sidebar.classList.toggle('show', open);
            backdrop.classList.toggle('show', open);
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        toggleBtn.addEventListener('click', function () {
            setOpen(!sidebar.classList.contains('show'));
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                setOpen(false);
            });
        }

        backdrop.addEventListener('click', function () {
            setOpen(false);
        });

        sidebar.querySelectorAll('.nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992) setOpen(false);
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });
    })();
</script>
