(function () {
    'use strict';

    const defaultFont = {
        family: 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
        size: 12,
    };

    const gridColor = 'rgba(222, 226, 230, 0.8)';
    const textColor = '#495057';

    function buildSingleDatasetConfig(type, chartData, options) {
        const dataset = {
            label: options.datasetLabel || 'Count',
            data: chartData.data,
            backgroundColor: chartData.colors,
            borderColor: chartData.colors,
            borderWidth: type === 'line' ? 2 : 1,
        };

        if (type === 'line') {
            dataset.fill = false;
            dataset.tension = 0.3;
            dataset.pointRadius = 4;
            dataset.pointHoverRadius = 6;
            dataset.backgroundColor = chartData.colors[0] + '33';
            dataset.borderColor = chartData.colors[0];
        }

        if (type === 'doughnut' || type === 'pie') {
            dataset.borderWidth = 2;
            dataset.hoverOffset = 6;
        }

        return {
            type: type,
            data: {
                labels: chartData.labels,
                datasets: [dataset],
            },
            options: buildBaseOptions(options),
        };
    }

    function buildMixedChartConfig(chartData) {
        return {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: chartData.datasets,
            },
            options: {
                ...buildBaseOptions({ indexAxis: 'x' }),
                scales: {
                    x: {
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: defaultFont },
                    },
                    y: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Count',
                            color: textColor,
                            font: defaultFont,
                        },
                        grid: { color: gridColor },
                        ticks: {
                            color: textColor,
                            font: defaultFont,
                            precision: 0,
                        },
                    },
                    y1: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Amount (GHS)',
                            color: textColor,
                            font: defaultFont,
                        },
                        grid: { drawOnChartArea: false },
                        ticks: {
                            color: textColor,
                            font: defaultFont,
                        },
                    },
                },
            },
        };
    }

    function buildBaseOptions(options) {
        const indexAxis = options.indexAxis || 'x';

        const base = {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: options.showLegend !== false,
                    position: 'bottom',
                    labels: {
                        color: textColor,
                        font: defaultFont,
                        padding: 16,
                        usePointStyle: true,
                    },
                    onClick: function (event, legendItem, legend) {
                        Chart.defaults.plugins.legend.onClick.call(this, event, legendItem, legend);
                    },
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: '#212529',
                    titleFont: defaultFont,
                    bodyFont: defaultFont,
                    padding: 10,
                    cornerRadius: 6,
                },
            },
        };

        if (options.type === 'bar' || options.type === 'line') {
            base.scales = {
                x: {
                    grid: { color: gridColor },
                    ticks: {
                        color: textColor,
                        font: defaultFont,
                        maxRotation: indexAxis === 'x' ? 45 : 0,
                    },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: gridColor },
                    ticks: {
                        color: textColor,
                        font: defaultFont,
                        precision: 0,
                    },
                },
            };
        }

        return base;
    }

    function initChart(canvasId, type, chartData, extraOptions) {
        const canvas = document.getElementById(canvasId);

        if (!canvas || typeof Chart === 'undefined' || !chartData) {
            return;
        }

        const options = extraOptions || {};
        let config;

        if (chartData.datasets) {
            config = buildMixedChartConfig(chartData);
        } else {
            config = buildSingleDatasetConfig(type, chartData, options);
        }

        new Chart(canvas, config);
    }

    window.initAdminDashboardCharts = function (charts) {
        if (!charts || typeof charts !== 'object') {
            return;
        }

        const chartDefinitions = [
            { id: 'chart-users-by-role', key: 'usersByRole', type: 'doughnut', options: { showLegend: true } },
            { id: 'chart-users-by-status', key: 'usersByStatus', type: 'bar', options: { indexAxis: 'x' } },
            { id: 'chart-registrations-trend', key: 'registrationsTrend', type: 'line', options: { datasetLabel: 'New Users' } },
            { id: 'chart-donations-trend', key: 'donationsTrend', type: 'mixed' },
            { id: 'chart-donations-by-method', key: 'donationsByPaymentMethod', type: 'doughnut' },
            { id: 'chart-mentorship-requests', key: 'mentorshipRequestsByStatus', type: 'bar', options: { indexAxis: 'y' } },
            { id: 'chart-mentorship-groups', key: 'mentorshipGroupsByStatus', type: 'bar', options: { indexAxis: 'y' } },
            { id: 'chart-event-registrations', key: 'eventRegistrationsTrend', type: 'line', options: { datasetLabel: 'Registrations' } },
        ];

        chartDefinitions.forEach(function (definition) {
            const chartData = charts[definition.key];

            if (!chartData || !document.getElementById(definition.id)) {
                return;
            }

            if (definition.type === 'mixed') {
                initChart(definition.id, 'bar', chartData);
            } else {
                initChart(definition.id, definition.type, chartData, definition.options || {});
            }
        });
    };
})();
