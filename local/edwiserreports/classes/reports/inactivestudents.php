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
 * Inactive Students report page.
 *
 * @package     local_edwiserreports
 * @category    reports
 * @author      Yogesh Shirsath
 * @copyright   2026 Wisdmlabs <support@wisdmlabs.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_edwiserreports\reports;

defined('MOODLE_INTERNAL') || die;

use local_edwiserreports\utility;
use core_course_category;
use moodle_exception;
use html_writer;
use moodle_url;

// Requiring constants.
require_once($CFG->dirroot . '/local/edwiserreports/classes/constants.php');

class inactivestudents extends base {
    /**
     * Get Breadcrumbs for inactive students report.
     * @return object Breadcrumbs for inactive students report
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
                    'item' => get_string('inactivestudents', 'local_edwiserreports')
                )
            )
        );
    }

    /**
     * Get filter data
     *
     * @param  int      $activecourse Active course from url.
     * @return array
     */
    public function get_filter($activecourse) {
        $courses = $this->bb->get_courses_of_user();
        unset($courses[SITEID]);

        if ($activecourse == 0) {
            $activecourse = reset($courses)->id;
        }

        // Invalid course.
        if (!isset($courses[$activecourse])) {
            throw new moodle_exception('invalidcourse', 'core_error');
        }
        $courses[$activecourse]->selected = 'selected';

        $categories = core_course_category::make_categories_list();
        $coursecategories = [];
        foreach ($categories as $id => $name) {
            $coursecategories[$id] = [
                'id' => $id,
                'name' => format_string($name, true, ['context' => \context_system::instance()]),
                'visible' => false,
                'courses' => []
            ];
        }
        foreach ($courses as $id => $course) {
            $courselist[$course->id] = $course;
            $courselist[$course->id]->fullname = format_string($course->fullname, true, ['context' => \context_system::instance()]);
            $coursecategories[$course->category]['visible'] = true;
            $coursecategories[$course->category]['courses'][] = $course;
        }

        return [
            'activecourse' => $activecourse,
            'courses' => $courses,
            'coursecategories' => array_values($coursecategories),
            'groups' => $this->bb->get_groups($activecourse)
        ];
    }

    /**
     * Get users for table with filters.
     *
     * @param object $filters Filters
     *
     * @return array
     */
    public function get_users($filters, $tablename = 'tmp_is_uf') {
        global $DB;
        $userid = $this->bb->get_current_user();

        // User fields.
        $fields = 'u.id, ' . $DB->sql_fullname("u.firstname", "u.lastname") . ' AS fullname';

        // All users.
        $allusers = $this->bb->get_user_from_cohort_course_group(0, $filters->course, $filters->group, $userid);

        // User temporary table.
        $usertable = utility::create_temp_table($tablename, array_keys($allusers));

        $params = [];
        $condition = "";
        $conditions = [];

        if (isset($filters->enrolment) && $filters->enrolment !== 'all') {
            list($starttime, $endtime) = $this->bb->get_date_range($filters->enrolment);
            $conditions['enrolment'] = 'floor(ue.timestart / 86400) between :starttime AND :endtime';
            $params['starttime'] = floor($starttime / 86400);
            $params['endtime'] = floor($endtime / 86400);
        }

        if (!empty($conditions)) {
            $condition = " WHERE " . implode(" AND ", $conditions);
        } else {
            // Drop temporary table.
            utility::drop_temp_table($usertable);
            return $allusers;
        }

        $sql = "SELECT DISTINCT $fields
                  FROM {{$usertable}} ut
                  JOIN {user_enrolments} ue ON ue.userid = ut.tempid
                  JOIN {enrol} e ON ue.enrolid = e.id AND e.courseid = :course
                  JOIN {user} u ON ue.userid = u.id
                  $condition";
        $params['course'] = $filters->course;
        $users = $DB->get_records_sql($sql, $params);

        // Drop temporary table.
        utility::drop_temp_table($usertable);
        return $users;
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

        // Invalid course.
        if ($filters->course == 0 || !$course = $DB->get_record('course', ['id' => $filters->course])) {
            throw new moodle_exception('invalidcourse', 'core_error');
        }

        $inactivitydays = isset($filters->inactivitydays) ? (int) $filters->inactivitydays : 30;
        if ($inactivitydays < 1) {
            $inactivitydays = 30;
        }
        $now = time();
        $cutoff = $now - ($inactivitydays * LOCAL_SITEREPORT_ONEDAY);

        $users = $this->get_users($filters, 'tmp_is_uf1');
        if (empty($users)) {
            return [];
        }

        // Temporary users table.
        $userstable = utility::create_temp_table('tmp_is_u', array_keys($users));

        $fullname = $DB->sql_fullname("u.firstname", "u.lastname") . ' fullname';
        $sql = "SELECT u.id,
                       $fullname,
                       u.email,
                       ula.timeaccess
                  FROM {{$userstable}} ut
                  JOIN {user} u ON ut.tempid = u.id
             LEFT JOIN {user_lastaccess} ula
                    ON ula.userid = u.id AND ula.courseid = :courseid
                 WHERE (ula.timeaccess IS NULL OR ula.timeaccess < :cutoff)
              ORDER BY ula.timeaccess ASC";
        $params = [
            'courseid' => $filters->course,
            'cutoff' => $cutoff
        ];
        $records = $DB->get_records_sql($sql, $params);

        $response = [];
        if (!$table) {
            $response[] = [
                get_string('learner', 'local_edwiserreports'),
                get_string('email', 'local_edwiserreports'),
                get_string('lastaccess', 'local_edwiserreports'),
                get_string('daysinactive', 'local_edwiserreports')
            ];
        }

        foreach ($records as $user) {
            $timeaccess = empty($user->timeaccess) ? null : (int) $user->timeaccess;
            $daysinactive = $timeaccess ? (int) floor(($now - $timeaccess) / LOCAL_SITEREPORT_ONEDAY) : null;
            if ($table) {
                $response[] = [
                    'learner' => $user->fullname,
                    'email' => $user->email,
                    'lastaccess' => $timeaccess ? $timeaccess : 0,
                    'daysinactive' => $daysinactive
                ];
            } else {
                $response[] = [
                    $user->fullname,
                    $user->email,
                    $timeaccess ? date("d M Y", $timeaccess) : '-',
                    $daysinactive === null ? '-' : $daysinactive
                ];
            }
        }

        // Drop temporary tables.
        utility::drop_temp_table($userstable);
        if ($table) {
            return $response;
        }

        return [
            'data' => $response,
            'course' => format_string($course->fullname, true, ['context' => \context_system::instance()])
        ];
    }

    /**
     * Get exportable data report for inactive students.
     *
     * @param string    $filter     Filter to apply on data
     * @param bool      $filterdata If true then only filtered data will be export`
     *
     * @return array                Returning filtered exported data
     */
    public static function get_exportable_data_report($filter, $filterdata) {
        $filter = json_decode($filter);
        if (!$filterdata) {
            $filter['group'] = 0;
            $filter['enrolment'] = 'all';
        }
        if (!isset($filter->inactivitydays) || (int) $filter->inactivitydays < 1) {
            $filter->inactivitydays = 30;
        }
        $obj = new self();
        $data = $obj->get_data($filter, false);
        $content = get_string('course') . ': ' . format_string($data['course'], true, ['context' => \context_system::instance()]);

        return (object) [
            'data' => $data['data'],
            'options' => [
                'content' => $content,
                'format' => 'a4',
                'orientation' => 'l',
            ]
        ];
    }
}
