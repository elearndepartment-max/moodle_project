// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Raw dashboard initializer fallback for My Report Dashboard.
 *
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

(function() {
    const init = function() {
        const $ = window.jQuery;
        const sesskey = window.M && window.M.cfg ? window.M.cfg.sesskey : '';
        const ajaxurl = window.M && window.M.cfg ? window.M.cfg.wwwroot + '/lib/ajax/service.php' : '/lib/ajax/service.php';

        const SELECTOR = {
            CANVAS: '.myreportdashboard-chart canvas[data-payload]',
            WIDGET: '.myreportdashboard-widget',
            METRIC: '.widget-metric',
            TIMERANGE: '.widget-timerange',
            CHARTTYPE: '.widget-charttype',
            VISIBILITY: '.widget-visibility',
            FILTERS: '.widget-filters',
            STRINGS: '.myreportdashboard-modal-strings',
            ADDWIDGETS_SUBMIT: '#myreportdashboard-addwidgets-submit',
            ADDWIDGET_ROW: '#myreportdashboard-addwidgets tbody tr',
            EXPORT: '.widget-export',
            EXPORT_CHART: '.widget-export-chart',
            VIEW_MORE: '.widget-viewmore',
        };

        const palette = ['#3F7D6A', '#C2A36B', '#4A0F1E', '#9A895D', '#033333', '#4A8A7B'];

        const parsePayload = (value) => {
            if (!value) {
                return null;
            }
            try {
                return JSON.parse(value);
            } catch (e) {
                return null;
            }
        };

        const buildConfig = (payload) => {
            let type = payload.type || 'bar';
            let config = {
                type: type,
                data: {
                    labels: payload.labels || [],
                    datasets: [{
                        data: payload.data || [],
                        backgroundColor: palette,
                        borderColor: palette[0],
                        borderWidth: 2,
                        fill: false,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: type === 'pie' || type === 'gauge',
                        },
                    },
                },
            };
            if (type === 'column') {
                config.type = 'bar';
                config.options.indexAxis = 'x';
            }
            if (type === 'bar') {
                config.options.indexAxis = 'y';
            }
            if (type === 'gauge') {
                config.type = 'doughnut';
                config.options.rotation = -90;
                config.options.circumference = 180;
                config.options.cutout = '70%';
            }
            return config;
        };

        const renderChart = (canvas, payload) => {
            if (!payload) {
                return;
            }
            if (canvas._myreportchart) {
                canvas._myreportchart.destroy();
            }
            const config = buildConfig(payload);
            canvas._myreportchart = new window.Chart(canvas.getContext('2d'), config);
        };

        const callExternal = (methodname, args) => {
            const body = JSON.stringify([
                {index: 0, methodname: methodname, args: args},
            ]);
            return fetch(ajaxurl + '?sesskey=' + encodeURIComponent(sesskey), {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: body,
                credentials: 'same-origin',
            }).then((response) => response.json()).then((responses) => {
                const result = responses[0];
                if (result && result.error) {
                    throw result.exception || result.error;
                }
                return result.data;
            });
        };

        const updateWidgetConfig = (widgetid, config) => {
            return callExternal('local_myreports_update_widget_config', {
                widgetid: widgetid,
                charttype: config.charttype,
                metric: config.metric,
                timerange: config.timerange,
                filtersjson: config.filtersjson || '',
            });
        };

        const toggleWidgetVisibility = (widgetid, visible) => {
            return callExternal('local_myreports_toggle_widget_visibility', {
                widgetid: widgetid,
                visible: visible,
            });
        };

        const addWidgets = (widgets) => {
            return callExternal('local_myreports_add_widgets', {
                widgets: widgets,
            });
        };

        const buildSelect = (id, label, options) => {
            let html = `<div class="form-group">
                <label for="${id}">${label}</label>
                <select class="custom-select" id="${id}">`;
            options.forEach((option) => {
                let selected = option.selected ? 'selected' : '';
                html += `<option value="${option.value}" ${selected}>${option.label}</option>`;
            });
            html += '</select></div>';
            return html;
        };

        const openFiltersModal = (widget) => {
            const schema = parsePayload(widget.attr('data-filterschema')) || {};
            const strings = $(SELECTOR.STRINGS);
            const title = strings.data('filters-title') || 'Filters';
            const categoryLabel = strings.data('category-label') || 'Category';
            const courseLabel = strings.data('course-label') || 'Course';
            const applyLabel = strings.data('apply-label') || 'Apply';
            const cancelLabel = strings.data('cancel-label') || 'Cancel';

            let body = '';
            if (schema.categories && schema.categories.length) {
                body += buildSelect('myreportdashboard-filter-category', categoryLabel, schema.categories);
            }
            if (schema.courses && schema.courses.length) {
                body += buildSelect('myreportdashboard-filter-course', courseLabel, schema.courses);
            }

            const wrapper = document.createElement('div');
            wrapper.className = 'modal fade show';
            wrapper.style.display = 'block';
            wrapper.innerHTML = `
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${title}</h5>
                            <button type="button" class="close" data-action="cancel" aria-label="${cancelLabel}">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">${body || '<div class="text-muted">' + title + '</div>'}</div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-action="cancel">${cancelLabel}</button>
                            <button type="button" class="btn btn-primary" data-action="apply">${applyLabel}</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(wrapper);

            const closeModal = () => {
                wrapper.parentNode.removeChild(wrapper);
            };

            wrapper.addEventListener('click', function(e) {
                if (e.target.dataset.action === 'cancel') {
                    closeModal();
                }
                if (e.target.dataset.action === 'apply') {
                    const widgetid = parseInt(widget.data('widgetid'), 10);
                    const filters = {
                        categoryid: parseInt(document.getElementById('myreportdashboard-filter-category').value, 10) || 0,
                        courseid: parseInt(document.getElementById('myreportdashboard-filter-course').value, 10) || 0,
                    };
                    const config = {
                        metric: widget.find(SELECTOR.METRIC).val(),
                        timerange: parseInt(widget.find(SELECTOR.TIMERANGE).val(), 10) || 0,
                        charttype: widget.find(SELECTOR.CHARTTYPE).val(),
                        filtersjson: JSON.stringify(filters),
                    };
                    updateWidgetConfig(widgetid, config)
                        .then(function(response) {
                            const payload = parsePayload(response.payload);
                            const canvas = widget.find(SELECTOR.CANVAS).get(0);
                            widget.find(SELECTOR.CANVAS).attr('data-payload', response.payload);
                            widget.attr('data-filters', JSON.stringify(filters));
                            renderChart(canvas, payload);
                            closeModal();
                        })
                        .catch(function(error) {
                            // eslint-disable-next-line no-console
                            console.error(error);
                        });
                }
            });
        };

        window.MyReportDashboardInit = function() {
            $(SELECTOR.CANVAS).each(function() {
                const payload = parsePayload($(this).attr('data-payload'));
                renderChart(this, payload);
            });

            $('body').on('change', SELECTOR.METRIC, function() {
                const widget = $(this).closest(SELECTOR.WIDGET);
                const widgetid = parseInt(widget.data('widgetid'), 10);
                const config = {
                    metric: $(this).val(),
                    timerange: widget.find(SELECTOR.TIMERANGE).val(),
                    charttype: widget.find(SELECTOR.CHARTTYPE).val(),
                };
                updateWidgetConfig(widgetid, config)
                    .then(function(response) {
                        const payload = parsePayload(response.payload);
                        const canvas = widget.find(SELECTOR.CANVAS).get(0);
                        widget.find(SELECTOR.CANVAS).attr('data-payload', response.payload);
                        renderChart(canvas, payload);
                    })
                    .catch(function(error) {
                        // eslint-disable-next-line no-console
                        console.error(error);
                    });
            });

            $('body').on('change', SELECTOR.TIMERANGE, function() {
                const widget = $(this).closest(SELECTOR.WIDGET);
                const widgetid = parseInt(widget.data('widgetid'), 10);
                const config = {
                    metric: widget.find(SELECTOR.METRIC).val(),
                    timerange: parseInt($(this).val(), 10) || 0,
                    charttype: widget.find(SELECTOR.CHARTTYPE).val(),
                };
                updateWidgetConfig(widgetid, config)
                    .then(function(response) {
                        const payload = parsePayload(response.payload);
                        const canvas = widget.find(SELECTOR.CANVAS).get(0);
                        widget.find(SELECTOR.CANVAS).attr('data-payload', response.payload);
                        renderChart(canvas, payload);
                    })
                    .catch(function(error) {
                        // eslint-disable-next-line no-console
                        console.error(error);
                    });
            });

            $('body').on('change', SELECTOR.CHARTTYPE, function() {
                const widget = $(this).closest(SELECTOR.WIDGET);
                const widgetid = parseInt(widget.data('widgetid'), 10);
                const config = {
                    metric: widget.find(SELECTOR.METRIC).val(),
                    timerange: widget.find(SELECTOR.TIMERANGE).val(),
                    charttype: $(this).val(),
                };
                updateWidgetConfig(widgetid, config)
                    .then(function(response) {
                        const payload = parsePayload(response.payload);
                        const canvas = widget.find(SELECTOR.CANVAS).get(0);
                        widget.find(SELECTOR.CANVAS).attr('data-payload', response.payload);
                        renderChart(canvas, payload);
                    })
                    .catch(function(error) {
                        // eslint-disable-next-line no-console
                        console.error(error);
                    });
            });

            $('body').on('click', SELECTOR.VISIBILITY, function() {
                const widget = $(this).closest(SELECTOR.WIDGET);
                const widgetid = parseInt(widget.data('widgetid'), 10);
                const isVisible = widget.data('visible') === 1 || widget.data('visible') === true;
                const newVisible = !isVisible;
                toggleWidgetVisibility(widgetid, newVisible)
                    .then(function(response) {
                        const button = widget.find(SELECTOR.VISIBILITY);
                        widget.data('visible', response.visible ? 1 : 0);
                        widget.toggleClass('myreportdashboard-widget-hidden', !response.visible);
                        button.text(response.visible ? button.data('hide-label') : button.data('show-label'));
                    })
                    .catch(function(error) {
                        // eslint-disable-next-line no-console
                        console.error(error);
                    });
            });

            $('body').on('click', SELECTOR.FILTERS, function() {
                const widget = $(this).closest(SELECTOR.WIDGET);
                openFiltersModal(widget);
            });

            $('body').on('click', SELECTOR.ADDWIDGETS_SUBMIT, function() {
                const widgets = [];
                $(SELECTOR.ADDWIDGET_ROW).each(function() {
                    const checkbox = $(this).find('.addwidget-checkbox');
                    if (!checkbox.is(':checked') || checkbox.is(':disabled')) {
                        return;
                    }
                    widgets.push({
                        reportkey: checkbox.data('reportkey'),
                        charttype: $(this).find('.addwidget-charttype').val(),
                        position: parseInt($(this).find('.addwidget-position').val(), 10) || 1,
                    });
                });

                if (!widgets.length) {
                    return;
                }

                addWidgets(widgets)
                    .then(function() {
                        window.location.reload();
                    })
                    .catch(function(error) {
                        // eslint-disable-next-line no-console
                        console.error(error);
                    });
            });

            $('body').on('click', SELECTOR.EXPORT, function() {
                const widget = $(this).closest(SELECTOR.WIDGET);
                const url = widget.data('export-url');
                if (url) {
                    window.location.href = url;
                }
            });

            $('body').on('click', SELECTOR.EXPORT_CHART, function() {
                const widget = $(this).closest(SELECTOR.WIDGET);
                const canvas = widget.find(SELECTOR.CANVAS).get(0);
                if (!canvas) {
                    return;
                }
                const link = document.createElement('a');
                link.href = canvas.toDataURL('image/png');
                link.download = 'chart.png';
                link.click();
            });

            $('body').on('click', SELECTOR.VIEW_MORE, function() {
                const widget = $(this).closest(SELECTOR.WIDGET);
                const url = widget.data('view-url');
                if (url) {
                    window.location.href = url;
                }
            });
        };

        window.MyReportDashboardInit();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
