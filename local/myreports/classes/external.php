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
 * External API for local_myreports.
 *
 * @package    local_myreports
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_myreports;

defined('MOODLE_INTERNAL') || die();

use external_api;
use external_function_parameters;
use external_multiple_structure;
use external_single_structure;
use external_value;
use local_myreports\widget\WidgetService;

/**
 * External API methods for widgets.
 */
class external extends external_api {
    /**
     * Describe parameters for updating widget config.
     *
     * @return external_function_parameters
     */
    public static function update_widget_config_parameters(): external_function_parameters {
        return new external_function_parameters([
            'widgetid' => new external_value(PARAM_INT, 'Widget id'),
            'charttype' => new external_value(PARAM_ALPHANUMEXT, 'Chart type'),
            'metric' => new external_value(PARAM_ALPHANUMEXT, 'Metric'),
            'timerange' => new external_value(PARAM_INT, 'Time range in days'),
            'filtersjson' => new external_value(PARAM_RAW, 'Filters JSON', VALUE_OPTIONAL),
        ]);
    }

    /**
     * Update widget config.
     *
     * @param int $widgetid Widget id.
     * @param string $charttype Chart type.
     * @param string $metric Metric.
     * @param int $timerange Time range.
     * @param string|null $filtersjson Filters json.
     * @return array
     */
    public static function update_widget_config(
        int $widgetid,
        string $charttype,
        string $metric,
        int $timerange,
        ?string $filtersjson = null
    ): array {
        global $USER;

        self::validate_context(\context_system::instance());
        require_capability('local/myreports:viewdashboard', \context_system::instance());

        $hasmanage = has_capability('local/myreports:managewidgets', \context_system::instance()) ||
            has_capability('local/myreports:managereports', \context_system::instance());

        $filters = [];
        if (!empty($filtersjson)) {
            $filters = json_decode($filtersjson, true) ?: [];
        }

        $service = new WidgetService();
        $result = $service->update_widget_config($widgetid, $USER->id, [
            'charttype' => $charttype,
            'metric' => $metric,
            'timerange' => $timerange,
            'filters' => $filters,
        ], $hasmanage);

        return [
            'widgetid' => $result['id'],
            'payload' => json_encode($result['payload']),
        ];
    }

    /**
     * Describe return structure for updating widget config.
     *
     * @return external_single_structure
     */
    public static function update_widget_config_returns(): external_single_structure {
        return new external_single_structure([
            'widgetid' => new external_value(PARAM_INT, 'Widget id'),
            'payload' => new external_value(PARAM_RAW, 'Chart payload JSON'),
        ]);
    }

    /**
     * Describe parameters for toggling widget visibility.
     *
     * @return external_function_parameters
     */
    public static function toggle_widget_visibility_parameters(): external_function_parameters {
        return new external_function_parameters([
            'widgetid' => new external_value(PARAM_INT, 'Widget id'),
            'visible' => new external_value(PARAM_BOOL, 'Visibility'),
        ]);
    }

    /**
     * Toggle widget visibility.
     *
     * @param int $widgetid Widget id.
     * @param bool $visible Visibility.
     * @return array
     */
    public static function toggle_widget_visibility(int $widgetid, bool $visible): array {
        global $USER;

        self::validate_context(\context_system::instance());
        require_capability('local/myreports:viewdashboard', \context_system::instance());

        $hasmanage = has_capability('local/myreports:managewidgets', \context_system::instance()) ||
            has_capability('local/myreports:managereports', \context_system::instance());

        $service = new WidgetService();
        $result = $service->toggle_widget_visibility($widgetid, $USER->id, $visible, $hasmanage);

        return [
            'widgetid' => $result['id'],
            'visible' => (bool)$result['visible'],
        ];
    }

    /**
     * Describe return structure for toggling widget visibility.
     *
     * @return external_single_structure
     */
    public static function toggle_widget_visibility_returns(): external_single_structure {
        return new external_single_structure([
            'widgetid' => new external_value(PARAM_INT, 'Widget id'),
            'visible' => new external_value(PARAM_BOOL, 'Visibility'),
        ]);
    }

    /**
     * Describe parameters for adding widgets.
     *
     * @return external_function_parameters
     */
    public static function add_widgets_parameters(): external_function_parameters {
        return new external_function_parameters([
            'widgets' => new external_multiple_structure(
                new external_single_structure([
                    'reportkey' => new external_value(PARAM_ALPHANUMEXT, 'Report key'),
                    'charttype' => new external_value(PARAM_ALPHANUMEXT, 'Chart type'),
                    'position' => new external_value(PARAM_INT, 'Position'),
                    'graphid' => new external_value(PARAM_ALPHANUMEXT, 'Graph id', VALUE_OPTIONAL),
                ])
            ),
        ]);
    }

    /**
     * Add widgets (stub).
     *
     * @param array $reportkeys Report keys.
     * @return array
     */
    public static function add_widgets(array $widgets): array {
        global $USER;

        self::validate_context(\context_system::instance());
        require_capability('local/myreports:managewidgets', \context_system::instance());

        $hasmanage = true;

        $service = new WidgetService();
        $result = $service->add_widgets($USER->id, $widgets, $hasmanage);

        return [
            'status' => (bool)$result['status'],
            'addedcount' => (int)$result['addedcount'],
        ];
    }

    /**
     * Describe return structure for adding widgets.
     *
     * @return external_single_structure
     */
    public static function add_widgets_returns(): external_single_structure {
        return new external_single_structure([
            'status' => new external_value(PARAM_BOOL, 'Status'),
            'addedcount' => new external_value(PARAM_INT, 'Number of widgets added'),
        ]);
    }
}
