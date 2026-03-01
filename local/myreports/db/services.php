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
 * External services definitions for local_myreports.
 *
 * @package    local_myreports
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_myreports_update_widget_config' => [
        'classname' => 'local_myreports\\external',
        'methodname' => 'update_widget_config',
        'classpath' => 'local/myreports/classes/external.php',
        'description' => 'Update widget configuration.',
        'type' => 'write',
        'capabilities' => 'local/myreports:viewdashboard',
    ],
    'local_myreports_toggle_widget_visibility' => [
        'classname' => 'local_myreports\\external',
        'methodname' => 'toggle_widget_visibility',
        'classpath' => 'local/myreports/classes/external.php',
        'description' => 'Toggle widget visibility.',
        'type' => 'write',
        'capabilities' => 'local/myreports:viewdashboard',
    ],
    'local_myreports_add_widgets' => [
        'classname' => 'local_myreports\\external',
        'methodname' => 'add_widgets',
        'classpath' => 'local/myreports/classes/external.php',
        'description' => 'Add widgets for the current user (stub).',
        'type' => 'write',
        'capabilities' => 'local/myreports:managewidgets',
    ],
];
