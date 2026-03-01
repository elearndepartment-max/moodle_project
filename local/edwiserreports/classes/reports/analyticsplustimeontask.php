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
 * AnalyticsPlus Time on Task report page.
 *
 * @package     local_edwiserreports
 * @category    reports
 * @author      Yogesh Shirsath
 * @copyright   2022 Wisdmlabs <support@wisdmlabs.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_edwiserreports\reports;

defined('MOODLE_INTERNAL') || die;

use moodle_exception;
use html_writer;
use moodle_url;

// Requiring constants.
require_once($CFG->dirroot . '/local/edwiserreports/classes/constants.php');

class analyticsplustimeontask extends base {
    /**
     * Get Breadcrumbs for AnalyticsPlus Time on Task.
     *
     * @return array
     */
    public function get_breadcrumb() {
        return array(
            'items' => array(
                array(
                    'item' => html_writer::link(
                        new moodle_url(
                            "/local/edwiserreports/allcoursessummary.php",
                        ),
                        get_string('allcoursessummary', 'local_edwiserreports'),
                        array(
                            'style' => 'margin-left: 0.5rem;'
                        )
                    )
                ),
                array(
                    'item' => get_string('analyticsplustimeontask', 'local_edwiserreports')
                )
            )
        );
    }

    /**
     * Get filter data.
     *
     * @param  int   $activecourse Active course from url.
     * @return array
     */
    public function get_filter($activecourse) {
        $courses = $this->bb->get_courses_of_user();
        unset($courses[SITEID]);

        $courseoptions = [];
        foreach ($courses as $course) {
            $courseoptions[(int)$course->id] = $course;
            $courseoptions[(int)$course->id]->fullname = format_string(
                $course->fullname,
                true,
                ['context' => \context_system::instance()]
            );
        }

        $allcourses = (object)[
            'id' => 0,
            'fullname' => get_string('fulllistofcourses')
        ];

        if ($activecourse != 0 && !isset($courseoptions[$activecourse])) {
            throw new moodle_exception('invalidcourse', 'core_error');
        }

        if ($activecourse == 0) {
            $allcourses->selected = true;
        } else {
            $courseoptions[$activecourse]->selected = true;
        }

        $list = array_merge([$allcourses], array_values($courseoptions));

        return [
            'activecourse' => $activecourse,
            'courses' => $list
        ];
    }

    /**
     * Get data for table/export.
     *
     * @param object  $filters  Filters object
     * @param boolean $table    True if need data for table.
     *
     * @return array
     */
    public function get_data($filters, $table = true) {
        global $DB;

        $courseid = isset($filters->course) ? (int)$filters->course : 0;
        $rtl = isset($filters->dir) && $filters->dir == 'rtl' ? 1 : 0;

        $courses = $this->bb->get_courses_of_user();
        unset($courses[SITEID]);

        if ($courseid != 0 && !isset($courses[$courseid])) {
            throw new moodle_exception('invalidcourse', 'core_error');
        }

        if (empty($courses)) {
            return [];
        }

        $since = gmdate('Y-m-d', time() - (7 * 86400));
        $params = ['since' => $since];
        $where = '';

        if ($courseid != 0) {
            $where = " AND d.courseid = :courseid ";
            $params['courseid'] = $courseid;
        } else {
            $courseids = array_keys($courses);
            list($insql, $inparams) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'c');
            $where = " AND d.courseid $insql ";
            $params = array_merge($params, $inparams);
        }

        $rows = $DB->get_records_sql("
            SELECT d.courseid, c.fullname AS coursename,
                   SUM(d.activesec) AS activesec, SUM(d.eventscount) AS events
              FROM {ap_user_course_daily} d
              JOIN {course} c ON c.id = d.courseid
             WHERE d.day >= :since
                   $where
          GROUP BY d.courseid, c.fullname
          ORDER BY activesec DESC
             LIMIT 100
        ", $params);

        $response = [];
        if (!$table) {
            $header = [
                get_string('course'),
                get_string('activehours', 'local_edwiserreports'),
                get_string('events', 'local_edwiserreports')
            ];
            if ($rtl) {
                $header = array_reverse($header);
            }
            $response[] = $header;
        }

        foreach ($rows as $row) {
            $data = [
                'course' => format_string($row->coursename, true, ['context' => \context_system::instance()]),
                'activehours' => round(((int)$row->activesec) / 3600, 2),
                'events' => (int)$row->events
            ];
            if ($table) {
                $response[] = $data;
            } else {
                $line = array_values($data);
                if ($rtl) {
                    $line = array_reverse($line);
                }
                $response[] = $line;
            }
        }

        return $response;
    }

    /**
     * Get exportable data report.
     *
     * @param string    $filter     Filter to apply on data
     * @param bool      $filterdata If true then only filtered data will be export`
     *
     * @return array Returning filtered exported data
     */
    public static function get_exportable_data_report($filter, $filterdata) {
        $filter = json_decode($filter);
        if (!$filterdata) {
            $filter->course = 0;
        }
        $obj = new self();
        return (object) [
            'data' => $obj->get_data($filter, false),
            'options' => [
                'format' => 'a4',
                'orientation' => 'p',
            ]
        ];
    }
}
