(function () {
    'use strict';

    function initSidebarToggle() {
        var toggle = document.getElementById('adminSidebarToggle') || document.getElementById('portalSidebarToggle');
        var backdrop = document.getElementById('adminSidebarBackdrop') || document.getElementById('portalSidebarBackdrop');
        var shell = document.body;
        var STORAGE_KEY = 'ams-sidebar-collapsed';
        var DESKTOP_BREAKPOINT = 992;

        if (!toggle || !shell.classList.contains('admin-shell')) {
            return;
        }

        function isDesktop() {
            return window.innerWidth >= DESKTOP_BREAKPOINT;
        }

        function readCollapsedPreference() {
            try {
                return localStorage.getItem(STORAGE_KEY) === 'true';
            } catch (error) {
                return false;
            }
        }

        function persistCollapsedPreference(collapsed) {
            try {
                localStorage.setItem(STORAGE_KEY, collapsed ? 'true' : 'false');
            } catch (error) {
                // Ignore storage errors (private browsing, quota, etc.)
            }
        }

        function updateAria() {
            var expanded = isDesktop()
                ? !shell.classList.contains('admin-sidebar-collapsed')
                : shell.classList.contains('admin-sidebar-open');
            toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        }

        function setMobileOpen(open) {
            shell.classList.toggle('admin-sidebar-open', open);
            if (backdrop) {
                backdrop.hidden = !open;
            }
            updateAria();
        }

        function setDesktopCollapsed(collapsed) {
            shell.classList.toggle('admin-sidebar-collapsed', collapsed);
            persistCollapsedPreference(collapsed);
            updateAria();
        }

        function applyResponsiveState() {
            if (isDesktop()) {
                setMobileOpen(false);
                setDesktopCollapsed(readCollapsedPreference());
            } else {
                shell.classList.remove('admin-sidebar-collapsed');
                setMobileOpen(false);
            }
        }

        applyResponsiveState();

        toggle.addEventListener('click', function () {
            if (isDesktop()) {
                setDesktopCollapsed(!shell.classList.contains('admin-sidebar-collapsed'));
            } else {
                setMobileOpen(!shell.classList.contains('admin-sidebar-open'));
            }
        });

        if (backdrop) {
            backdrop.addEventListener('click', function () {
                setMobileOpen(false);
            });
        }

        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(applyResponsiveState, 100);
        });
    }

    function initKpiSparklines() {
        if (typeof Chart === 'undefined') {
            return;
        }

        document.querySelectorAll('[data-sparkline]').forEach(function (canvas) {
            var raw = canvas.getAttribute('data-sparkline');
            if (!raw) {
                return;
            }

            var data;
            try {
                data = JSON.parse(raw);
            } catch (error) {
                return;
            }

            if (!Array.isArray(data) || data.length === 0) {
                return;
            }

            var positive = data[data.length - 1] >= data[0];
            var color = positive ? '#6A67CE' : '#dc2626';

            new Chart(canvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: data.map(function (_, index) {
                        return index;
                    }),
                    datasets: [{
                        data: data,
                        borderColor: color,
                        backgroundColor: color + '22',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 0,
                    }],
                },
                options: {
                    responsive: false,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false },
                    },
                    scales: {
                        x: { display: false },
                        y: { display: false },
                    },
                    animation: { duration: 400 },
                },
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initSidebarToggle();

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    window.initAdminKpiSparklines = initKpiSparklines;
})();
