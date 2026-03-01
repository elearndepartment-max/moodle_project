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
 * Block definition for My Report Dashboard.
 *
 * @package    block_myreportdashboard
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

class block_myreportdashboard extends block_base {
    /**
     * Initialize the block.
     *
     * @return void
     */
    public function init(): void {
        $this->title = get_string('pluginname', 'block_myreportdashboard');
    }

    /**
     * Get the block contents.
     *
     * @return stdClass
     */
    public function get_content(): stdClass {
        global $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $url = new moodle_url('/blocks/myreportdashboard/dashboard.php');
        $link = html_writer::link($url, get_string('viewdashboard', 'block_myreportdashboard'));

        $this->content->text = html_writer::div($link, 'myreportdashboard-link');
        $this->content->footer = '';

        return $this->content;
    }
}
