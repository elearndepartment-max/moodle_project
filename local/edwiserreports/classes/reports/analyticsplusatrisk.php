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
 * AnalyticsPlus At Risk report page.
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

class analyticsplusatrisk extends base {
    /**
     * Get Breadcrumbs for AnalyticsPlus At Risk.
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
                    'item' => get_string('analyticsplusatrisk', 'local_edwiserreports')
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
        $riskband = isset($filters->riskband) ? (string)$filters->riskband : 'all';
        $timewindow = isset($filters->timewindow) ? (int)$filters->timewindow : 7;
        $inactivedays = isset($filters->inactivedays) ? (int)$filters->inactivedays : 0;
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
            $where = " AND r.courseid = :courseid ";
            $params['courseid'] = $courseid;
        } else {
            $courseids = array_keys($courses);
            list($insql, $inparams) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'c');
            $where = " AND r.courseid $insql ";
            $params = array_merge($params, $inparams);
        }

        if ($riskband !== 'all') {
            $where .= " AND r.riskband = :riskband ";
            $params['riskband'] = $riskband;
        }

        if ($timewindow > 0) {
            $where .= " AND r.scoredat >= :minscoredat ";
            $params['minscoredat'] = time() - ($timewindow * 86400);
        }

        $rows = $DB->get_records_sql("
            SELECT r.*, u.firstname, u.lastname, u.email, c.fullname AS coursename
              FROM {ap_risk_user_course} r
              JOIN {user} u ON u.id = r.userid
              JOIN {course} c ON c.id = r.courseid
             WHERE u.deleted = 0
                   $where
          ORDER BY r.riskscore DESC, r.scoredat DESC
             LIMIT 200
        ", $params);

        $response = [];
        if (!$table) {
            $header = [
                get_string('learner', 'local_edwiserreports'),
                get_string('course'),
                get_string('riskscore', 'local_edwiserreports'),
                get_string('riskband', 'local_edwiserreports'),
                get_string('reasons', 'local_edwiserreports'),
                get_string('details', 'local_edwiserreports')
            ];
            if ($rtl) {
                $header = array_reverse($header);
            }
            $response[] = $header;
        }

        foreach ($rows as $row) {
            $drivers = json_decode($row->driversjson ?? '{}', true) ?: [];
            $reasons = isset($drivers['main_reasons'])
                ? implode(', ', $drivers['main_reasons'])
                : '';

            $details = [];
            if ($inactivedays > 0) {
                $inactive = isset($drivers['last_activity_days']) ? (int)$drivers['last_activity_days'] : null;
                if ($inactive === null || $inactive < $inactivedays) {
                    continue;
                }
            }
            if (isset($drivers['last_activity_days'])) {
                $details[] = get_string('detail_inactive_days', 'local_edwiserreports', (int)$drivers['last_activity_days']);
            }
            if (isset($drivers['completion_pct'])) {
                $details[] = get_string('detail_completion', 'local_edwiserreports', (float)$drivers['completion_pct']);
            }
            if (isset($drivers['grade_pct'])) {
                $details[] = get_string('detail_grade', 'local_edwiserreports', (float)$drivers['grade_pct']);
            }
            if (isset($drivers['active_sec_7d'])) {
                $details[] = get_string(
                    'detail_active_7d',
                    'local_edwiserreports',
                    round(((int)$drivers['active_sec_7d']) / 60, 1)
                );
            }

            $data = [
                'learner' => fullname((object)['firstname' => $row->firstname, 'lastname' => $row->lastname]),
                'course' => format_string($row->coursename, true, ['context' => \context_system::instance()]),
                'riskscore' => (int)$row->riskscore,
                'riskband' => s($row->riskband),
                'reasons' => s($reasons),
                'details' => s(implode(' | ', $details)),
                'email' => $row->email
            ];
            if ($table) {
                $response[] = $data;
            } else {
                $line = [
                    $data['learner'],
                    $data['course'],
                    $data['riskscore'],
                    $data['riskband'],
                    $data['reasons'],
                    $data['details']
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
