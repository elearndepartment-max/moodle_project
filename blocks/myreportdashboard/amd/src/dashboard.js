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
 * Dashboard initializer for My Report Dashboard.
 *
 * @module     block_myreportdashboard/dashboard
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['jquery', 'core/ajax', 'core/notification', 'core/modal_factory', 'core/modal_events', 'block_myreportdashboard/charts'], function (
    $,
    Ajax,
    Notification,
    ModalFactory,
    ModalEvents,
    charts
) {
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

    const updateWidgetConfig = (widgetid, config) => {
        const request = {
            methodname: 'local_myreports_update_widget_config',
            args: {
                widgetid: widgetid,
                charttype: config.charttype,
                metric: config.metric,
                timerange: config.timerange,
                filtersjson: config.filtersjson || '',
            },
        };

        return Ajax.call([request])[0];
    };

    const toggleWidgetVisibility = (widgetid, visible) => {
        const request = {
            methodname: 'local_myreports_toggle_widget_visibility',
            args: {
                widgetid: widgetid,
                visible: visible,
            },
        };

        return Ajax.call([request])[0];
    };

    const addWidgets = (widgets) => {
        const request = {
            methodname: 'local_myreports_add_widgets',
            args: {
                widgets: widgets,
            },
        };
        return Ajax.call([request])[0];
    };

    const renderFromPayload = (canvas, payload) => {
        if (!payload) {
            return;
        }
        charts.render(canvas, payload);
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

        ModalFactory.create({
            title: title,
            body: body || '<div class="text-muted">' + title + '</div>',
        }).then(function (modal) {
            const modalRoot = modal.getRoot();
            modalRoot.find('.modal-dialog').addClass('modal-md');
            modal.setFooter(
                `<button type="button" class="btn btn-secondary" data-action="cancel">${cancelLabel}</button>
                 <button type="button" class="btn btn-primary" data-action="apply">${applyLabel}</button>`
            );
            modal.show();
            modalRoot.on(ModalEvents.hidden, function () {
                modal.destroy();
            });

            modalRoot.on('click', '[data-action="cancel"]', function () {
                modal.hide();
            });

            modalRoot.on('click', '[data-action="apply"]', function () {
                const widgetid = parseInt(widget.data('widgetid'), 10);
                const filters = {
                    categoryid: parseInt($('#myreportdashboard-filter-category').val(), 10) || 0,
                    courseid: parseInt($('#myreportdashboard-filter-course').val(), 10) || 0,
                };
                const config = {
                    metric: widget.find(SELECTOR.METRIC).val(),
                    timerange: parseInt(widget.find(SELECTOR.TIMERANGE).val(), 10) || 0,
                    charttype: widget.find(SELECTOR.CHARTTYPE).val(),
                    filtersjson: JSON.stringify(filters),
                };
                updateWidgetConfig(widgetid, config)
                    .done(function (response) {
                        const payload = parsePayload(response.payload);
                        const canvas = widget.find(SELECTOR.CANVAS).get(0);
                        widget.find(SELECTOR.CANVAS).attr('data-payload', response.payload);
                        widget.attr('data-filters', JSON.stringify(filters));
                        renderFromPayload(canvas, payload);
                        modal.hide();
                    })
                    .fail(Notification.exception);
            });
        }).catch(Notification.exception);
    };

    const init = () => {
        $(SELECTOR.CANVAS).each(function () {
            const payload = parsePayload($(this).attr('data-payload'));
            renderFromPayload(this, payload);
        });

        $('body').on('change', SELECTOR.METRIC, function () {
            const widget = $(this).closest(SELECTOR.WIDGET);
            const widgetid = parseInt(widget.data('widgetid'), 10);
            const config = {
                metric: $(this).val(),
                timerange: widget.find(SELECTOR.TIMERANGE).val(),
                charttype: widget.find(SELECTOR.CHARTTYPE).val(),
            };
            updateWidgetConfig(widgetid, config)
                .done(function (response) {
                    const payload = parsePayload(response.payload);
                    const canvas = widget.find(SELECTOR.CANVAS).get(0);
                    widget.find(SELECTOR.CANVAS).attr('data-payload', response.payload);
                    renderFromPayload(canvas, payload);
                })
                .fail(Notification.exception);
        });

        $('body').on('change', SELECTOR.TIMERANGE, function () {
            const widget = $(this).closest(SELECTOR.WIDGET);
            const widgetid = parseInt(widget.data('widgetid'), 10);
            const config = {
                metric: widget.find(SELECTOR.METRIC).val(),
                timerange: parseInt($(this).val(), 10) || 0,
                charttype: widget.find(SELECTOR.CHARTTYPE).val(),
            };
            updateWidgetConfig(widgetid, config)
                .done(function (response) {
                    const payload = parsePayload(response.payload);
                    const canvas = widget.find(SELECTOR.CANVAS).get(0);
                    widget.find(SELECTOR.CANVAS).attr('data-payload', response.payload);
                    renderFromPayload(canvas, payload);
                })
                .fail(Notification.exception);
        });

        $('body').on('change', SELECTOR.CHARTTYPE, function () {
            const widget = $(this).closest(SELECTOR.WIDGET);
            const widgetid = parseInt(widget.data('widgetid'), 10);
            const config = {
                metric: widget.find(SELECTOR.METRIC).val(),
                timerange: widget.find(SELECTOR.TIMERANGE).val(),
                charttype: $(this).val(),
            };
            updateWidgetConfig(widgetid, config)
                .done(function (response) {
                    const payload = parsePayload(response.payload);
                    const canvas = widget.find(SELECTOR.CANVAS).get(0);
                    widget.find(SELECTOR.CANVAS).attr('data-payload', response.payload);
                    renderFromPayload(canvas, payload);
                })
                .fail(Notification.exception);
        });

        $('body').on('click', SELECTOR.VISIBILITY, function () {
            const widget = $(this).closest(SELECTOR.WIDGET);
            const widgetid = parseInt(widget.data('widgetid'), 10);
            const isVisible = widget.data('visible') === 1 || widget.data('visible') === true;
            const newVisible = !isVisible;
            toggleWidgetVisibility(widgetid, newVisible)
                .done(function (response) {
                    const button = widget.find(SELECTOR.VISIBILITY);
                    widget.data('visible', response.visible ? 1 : 0);
                    widget.toggleClass('myreportdashboard-widget-hidden', !response.visible);
                    button.text(response.visible ? button.data('hide-label') : button.data('show-label'));
                })
                .fail(Notification.exception);
        });

        $('body').on('click', SELECTOR.FILTERS, function () {
            const widget = $(this).closest(SELECTOR.WIDGET);
            openFiltersModal(widget);
        });

        $('body').on('click', SELECTOR.ADDWIDGETS_SUBMIT, function () {
            const widgets = [];
            $(SELECTOR.ADDWIDGET_ROW).each(function () {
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
                .done(function () {
                    window.location.reload();
                })
                .fail(Notification.exception);
        });

        $('body').on('click', SELECTOR.EXPORT, function () {
            const widget = $(this).closest(SELECTOR.WIDGET);
            const url = widget.data('export-url');
            if (url) {
                window.location.href = url;
            }
        });

        $('body').on('click', SELECTOR.EXPORT_CHART, function () {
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

        $('body').on('click', SELECTOR.VIEW_MORE, function () {
            const widget = $(this).closest(SELECTOR.WIDGET);
            const url = widget.data('view-url');
            if (url) {
                window.location.href = url;
            }
        });
    };

    return {init};
});
