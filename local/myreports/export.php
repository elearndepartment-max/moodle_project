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
 * CSV export endpoint for widgets.
 *
 * @package    local_myreports
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_login();
require_sesskey();

$widgetid = required_param('widgetid', PARAM_INT);

require_capability('local/myreports:viewdashboard', \context_system::instance());

$hasmanage = has_capability('local/myreports:managewidgets', \context_system::instance()) ||
    has_capability('local/myreports:managereports', \context_system::instance());

$service = new \local_myreports\widget\WidgetService();
$export = $service->export_csv($widgetid, $USER->id, $hasmanage);

\core\dataformat::download_data(
    $export['filename'],
    'csv',
    $export['fields'],
    $export['data']
);
exit;
