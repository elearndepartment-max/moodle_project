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
 * Widget service for My Reports.
 *
 * @package    local_myreports
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_myreports\widget;

defined('MOODLE_INTERNAL') || die();

use local_myreports\report\ReportRegistry;

/**
 * WidgetService handles widget data and payload generation.
 */
class WidgetService {
    /**
     * Get widgets for a user.
     *
     * @param int $userid User id.
     * @param bool $includehidden Whether to include hidden widgets.
     * @return array[]
     */
    public function get_user_widgets(int $userid, bool $includehidden = false): array {
        global $DB;

        $params = ['userid' => $userid];
        $where = 'w.userid = :userid';
        if (!$includehidden) {
            $where .= ' AND w.visible = 1';
        }

        $sql = "SELECT w.*, r.shortname AS reportkey
                  FROM {local_myreports_widgets} w
                  JOIN {local_myreports_reports} r ON r.id = w.reportid
                 WHERE {$where}
              ORDER BY w.sortorder ASC, w.id ASC";

        $records = $DB->get_records_sql($sql, $params);

        $registry = new ReportRegistry();
        $widgets = [];
        foreach ($records as $record) {
            $config = [];
            if (!empty($record->configjson)) {
                $config = json_decode($record->configjson, true) ?: [];
            }

            $report = $registry->get($record->reportkey);
            if ($report && method_exists($report, 'get_default_filters')) {
                $config['filters'] = array_merge(
                    $report->get_default_filters(),
                    $config['filters'] ?? []
                );
            }
            $filterschema = [];
            if ($report && method_exists($report, 'get_filter_schema')) {
                $filterschema = $report->get_filter_schema($config['filters'] ?? []);
            }
            $payload = $this->build_payload($report, $config);

            $widgets[] = [
                'id' => (int)$record->id,
                'title' => format_string($record->name, true, ['context' => \context_system::instance()]),
                'reportkey' => $record->reportkey,
                'config' => $config,
                'filterschema' => $filterschema,
                'payload' => $payload,
                'visible' => (int)$record->visible,
                'exportchart' => $report ? $report->supports_export_chart() : false,
            ];
        }

        return $widgets;
    }

    /**
     * Update widget config for a user.
     *
     * @param int $widgetid Widget id.
     * @param int $userid User id.
     * @param array $config Configuration data.
     * @param bool $hasmanage Whether the user can manage all widgets.
     * @return array
     */
    public function update_widget_config(int $widgetid, int $userid, array $config, bool $hasmanage): array {
        global $DB;

        $widget = $this->get_widget_record($widgetid, $userid, $hasmanage);
        $existing = $this->get_widget_config($widget);
        if (isset($config['filters']) && is_array($config['filters'])) {
            $existing['filters'] = array_merge($existing['filters'] ?? [], $config['filters']);
            unset($config['filters']);
        }
        $updated = array_merge($existing, $config);

        $widget->configjson = json_encode($updated);
        $widget->timemodified = time();
        $DB->update_record('local_myreports_widgets', $widget);

        $registry = new ReportRegistry();
        $report = $registry->get($widget->reportkey);
        $payload = $this->build_payload($report, $updated);

        return [
            'id' => (int)$widget->id,
            'payload' => $payload,
            'config' => $updated,
        ];
    }

    /**
     * Toggle widget visibility.
     *
     * @param int $widgetid Widget id.
     * @param int $userid User id.
     * @param bool $visible Visibility state.
     * @param bool $hasmanage Whether the user can manage all widgets.
     * @return array
     */
    public function toggle_widget_visibility(int $widgetid, int $userid, bool $visible, bool $hasmanage): array {
        global $DB;

        $widget = $this->get_widget_record($widgetid, $userid, $hasmanage);
        $widget->visible = $visible ? 1 : 0;
        $widget->timemodified = time();
        $DB->update_record('local_myreports_widgets', $widget);

        return [
            'id' => (int)$widget->id,
            'visible' => (int)$widget->visible,
        ];
    }

    /**
     * Build CSV export data for a widget.
     *
     * @param int $widgetid Widget id.
     * @param int $userid User id.
     * @param bool $hasmanage Whether the user can manage all widgets.
     * @return array{filename: string, fields: array, data: array}
     */
    public function export_csv(int $widgetid, int $userid, bool $hasmanage): array {
        $widget = $this->get_widget_record($widgetid, $userid, $hasmanage);
        $config = $this->get_widget_config($widget);

        $registry = new ReportRegistry();
        $report = $registry->get($widget->reportkey);
        if (!$report || !method_exists($report, 'build_export_rows')) {
            return [
                'filename' => 'export',
                'fields' => [],
                'data' => [],
            ];
        }

        $rows = $report->build_export_rows($config);

        return [
            'filename' => clean_filename($widget->name),
            'fields' => $rows['fields'],
            'data' => $rows['data'],
        ];
    }

    /**
     * Get view data (payload + table rows) for a widget.
     *
     * @param int $widgetid Widget id.
     * @param int $userid User id.
     * @param bool $hasmanage Whether the user can manage all widgets.
     * @return array
     */
    public function get_view_data(int $widgetid, int $userid, bool $hasmanage): array {
        $widget = $this->get_widget_record($widgetid, $userid, $hasmanage);
        $config = $this->get_widget_config($widget);

        $registry = new ReportRegistry();
        $report = $registry->get($widget->reportkey);
        if (!$report || !method_exists($report, 'build_view_data')) {
            return [
                'title' => $widget->name,
                'payload' => [],
                'fields' => [],
                'data' => [],
            ];
        }

        $view = $report->build_view_data($config);

        return [
            'title' => $widget->name,
            'payload' => $view['payload'],
            'fields' => $view['fields'],
            'data' => $view['data'],
        ];
    }

    /**
     * Add widgets (stub).
     *
     * @param int $userid User id.
     * @param array $reportkeys Report keys.
     * @param bool $hasmanage Whether the user can manage all widgets.
     * @return array
     */
    public function add_widgets(int $userid, array $widgets, bool $hasmanage): array {
        global $DB;

        $registry = new ReportRegistry();
        $added = [];

        foreach ($widgets as $widget) {
            $reportkey = $widget['reportkey'] ?? '';
            if ($reportkey === '') {
                continue;
            }

            $report = $registry->get($reportkey);
            if (!$report) {
                continue;
            }

            $dbreport = $DB->get_record('local_myreports_reports', ['shortname' => $reportkey, 'enabled' => 1]);
            if (!$dbreport) {
                continue;
            }

            $exists = $DB->record_exists('local_myreports_widgets', [
                'userid' => $userid,
                'reportid' => $dbreport->id,
            ]);
            if ($exists) {
                continue;
            }

            $defaults = $report->get_default_graph_config();
            $defaultmetric = $defaults['metrics'][0] ?? 'completions';
            $config = [
                'charttype' => $widget['charttype'] ?? $defaults['type'] ?? 'bar',
                'metric' => $widget['metric'] ?? $defaultmetric,
                'timerange' => $widget['timerange'] ?? 30,
                'filters' => $report->get_default_filters(),
            ];

            $record = (object)[
                'userid' => $userid,
                'reportid' => $dbreport->id,
                'name' => $report->get_name(),
                'position' => (string)($widget['position'] ?? 1),
                'configjson' => json_encode($config),
                'visible' => 1,
                'sortorder' => (int)($widget['position'] ?? 1),
                'timecreated' => time(),
                'timemodified' => time(),
            ];
            $id = $DB->insert_record('local_myreports_widgets', $record);
            $added[] = $id;
        }

        return [
            'status' => true,
            'addedcount' => count($added),
            'added' => $added,
        ];
    }

    /**
     * Build payload using report definition and config.
     *
     * @param object|null $report Report definition.
     * @param array $config Widget config.
     * @return array
     */
    protected function build_payload($report, array $config): array {
        if ($report && method_exists($report, 'get_default_graph_config')) {
            $defaults = $report->get_default_graph_config();
            $config = array_merge($defaults, $config);
        }

        if ($report && method_exists($report, 'build_payload')) {
            return $report->build_payload($config);
        }

        $type = $config['charttype'] ?? 'bar';
        $metric = $config['metric'] ?? 'completions';

        return [
            'type' => $type,
            'labels' => [],
            'data' => [],
            'metric' => $metric,
        ];
    }

    /**
     * Get widget record with ownership check.
     *
     * @param int $widgetid Widget id.
     * @param int $userid User id.
     * @param bool $hasmanage Whether the user can manage all widgets.
     * @return \stdClass
     */
    protected function get_widget_record(int $widgetid, int $userid, bool $hasmanage): \stdClass {
        global $DB;

        $widget = $DB->get_record('local_myreports_widgets', ['id' => $widgetid], '*', MUST_EXIST);
        if (!$hasmanage && (int)$widget->userid !== $userid) {
            throw new \required_capability_exception(
                \context_system::instance(),
                'local/myreports:managewidgets',
                'nopermissions',
                ''
            );
        }

        $report = $DB->get_record('local_myreports_reports', ['id' => $widget->reportid], 'shortname', MUST_EXIST);
        $widget->reportkey = $report->shortname;

        return $widget;
    }

    /**
     * Get widget config.
     *
     * @param \stdClass $widget Widget record.
     * @return array
     */
    protected function get_widget_config(\stdClass $widget): array {
        if (empty($widget->configjson)) {
            return [];
        }
        return json_decode($widget->configjson, true) ?: [];
    }
}
