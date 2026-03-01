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
 * Upgrade steps for local_myreports.
 *
 * @package    local_myreports
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Execute local_myreports upgrade steps.
 *
 * @param int $oldversion Old version.
 * @return bool
 */
function xmldb_local_myreports_upgrade(int $oldversion): bool {
    global $DB, $USER;

    $dbman = $DB->get_manager();

    if ($oldversion < 2025030801) {
        $table = new xmldb_table('local_myreports_widgets');

        $userid = new xmldb_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, 0, 'id');
        if (!$dbman->field_exists($table, $userid)) {
            $dbman->add_field($table, $userid);
        }

        $visible = new xmldb_field('visible', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, 1, 'configjson');
        if (!$dbman->field_exists($table, $visible)) {
            $dbman->add_field($table, $visible);
        }

        $index = new xmldb_index('ix_userid', XMLDB_INDEX_NOTUNIQUE, ['userid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        upgrade_plugin_savepoint(true, 2025030801, 'local', 'myreports');
    }

    if ($oldversion < 2025030802) {
        $report = $DB->get_record('local_myreports_reports', ['shortname' => 'trendingcourses']);
        if (!$report) {
            $report = (object)[
                'name' => get_string('trendingcourses', 'local_myreports'),
                'shortname' => 'trendingcourses',
                'description' => get_string('trendingcoursesdesc', 'local_myreports'),
                'enabled' => 1,
                'timecreated' => time(),
                'timemodified' => time(),
            ];
            $report->id = $DB->insert_record('local_myreports_reports', $report);
        }

        if (!empty($USER->id) && !isguestuser($USER)) {
            $haswidgets = $DB->record_exists('local_myreports_widgets', ['userid' => $USER->id]);
            if (!$haswidgets) {
                $config = [
                    'charttype' => 'bar',
                    'metric' => 'completions',
                    'timerange' => 30,
                    'filters' => [],
                ];
                $widget = (object)[
                    'userid' => $USER->id,
                    'reportid' => $report->id,
                    'name' => get_string('trendingcourses', 'local_myreports'),
                    'position' => '1',
                    'configjson' => json_encode($config),
                    'visible' => 1,
                    'sortorder' => 1,
                    'timecreated' => time(),
                    'timemodified' => time(),
                ];
                $DB->insert_record('local_myreports_widgets', $widget);
            }
        }

        upgrade_plugin_savepoint(true, 2025030802, 'local', 'myreports');
    }

    return true;
}
