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
 * View widget report page.
 *
 * @package    local_myreports
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_login();
require_capability('local/myreports:viewreports', \context_system::instance());

$widgetid = required_param('widgetid', PARAM_INT);

$devfallback = defined('MYREPORTDASHBOARD_DEVFALLBACK') && (bool)MYREPORTDASHBOARD_DEVFALLBACK;

$hasmanage = has_capability('local/myreports:managewidgets', \context_system::instance()) ||
    has_capability('local/myreports:managereports', \context_system::instance());

$service = new \local_myreports\widget\WidgetService();
$view = $service->get_view_data($widgetid, $USER->id, $hasmanage);

$url = new moodle_url('/local/myreports/view.php', ['widgetid' => $widgetid]);
$PAGE->set_url($url);
$PAGE->set_context(\context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title($view['title']);
$PAGE->set_heading($view['title']);

$context = [
    'title' => $view['title'],
    'payload' => s(json_encode($view['payload'])),
    'fields' => $view['fields'],
    'rows' => $view['data'],
    'devfallback' => $devfallback,
];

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
    $PAGE->requires->js(new moodle_url('/local/myreports/amd/src/view.raw.js'));
}

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_myreports/view', $context);
echo $OUTPUT->footer();
