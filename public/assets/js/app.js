document.addEventListener('DOMContentLoaded', function () {
    const appShell = document.getElementById('appShell');
    const toggle = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    const sidebar = document.getElementById('appSidebar');
    const mobileQuery = window.matchMedia('(max-width: 992px)');

    function syncSidebarToggle() {
        if (!appShell || !toggle) return;

        const isMobile = mobileQuery.matches;
        const isExpanded = isMobile
            ? appShell.classList.contains('sidebar-open')
            : !appShell.classList.contains('sidebar-collapsed');

        toggle.setAttribute('aria-expanded', String(isExpanded));
        toggle.setAttribute('aria-label', isExpanded ? 'Tutup navigasi' : 'Buka navigasi');
        toggle.setAttribute('title', isExpanded ? 'Tutup navigasi' : 'Buka navigasi');

        const icon = toggle.querySelector('i');
        if (icon) {
            icon.className = (isMobile && isExpanded) ? 'bi bi-x-lg' : 'bi bi-list';
        }

        if (sidebar) {
            sidebar.setAttribute('aria-hidden', String(isMobile && !isExpanded));
        }
    }

    if (appShell && toggle) {
        toggle.addEventListener('click', function () {
            if (mobileQuery.matches) {
                appShell.classList.toggle('sidebar-open');
            } else {
                appShell.classList.toggle('sidebar-collapsed');
            }
            syncSidebarToggle();
        });
    }

    if (appShell && backdrop) {
        backdrop.addEventListener('click', function () {
            appShell.classList.remove('sidebar-open');
            syncSidebarToggle();
        });
    }

    window.addEventListener('resize', function () {
        if (!appShell) return;
        if (!mobileQuery.matches) {
            appShell.classList.remove('sidebar-open');
        } else {
            appShell.classList.remove('sidebar-collapsed');
        }
        syncSidebarToggle();
    });

    syncSidebarToggle();

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?')) {
                event.preventDefault();
            }
        });
    });

    const canvas = document.getElementById('salaryChart');
    if (canvas && window.siPegawaiChart && window.Chart) {
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 280);
        gradient.addColorStop(0, '#2563eb');
        gradient.addColorStop(.58, '#4b9aff');
        gradient.addColorStop(1, 'rgba(96,165,250,.20)');

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: window.siPegawaiChart.labels,
                datasets: [{
                    label: 'Total Gaji (Rp)',
                    data: window.siPegawaiChart.values,
                    backgroundColor: gradient,
                    hoverBackgroundColor: '#1d4ed8',
                    borderRadius: 9,
                    borderSkipped: false,
                    maxBarThickness: 48
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#10234b',
                        padding: 11,
                        cornerRadius: 9,
                        titleFont: { family: 'DM Sans', size: 11, weight: '600' },
                        bodyFont: { family: 'DM Sans', size: 11 },
                        callbacks: {
                            label: function (context) {
                                return ' ' + new Intl.NumberFormat('id-ID', {
                                    style: 'currency', currency: 'IDR', maximumFractionDigits: 0
                                }).format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: '#8291aa', font: { family: 'DM Sans', size: 10, weight: '600' } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(220,229,242,.75)', drawTicks: false },
                        border: { display: false, dash: [4, 5] },
                        ticks: {
                            padding: 10,
                            color: '#91a0b7',
                            font: { family: 'DM Sans', size: 9 },
                            callback: function (value) {
                                return new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                            }
                        }
                    }
                }
            }
        });
    }
});
