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
 * Block layout and ajax service methods are defined in this file.
 *
 * @package     local_edwiserreports
 * @author      Yogesh Shirsath
 * @copyright   2022 wisdmlabs <support@wisdmlabs.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_edwiserreports\blocks;

use moodle_url;

/**
 * Class Time Spent on Course (New UI). Uses base block logic.
 */
class timespentoncourseblockv2 extends timespentoncourseblock {
    /**
     * Prepare layout for Time Spent on Course (New UI).
     *
     * @return object Layout object
     */
    public function get_layout() {
        global $CFG;

        // Layout related data.
        $this->layout->id = 'timespentoncourseblockv2';
        $this->layout->name = get_string('timespentoncoursev2header', 'local_edwiserreports');
        $this->layout->info = get_string('timespentoncourseblockhelp', 'local_edwiserreports');
        $this->layout->filters = $this->get_filter();
        $this->layout->filter = 'last7days-0-0-0-0';
        $this->layout->morelink = new moodle_url($CFG->wwwroot . "/local/edwiserreports/studentengagement.php");

        // To add export links.
        $this->layout->downloadlinks = $this->get_block_download_options(true);

        // Pass link to template and remove default footer link.
        $this->block->morelink = $this->layout->morelink;
        $this->block->coursecount = 0;
        $this->layout->morelink = false;

        // Add block view in layout.
        $this->layout->blockview = $this->render_block('timespentoncoursev2block', $this->block);

        // Set block edit capabilities.
        $this->set_block_edit_capabilities($this->layout->id);

        // Return blocks layout.
        return $this->layout;
    }
}
