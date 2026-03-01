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
 * Dashboard data provider for My Report Dashboard.
 *
 * @package    block_myreportdashboard
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_myreportdashboard;

defined('MOODLE_INTERNAL') || die();

use local_myreports\widget\WidgetService;

/**
 * Manager provides dashboard widgets for the current user.
 */
class manager {
    /**
     * Get placeholder widgets for a user.
     *
     * @param int $userid User id.
     * @return array[]
     */
    public static function get_user_widgets(int $userid): array {
        $service = new WidgetService();
        return $service->get_user_widgets($userid, false);
    }
}
