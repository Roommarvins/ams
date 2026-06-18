(function () {
    'use strict';

    function initSidebarToggle() {
        var toggle = document.getElementById('adminSidebarToggle');
        var backdrop = document.getElementById('adminSidebarBackdrop');
        var shell = document.body;

        if (!toggle || !shell.classList.contains('admin-shell')) {
            return;
        }

        function setOpen(open) {
            shell.classList.toggle('admin-sidebar-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (backdrop) {
                backdrop.hidden = !open;
            }
        }

        toggle.addEventListener('click', function () {
            setOpen(!shell.classList.contains('admin-sidebar-open'));
        });

        if (backdrop) {
            backdrop.addEventListener('click', function () {
                setOpen(false);
            });
        }

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) {
                setOpen(false);
            }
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
