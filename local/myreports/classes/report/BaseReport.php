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
 * Base report definition.
 *
 * @package     local_myreports
 * @copyright   2025 Your Name
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_myreports\report;

defined('MOODLE_INTERNAL') || die();

/**
 * BaseReport provides shared metadata for report definitions.
 */
abstract class BaseReport {
    /** @var string Report unique key. */
    protected string $key;

    /** @var string Human readable name. */
    protected string $name;

    /** @var array Report configuration. */
    protected array $config;

    /**
     * BaseReport constructor.
     *
     * @param string $key Report unique key.
     * @param string $name Report name.
     * @param array $config Report configuration.
     */
    public function __construct(string $key, string $name, array $config = []) {
        $this->key = $key;
        $this->name = $name;
        $this->config = $config;
    }

    /**
     * Get report key.
     *
     * @return string
     */
    public function get_key(): string {
        return $this->key;
    }

    /**
     * Get report name.
     *
     * @return string
     */
    public function get_name(): string {
        return $this->name;
    }

    /**
     * Get report configuration.
     *
     * @return array
     */
    public function get_config(): array {
        return $this->config;
    }

    /**
     * Get default filters for the report.
     *
     * @return array
     */
    public function get_default_filters(): array {
        return [];
    }

    /**
     * Get filter schema for the report.
     *
     * @param array $filters Current filters.
     * @return array
     */
    public function get_filter_schema(array $filters = []): array {
        return [];
    }

    /**
     * Get supported chart types for the report.
     *
     * @return string[]
     */
    public function get_supported_chart_types(): array {
        return ['bar', 'column', 'line', 'pie', 'gauge'];
    }

    /**
     * Whether chart export is supported.
     *
     * @return bool
     */
    public function supports_export_chart(): bool {
        return false;
    }

    /**
     * Build export rows based on config.
     *
     * @param array $config Widget configuration.
     * @return array{fields: array, data: array}
     */
    public function build_export_rows(array $config): array {
        return [
            'fields' => [],
            'data' => [],
        ];
    }

    /**
     * Build view data (payload + table rows) for the report.
     *
     * @param array $config Widget configuration.
     * @return array{payload: array, fields: array, data: array}
     */
    public function build_view_data(array $config): array {
        $payload = $this->build_payload($config);
        $export = $this->build_export_rows($config);

        return [
            'payload' => $payload,
            'fields' => $export['fields'],
            'data' => $export['data'],
        ];
    }
}
