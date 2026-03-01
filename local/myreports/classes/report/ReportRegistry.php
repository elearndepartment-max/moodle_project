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
 * Report registry to store report definitions.
 *
 * @package     local_myreports
 * @copyright   2025 Your Name
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_myreports\report;

defined('MOODLE_INTERNAL') || die();

/**
 * ReportRegistry stores report definitions for lookup.
 */
class ReportRegistry {
    /** @var BaseReport[] */
    protected array $reports = [];

    /**
     * ReportRegistry constructor.
     *
     * @param bool $registerdefaults Whether to register default reports.
     */
    public function __construct(bool $registerdefaults = true) {
        if ($registerdefaults) {
            $this->register_default_reports();
        }
    }

    /**
     * Register a report definition.
     *
     * @param BaseReport $report Report definition.
     * @return void
     */
    public function register(BaseReport $report): void {
        $this->reports[$report->get_key()] = $report;
    }

    /**
     * Get a report definition by key.
     *
     * @param string $key Report key.
     * @return BaseReport|null
     */
    public function get(string $key): ?BaseReport {
        return $this->reports[$key] ?? null;
    }

    /**
     * Get all report definitions.
     *
     * @return BaseReport[]
     */
    public function all(): array {
        return array_values($this->reports);
    }

    /**
     * Get enabled reports based on database records.
     *
     * @return BaseReport[]
     */
    public function get_enabled_reports(): array {
        global $DB;

        $enabled = [];
        $records = $DB->get_records('local_myreports_reports', ['enabled' => 1], '', 'id,shortname');
        foreach ($records as $record) {
            $report = $this->get($record->shortname);
            if ($report) {
                $enabled[] = $report;
            }
        }

        return $enabled;
    }

    /**
     * Register default reports bundled with the plugin.
     *
     * @return void
     */
    protected function register_default_reports(): void {
        $this->register(new TrendingCoursesReport());
    }
}
