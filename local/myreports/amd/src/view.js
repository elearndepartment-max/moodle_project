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
 * View page initializer for My Reports.
 *
 * @module     local_myreports/view
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['jquery', 'block_myreportdashboard/charts'], function ($, charts) {
    const SELECTOR = {
        CANVAS: '.local-myreports-view canvas[data-payload]',
    };

    const parsePayload = (value) => {
        if (!value) {
            return null;
        }
        try {
            return JSON.parse(value);
        } catch (e) {
            return null;
        }
    };

    const init = () => {
        const canvas = $(SELECTOR.CANVAS).get(0);
        if (!canvas) {
            return;
        }
        const payload = parsePayload($(canvas).attr('data-payload'));
        if (!payload) {
            return;
        }
        charts.render(canvas, payload);
    };

    return {init};
});
