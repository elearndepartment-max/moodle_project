<?php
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
 * My Report Dashboard page.
 *
 * @package    block_myreportdashboard
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_login();
require_capability('local/myreports:viewdashboard', context_system::instance());

$devfallback = defined('MYREPORTDASHBOARD_DEVFALLBACK') && (bool)MYREPORTDASHBOARD_DEVFALLBACK;

$url = new moodle_url('/blocks/myreportdashboard/dashboard.php');
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('dashboardtitle', 'block_myreportdashboard'));
$PAGE->set_heading(get_string('dashboardtitle', 'block_myreportdashboard'));

if ($devfallback) {
    $PAGE->requires->js_init_code("
        window.__savedDefine = window.define;
        window.__savedRequire = window.require;
        window.__savedRequirejs = window.requirejs;
        window.define = undefined;
        window.require = undefined;
        window.requirejs = undefined;
    ");
    $PAGE->requires->js(new moodle_url('/blocks/myreportdashboard/amd/src/vendor/chart.umd.min.js'));
    $PAGE->requires->js_init_code("
        window.define = window.__savedDefine;
        window.require = window.__savedRequire;
        window.requirejs = window.__savedRequirejs;
        delete window.__savedDefine;
        delete window.__savedRequire;
        delete window.__savedRequirejs;
    ");
    $PAGE->requires->js_init_code("console.log('Chart loaded', typeof window.Chart);");
    $PAGE->requires->js(new moodle_url('/blocks/myreportdashboard/amd/src/dashboard.raw.js'));
}

$widgets = [];
$rawwidgets = \block_myreportdashboard\manager::get_user_widgets($USER->id);
$existingreportkeys = [];
foreach ($rawwidgets as $widget) {
    $config = $widget['config'] ?? [];
    if (!empty($widget['reportkey'])) {
        $existingreportkeys[$widget['reportkey']] = true;
    }
    $widgets[] = [
        'id' => $widget['id'],
        'title' => $widget['title'],
        'payload' => s(json_encode($widget['payload'])),
        'filtersjson' => s(json_encode($config['filters'] ?? [])),
        'filterschema' => s(json_encode($widget['filterschema'] ?? [])),
        'exportchart' => !empty($widget['exportchart']),
        'exporturl' => (new moodle_url('/local/myreports/export.php', [
            'widgetid' => $widget['id'],
            'sesskey' => sesskey(),
        ]))->out(false),
        'viewurl' => (new moodle_url('/local/myreports/view.php', [
            'widgetid' => $widget['id'],
        ]))->out(false),
        'charttype' => $config['charttype'] ?? ($widget['payload']['type'] ?? 'bar'),
        'metric' => $config['metric'] ?? 'completions',
        'timerange' => $config['timerange'] ?? 30,
        'visible' => !empty($widget['visible']),
    ];
}

$metricoptions = [
    ['value' => 'completions', 'label' => get_string('metric_completions', 'block_myreportdashboard')],
    ['value' => 'timespent', 'label' => get_string('metric_timespent', 'block_myreportdashboard')],
    ['value' => 'grade', 'label' => get_string('metric_grade', 'block_myreportdashboard')],
    ['value' => 'participation', 'label' => get_string('metric_participation', 'block_myreportdashboard')],
];
$timerangeoptions = [
    ['value' => 7, 'label' => get_string('timerange_7d', 'block_myreportdashboard')],
    ['value' => 30, 'label' => get_string('timerange_30d', 'block_myreportdashboard')],
    ['value' => 90, 'label' => get_string('timerange_90d', 'block_myreportdashboard')],
];
$charttypeoptions = [
    ['value' => 'bar', 'label' => get_string('charttype_bar', 'block_myreportdashboard')],
    ['value' => 'column', 'label' => get_string('charttype_column', 'block_myreportdashboard')],
    ['value' => 'line', 'label' => get_string('charttype_line', 'block_myreportdashboard')],
    ['value' => 'pie', 'label' => get_string('charttype_pie', 'block_myreportdashboard')],
    ['value' => 'gauge', 'label' => get_string('charttype_gauge', 'block_myreportdashboard')],
];

foreach ($widgets as &$widget) {
    $widget['metricoptions'] = [];
    foreach ($metricoptions as $option) {
        $option['selected'] = ($option['value'] === $widget['metric']);
        $widget['metricoptions'][] = $option;
    }
    $widget['timerangeoptions'] = [];
    foreach ($timerangeoptions as $option) {
        $option['selected'] = ((int)$option['value'] === (int)$widget['timerange']);
        $widget['timerangeoptions'][] = $option;
    }
    $widget['charttypeoptions'] = [];
    foreach ($charttypeoptions as $option) {
        $option['selected'] = ($option['value'] === $widget['charttype']);
        $widget['charttypeoptions'][] = $option;
    }
}
unset($widget);

$canmanagewidgets = has_capability('local/myreports:managewidgets', context_system::instance());
$reportoptions = [];
if ($canmanagewidgets) {
    $registry = new \local_myreports\report\ReportRegistry();
    foreach ($registry->get_enabled_reports() as $report) {
        $charttypes = [];
        $defaultcharttype = $report->get_default_graph_config()['type'] ?? 'bar';
        foreach ($report->get_supported_chart_types() as $type) {
            $charttypes[] = [
                'value' => $type,
                'label' => get_string('charttype_' . $type, 'block_myreportdashboard'),
                'selected' => $type === $defaultcharttype,
            ];
        }
        $reportoptions[] = [
            'reportkey' => $report->get_key(),
            'reportname' => $report->get_name(),
            'charttypes' => $charttypes,
            'position' => count($widgets) + 1,
            'disabled' => isset($existingreportkeys[$report->get_key()]),
            'hasgraphselector' => false,
        ];
    }
}

$context = [
    'widgets' => $widgets,
    'devfallback' => $devfallback,
    'canmanagewidgets' => $canmanagewidgets,
    'addwidgetslabel' => get_string('addwidgetslabel', 'block_myreportdashboard'),
    'addwidgetstitle' => get_string('addwidgetstitle', 'block_myreportdashboard'),
    'addwidgetssubmit' => get_string('addwidgetssubmit', 'block_myreportdashboard'),
    'reportlabel' => get_string('reportlabel', 'block_myreportdashboard'),
    'positionlabel' => get_string('positionlabel', 'block_myreportdashboard'),
    'charttypelabeltext' => get_string('charttypelabel', 'block_myreportdashboard'),
    'graphlabel' => get_string('graphlabel', 'block_myreportdashboard'),
    'reports' => $reportoptions,
    'charttypelabel' => get_string('toolbar_charttype', 'block_myreportdashboard'),
    'hidewidgetlabel' => get_string('hidewidget', 'block_myreportdashboard'),
    'showwidgetlabel' => get_string('showwidget', 'block_myreportdashboard'),
    'metriclabel' => get_string('toolbar_metric', 'block_myreportdashboard'),
    'timerangelabel' => get_string('toolbar_timerange', 'block_myreportdashboard'),
    'filterslabel' => get_string('toolbar_filters', 'block_myreportdashboard'),
    'exportlabel' => get_string('toolbar_export', 'block_myreportdashboard'),
    'exportchartlabel' => get_string('toolbar_exportchart', 'block_myreportdashboard'),
    'viewmorelabel' => get_string('toolbar_viewmore', 'block_myreportdashboard'),
    'filtersmodaltitle' => get_string('filtersmodaltitle', 'block_myreportdashboard'),
    'applylabel' => get_string('applyfilters', 'block_myreportdashboard'),
    'cancellabel' => get_string('cancel', 'moodle'),
    'categorylabel' => get_string('category'),
    'courselabel' => get_string('course'),
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('block_myreportdashboard/dashboard', $context);
echo $OUTPUT->footer();
