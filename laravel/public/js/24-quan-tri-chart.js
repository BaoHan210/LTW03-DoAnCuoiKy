(function () {
    'use strict';

    const charts = new Map();

    const colors = [
        '#198754',
        '#2563eb',
        '#f59e0b',
        '#14b8a6',
        '#dc2626',
        '#8b5cf6',
        '#64748b',
        '#0ea5e9',
        '#ea580c',
        '#84cc16'
    ];

    function destroy(id) {
        const chart = charts.get(id);

        if (chart) {
            chart.destroy();
            charts.delete(id);
        }
    }

    function render(id, items, config = {}) {
        const box = document.getElementById(id);

        if (!box || typeof Chart !== 'function') {
            return false;
        }

        const type = config.type || 'bar';
        const horizontal = config.horizontal || false;
        const circular = type === 'doughnut' || type === 'pie';

        const labels = items.map(x => String(x.label));

        const values = items.map(x => {
            if (x.value === null || x.value === undefined) {
                return null;
            }

            const value = Number(x.value);
            return Number.isFinite(value) ? value : null;
        });

        const format = config.format || (
            value => Number(value).toLocaleString('vi-VN')
        );

        destroy(id);

        const oldContent = Array.from(box.childNodes);

        const wrapper = document.createElement('div');
        wrapper.className = 'campusbite-chart-frame';

        const canvas = document.createElement('canvas');
        canvas.id = id + '-canvas';

        canvas.setAttribute('role', 'img');
        canvas.setAttribute(
            'aria-label',
            config.title || 'Biểu đồ thống kê'
        );

        wrapper.appendChild(canvas);

        const summary = document.createElement('details');
        summary.className = 'campusbite-chart-data';

        const heading = document.createElement('summary');
        heading.textContent = 'Xem số liệu biểu đồ';
        summary.appendChild(heading);

        const list = document.createElement('ul');

        items.forEach((item, index) => {
            const li = document.createElement('li');

            li.textContent = labels[index] + ': ' +
                (values[index] === null
                    ? 'Chưa có dữ liệu'
                    : format(values[index]));

            list.appendChild(li);
        });

        summary.appendChild(list);

        box.replaceChildren(wrapper, summary);

        if (!values.some(x => x !== null) ||
            (circular && !values.some(x => x > 0))) {

            wrapper.hidden = true;

            const empty = document.createElement('p');
            empty.textContent = 'Không có dữ liệu trong kỳ thống kê.';

            box.prepend(empty);
            return true;
        }

        const dataset = {
            label: config.title || 'Thống kê',
            data: values,
            backgroundColor: circular || horizontal
                ? labels.map((_, i) => colors[i % colors.length])
                : colors[0],
            borderColor: circular ? '#ffffff' : colors[0],
            borderWidth: circular ? 2 : 1,
            borderRadius: type === 'bar' ? 5 : 0,
            tension: 0.25,
            spanGaps: false,
            fill: false
        };

        const options = {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            plugins: {
                legend: {
                    display: circular,
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label(context) {
                            return context.label + ': ' +
                                format(context.raw);
                        }
                    }
                }
            }
        };

        if (!circular) {
            options.indexAxis = horizontal ? 'y' : 'x';

            const valueAxis = {
                beginAtZero: true,
                ticks: {
                    callback: value => format(value)
                }
            };

            if (config.integer) {
                valueAxis.ticks.precision = 0;
            }

            options.scales = horizontal
                ? { x: valueAxis }
                : {
                    y: valueAxis,
                    x: {
                        ticks: {
                            autoSkip: true,
                            maxTicksLimit: 12
                        }
                    }
                };
        }

        try {
            const chart = new Chart(canvas, {
                type,
                data: {
                    labels,
                    datasets: [dataset]
                },
                options
            });

            charts.set(id, chart);
            return true;
        } catch (error) {
            const failedChart = Chart.getChart(canvas);

            if (failedChart) {
                failedChart.destroy();
            }

            box.replaceChildren(...oldContent);
            console.error('Chart.js:', id, error);

            return false;
        }
    }

    function resizeAll() {
        requestAnimationFrame(() => {
            charts.forEach(chart => {
                if (chart.canvas.offsetWidth > 0) {
                    chart.resize();
                }
            });
        });
    }

    window.CampusBiteCharts = {
        render,
        destroy,
        resizeAll
    };
})();
