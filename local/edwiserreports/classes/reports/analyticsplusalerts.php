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
 * AnalyticsPlus Alerts report page.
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

class analyticsplusalerts extends base {
    /**
     * Get Breadcrumbs for AnalyticsPlus Alerts.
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
                    'item' => get_string('analyticsplusalerts', 'local_edwiserreports')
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
        global $DB;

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
            'fullname' => get_string('allmycourses', 'local_edwiserreports')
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

        $alerttypes = [];
        if (!empty($courses)) {
            $courseids = array_keys($courses);
            list($insql, $inparams) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'c');
            $rules = $DB->get_records_sql(
                "SELECT id, name
                   FROM {ap_alert_rule}
                  WHERE courseid = 0 OR courseid $insql
               ORDER BY name",
                $inparams
            );
            foreach ($rules as $rule) {
                $alerttypes[] = (object)[
                    'id' => (int)$rule->id,
                    'name' => $rule->name
                ];
            }
        }

        return [
            'activecourse' => $activecourse,
            'courses' => $list,
            'alerttypes' => $alerttypes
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
        $status = isset($filters->status) ? (string)$filters->status : 'all';
        $type = isset($filters->type) ? (string)$filters->type : 'all';
        $enrolment = isset($filters->enrolment) ? (string)$filters->enrolment : 'all';
        $rtl = isset($filters->dir) && $filters->dir == 'rtl' ? 1 : 0;

        $courses = $this->bb->get_courses_of_user();
        unset($courses[SITEID]);

        if ($courseid != 0 && !isset($courses[$courseid])) {
            throw new moodle_exception('invalidcourse', 'core_error');
        }

        if (empty($courses)) {
            return [];
        }

        $params = [];
        $where = '';

        if ($courseid != 0) {
            $where = " AND a.courseid = :courseid ";
            $params['courseid'] = $courseid;
        } else {
            $courseids = array_keys($courses);
            list($insql, $inparams) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'c');
            $where = " AND a.courseid $insql ";
            $params = array_merge($params, $inparams);
        }

        if ($status !== 'all') {
            $where .= " AND a.status = :status ";
            $params['status'] = $status;
        }

        if ($type !== 'all') {
            $where .= " AND a.ruleid = :ruleid ";
            $params['ruleid'] = (int)$type;
        }

        if ($enrolment !== 'all') {
            list($starttime, $endtime) = $this->bb->get_date_range($enrolment);
            $where .= " AND a.timecreated BETWEEN :starttime AND :endtime ";
            $params['starttime'] = $starttime;
            $params['endtime'] = $endtime;
        }

        $rows = $DB->get_records_sql("
            SELECT a.*, u.firstname, u.lastname, u.email, c.fullname AS coursename, r.name AS rulename
              FROM {ap_alert_event} a
              JOIN {user} u ON u.id = a.userid
              JOIN {course} c ON c.id = a.courseid
              JOIN {ap_alert_rule} r ON r.id = a.ruleid
             WHERE u.deleted = 0
                   $where
          ORDER BY a.timecreated DESC
             LIMIT 200
        ", $params);

        $response = [];
        if (!$table) {
            $header = [
                get_string('alerttime', 'local_edwiserreports'),
                get_string('alertrule', 'local_edwiserreports'),
                get_string('learner', 'local_edwiserreports'),
                get_string('course'),
                get_string('alertseverity', 'local_edwiserreports'),
                get_string('alertstatus', 'local_edwiserreports'),
                get_string('reasons', 'local_edwiserreports')
            ];
            if ($rtl) {
                $header = array_reverse($header);
            }
            $response[] = $header;
        }

        foreach ($rows as $row) {
            $drivers = json_decode($row->driversjson ?? '{}', true) ?: [];
            $reasons = isset($drivers['reasons']) ? implode('; ', $drivers['reasons']) : '';

            $data = [
                'time' => userdate($row->timecreated),
                'rule' => s($row->rulename),
                'learner' => fullname((object)['firstname' => $row->firstname, 'lastname' => $row->lastname]),
                'course' => format_string($row->coursename, true, ['context' => \context_system::instance()]),
                'severity' => s($row->severity),
                'status' => s($row->status),
                'reasons' => s($reasons),
                'email' => $row->email
            ];
            if ($table) {
                $response[] = $data;
            } else {
                $line = [
                    $data['time'],
                    $data['rule'],
                    $data['learner'],
                    $data['course'],
                    $data['severity'],
                    $data['status'],
                    $data['reasons']
                ];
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
            $filter->status = 'all';
            $filter->type = 'all';
            $filter->enrolment = 'all';
        }
        $obj = new self();
        return (object) [
            'data' => $obj->get_data($filter, false),
            'options' => [
                'format' => 'a4',
                'orientation' => 'l',
            ]
        ];
    }
}
