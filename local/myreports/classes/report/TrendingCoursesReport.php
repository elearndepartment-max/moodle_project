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
 * Trending courses report definition.
 *
 * @package     local_myreports
 * @copyright   2025 Your Name
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_myreports\report;

defined('MOODLE_INTERNAL') || die();

/**
 * TrendingCoursesReport returns course-level metrics for trending analysis.
 */
class TrendingCoursesReport extends BaseReport {
    /** @var string[] */
    protected array $metrics = ['completions', 'timespent', 'grade', 'participation'];

    /**
     * TrendingCoursesReport constructor.
     */
    public function __construct() {
        parent::__construct(
            'trendingcourses',
            get_string('trendingcourses', 'local_myreports'),
            [
                'description' => get_string('trendingcoursesdesc', 'local_myreports'),
                'metrics' => $this->metrics,
            ]
        );
    }

    /**
     * Get dataset grouped by course.
     *
     * @param array $filters Filter parameters.
     * @return array
     */
    public function get_dataset(array $filters = []): array {
        global $DB;

        $limit = isset($filters['limit']) ? (int)$filters['limit'] : 10;
        if ($limit < 1) {
            $limit = 10;
        }

        $params = [];
        $where = 'c.visible = 1';
        if (!empty($filters['categoryid'])) {
            $where .= ' AND c.category = :categoryid';
            $params['categoryid'] = (int)$filters['categoryid'];
        }
        if (!empty($filters['courseid'])) {
            $where .= ' AND c.id = :courseid';
            $params['courseid'] = (int)$filters['courseid'];
        }
        if (!empty($filters['timerange'])) {
            $minlogtime = time() - ((int)$filters['timerange'] * DAYSECS);
            $params['minlogtime'] = $minlogtime;
            $params['mincompletiontime'] = $minlogtime;
        }

        $completiontime = '';
        if (!empty($filters['timerange'])) {
            $completiontime = ' AND cc.timecompleted >= :mincompletiontime';
        }
        $logtime = '';
        if (!empty($filters['timerange'])) {
            $logtime = ' AND l.timecreated >= :minlogtime';
        }

        $sql = "SELECT c.id,
                       c.fullname,
                       COUNT(DISTINCT cc.id) AS completions,
                       0 AS timespent,
                       0 AS grade,
                       COUNT(l.id) AS participation
                  FROM {course} c
             LEFT JOIN {course_completions} cc
                    ON cc.course = c.id
                   AND cc.timecompleted > 0{$completiontime}
             LEFT JOIN {logstore_standard_log} l
                    ON l.courseid = c.id{$logtime}
                 WHERE {$where}
              GROUP BY c.id, c.fullname
              ORDER BY completions DESC, c.fullname ASC";

        $records = $DB->get_records_sql($sql, $params, 0, $limit);
        return array_values($records);
    }

    /**
     * Get supported metrics.
     *
     * @return string[]
     */
    public function get_supported_metrics(): array {
        return $this->metrics;
    }

    /**
     * Get supported chart types for the report.
     *
     * @return string[]
     */
    public function get_supported_chart_types(): array {
        return ['bar', 'column', 'line', 'pie', 'gauge'];
    }

    /**
     * Whether chart export is supported.
     *
     * @return bool
     */
    public function supports_export_chart(): bool {
        return true;
    }

    /**
     * Get default filters.
     *
     * @return array
     */
    public function get_default_filters(): array {
        return [
            'categoryid' => 0,
            'courseid' => 0,
        ];
    }

    /**
     * Get filter schema for the report.
     *
     * @param array $filters Current filters.
     * @return array
     */
    public function get_filter_schema(array $filters = []): array {
        global $DB;

        $categoryid = isset($filters['categoryid']) ? (int)$filters['categoryid'] : 0;
        $courseid = isset($filters['courseid']) ? (int)$filters['courseid'] : 0;

        $categories = [
            [
                'value' => 0,
                'label' => get_string('allcategories', 'moodle'),
                'selected' => $categoryid === 0,
            ],
        ];
        foreach (\core_course_category::make_categories_list() as $id => $name) {
            $categories[] = [
                'value' => (int)$id,
                'label' => format_string($name, true, ['context' => \context_system::instance()]),
                'selected' => (int)$id === $categoryid,
            ];
        }

        $courses = [
            [
                'value' => 0,
                'label' => get_string('fulllistofcourses'),
                'selected' => $courseid === 0,
            ],
        ];
        $courserecords = $DB->get_records('course', ['visible' => 1], 'fullname ASC', 'id,fullname,category');
        foreach ($courserecords as $course) {
            if ($categoryid > 0 && (int)$course->category !== $categoryid) {
                continue;
            }
            $courses[] = [
                'value' => (int)$course->id,
                'label' => format_string($course->fullname, true, ['context' => \context_system::instance()]),
                'selected' => (int)$course->id === $courseid,
            ];
        }

        return [
            'categories' => $categories,
            'courses' => $courses,
        ];
    }

    /**
     * Get default graph configuration.
     *
     * @return array
     */
    public function get_default_graph_config(): array {
        return [
            'type' => 'bar',
            'limit' => 10,
            'orderby' => 'completions',
            'order' => 'DESC',
            'metrics' => ['completions'],
        ];
    }

    /**
     * Get default widget configuration.
     *
     * @return array
     */
    public function get_default_widget_config(): array {
        return [
            'title' => get_string('trendingcourses', 'local_myreports'),
            'size' => 'medium',
            'display' => 'chart',
        ];
    }

    /**
     * Build chart payload for the report.
     *
     * @param array $config Widget configuration.
     * @return array
     */
    public function build_payload(array $config = []): array {
        $limit = isset($config['limit']) ? (int)$config['limit'] : 10;
        $filters = $config['filters'] ?? [];
        if (!empty($config['timerange'])) {
            $filters['timerange'] = (int)$config['timerange'];
        }
        $filters['limit'] = $limit;
        $dataset = $this->get_dataset($filters);

        $labels = [];
        $values = [];
        $metric = $config['metric'] ?? 'completions';
        foreach ($dataset as $row) {
            $labels[] = $row->fullname;
            $values[] = (int)($row->{$metric} ?? 0);
        }

        return [
            'type' => $config['charttype'] ?? 'bar',
            'labels' => $labels,
            'data' => $values,
            'metric' => $metric,
        ];
    }

    /**
     * Build export rows based on config.
     *
     * @param array $config Widget configuration.
     * @return array{fields: array, data: array}
     */
    public function build_export_rows(array $config): array {
        $limit = isset($config['limit']) ? (int)$config['limit'] : 10;
        $filters = $config['filters'] ?? [];
        if (!empty($config['timerange'])) {
            $filters['timerange'] = (int)$config['timerange'];
        }
        $filters['limit'] = $limit;
        $dataset = $this->get_dataset($filters);

        $metric = $config['metric'] ?? 'completions';
        $metriclabel = get_string('metric_' . $metric, 'block_myreportdashboard');

        $fields = [
            get_string('course'),
            $metriclabel,
        ];
        $data = [];

        foreach ($dataset as $row) {
            $data[] = [
                $row->fullname,
                (int)($row->{$metric} ?? 0),
            ];
        }

        return [
            'fields' => $fields,
            'data' => $data,
        ];
    }

    /**
     * Build view data (payload + table rows) using a single dataset.
     *
     * @param array $config Widget configuration.
     * @return array{payload: array, fields: array, data: array}
     */
    public function build_view_data(array $config): array {
        $limit = isset($config['limit']) ? (int)$config['limit'] : 10;
        $filters = $config['filters'] ?? [];
        if (!empty($config['timerange'])) {
            $filters['timerange'] = (int)$config['timerange'];
        }
        $filters['limit'] = $limit;
        $dataset = $this->get_dataset($filters);

        $metric = $config['metric'] ?? 'completions';
        $labels = [];
        $values = [];
        $rows = [];

        foreach ($dataset as $row) {
            $labels[] = $row->fullname;
            $value = (int)($row->{$metric} ?? 0);
            $values[] = $value;
            $rows[] = [$row->fullname, $value];
        }

        return [
            'payload' => [
                'type' => $config['charttype'] ?? 'bar',
                'labels' => $labels,
                'data' => $values,
                'metric' => $metric,
            ],
            'fields' => [
                get_string('course'),
                get_string('metric_' . $metric, 'block_myreportdashboard'),
            ],
            'data' => $rows,
        ];
    }
}
