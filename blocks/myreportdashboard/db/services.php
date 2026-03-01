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
 * External services definitions for block_myreportdashboard.
 *
 * @package    block_myreportdashboard
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'block_myreportdashboard_get_dashboard_widgets' => [
        'classname' => 'block_myreportdashboard\\external',
        'methodname' => 'get_dashboard_widgets',
        'classpath' => 'blocks/myreportdashboard/classes/external.php',
        'description' => 'Get dashboard widgets for the current user.',
        'type' => 'read',
        'capabilities' => 'local/myreports:viewdashboard',
    ],
];
