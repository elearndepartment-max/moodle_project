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
 * External API for My Report Dashboard.
 *
 * @package    block_myreportdashboard
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_myreportdashboard;

defined('MOODLE_INTERNAL') || die();

use external_api;
use external_function_parameters;
use external_multiple_structure;
use external_single_structure;
use external_value;

/**
 * External API for widgets.
 */
class external extends external_api {
    /**
     * Describe parameters.
     *
     * @return external_function_parameters
     */
    public static function get_dashboard_widgets_parameters(): external_function_parameters {
        return new external_function_parameters([]);
    }

    /**
     * Get dashboard widgets for current user.
     *
     * @return array
     */
    public static function get_dashboard_widgets(): array {
        global $USER;

        self::validate_context(\context_system::instance());
        require_capability('local/myreports:viewdashboard', \context_system::instance());

        $widgets = manager::get_user_widgets($USER->id);
        foreach ($widgets as &$widget) {
            $widget['payload'] = json_encode($widget['payload']);
        }

        return [
            'widgets' => $widgets,
        ];
    }

    /**
     * Describe return structure.
     *
     * @return external_single_structure
     */
    public static function get_dashboard_widgets_returns(): external_single_structure {
        return new external_single_structure([
            'widgets' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(PARAM_INT, 'Widget id'),
                    'title' => new external_value(PARAM_TEXT, 'Widget title'),
                    'payload' => new external_value(PARAM_RAW, 'Chart payload JSON'),
                ])
            ),
        ]);
    }
}
