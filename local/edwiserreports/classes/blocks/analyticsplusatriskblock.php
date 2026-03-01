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
 * AnalyticsPlus At Risk (Visual) block.
 *
 * @package     local_edwiserreports
 * @copyright   2024 Wisdmlabs
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_edwiserreports\blocks;

use local_edwiserreports\block_base;
use local_edwiserreports\utility;
use moodle_url;
use context_system;

class analyticsplusatriskblock extends block_base {
    /**
     * Return true if current block is graphical block.
     *
     * @return boolean
     */
    public function is_graphical() {
        return true;
    }

    /**
     * Prepare layout for block.
     *
     * @return object Layout
     */
    public function get_layout() {
        global $CFG;

        // Layout related data.
        $this->layout->id = 'analyticsplusatriskblock';
        $this->layout->name = get_string('analyticsplusatriskblockheader', 'local_edwiserreports');
        $this->layout->info = get_string('analyticsplusatriskblockhelp', 'local_edwiserreports');
        $this->layout->filters = $this->get_filter();

        // Link to existing report page (if allowed).
        $capname = 'report/edwiserreports_analyticsplusatrisk:view';
        if (has_capability($capname, context_system::instance()) || can_view_block($capname)) {
            $this->layout->morelink = new moodle_url($CFG->wwwroot . "/local/edwiserreports/analyticsplusatrisk.php");
        }

        // To add export links.
        $this->layout->downloadlinks = $this->get_block_download_options(true);

        // Add block view in layout.
        $this->layout->blockview = $this->render_block('analyticsplusatriskblock', $this->block);

        // Set block edit capabilities.
        $this->set_block_edit_capabilities($this->layout->id);

        return $this->layout;
    }

    /**
     * Prepare block filters.
     *
     * @return string Rendered filters HTML
     */
    public function get_filter() {
        global $OUTPUT, $USER;

        $courses = $this->get_courses_of_user($USER->id);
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
            'fullname' => get_string('fulllistofcourses'),
            'selected' => true
        ];

        $list = array_merge([$allcourses], array_values($courseoptions));

        return $OUTPUT->render_from_template('local_edwiserreports/blocks/analyticsplusatriskblockfilters', [
            'courses' => $list
        ]);
    }

    /**
     * Get graph data for AnalyticsPlus At Risk block.
     *
     * @param object $filters Filters object
     *
     * @return object
     */
    public function get_data($filters = false) {
        $filters = $filters ?: (object)[];
        $report = new \local_edwiserreports\reports\analyticsplusatrisk();
        $rows = $report->get_data($filters, true);

        $counts = [
            'high' => 0,
            'medium' => 0,
            'low' => 0
        ];

        foreach ($rows as $row) {
            $band = isset($row['riskband']) ? strtolower($row['riskband']) : '';
            if (isset($counts[$band])) {
                $counts[$band]++;
            }
        }

        return (object)[
            'labels' => array_keys($counts),
            'series' => array_values($counts),
            'total' => array_sum($counts)
        ];
    }

    /**
     * Get exportable data for AnalyticsPlus At Risk block.
     *
     * @param  string $filter     Filter to apply on data
     * @param  bool   $filterdata If enabled then filter data
     *
     * @return object
     */
    public function get_exportable_data_block($filter, $filterdata = true) {
        $filter = json_decode($filter);
        if (!$filterdata) {
            $filter->course = 0;
            $filter->riskband = 'all';
            $filter->timewindow = 7;
            $filter->inactivedays = 0;
        }

        return $this->get_data($filter);
    }

    /**
     * Get modal table data based on filters and risk band.
     *
     * @param object $filter   Filters
     * @param string $riskband Selected risk band
     *
     * @return array
     */
    public function get_modal_table($filter, $riskband) {
        $filter = $filter ?: (object)[];
        if (!empty($riskband) && $riskband !== 'all') {
            $filter->riskband = $riskband;
        }

        $report = new \local_edwiserreports\reports\analyticsplusatrisk();
        $rows = $report->get_data($filter, true);

        $header = [
            get_string('learner', 'local_edwiserreports'),
            get_string('email', 'local_edwiserreports'),
            get_string('course', 'local_edwiserreports'),
            get_string('riskband', 'local_edwiserreports'),
            get_string('riskscore', 'local_edwiserreports'),
            get_string('reasons', 'local_edwiserreports')
        ];

        $table = [];
        foreach ($rows as $row) {
            $table[] = [
                $row['learner'],
                $row['email'],
                $row['course'],
                $this->get_riskband_label($row['riskband']),
                $row['riskscore'],
                $row['reasons']
            ];
        }

        return [
            'uniqid' => uniqid('atrisk-'),
            'header' => $header,
            'rows' => $table,
            'searchicon' => utility::image_icon('actions/search'),
            'placeholder' => get_string('searchuser', 'local_edwiserreports')
        ];
    }

    /**
     * Normalize risk band label for display.
     *
     * @param string $band Risk band
     * @return string
     */
    private function get_riskband_label($band) {
        $band = strtolower((string)$band);
        switch ($band) {
            case 'high':
                return get_string('riskbandhigh', 'local_edwiserreports');
            case 'medium':
                return get_string('riskbandmedium', 'local_edwiserreports');
            case 'low':
                return get_string('riskbandlow', 'local_edwiserreports');
            default:
                return s($band);
        }
    }
}
