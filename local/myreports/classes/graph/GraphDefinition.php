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
 * Graph definition model.
 *
 * @package     local_myreports
 * @copyright   2025 Your Name
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_myreports\graph;

defined('MOODLE_INTERNAL') || die();

/**
 * GraphDefinition stores metadata for a graph.
 */
class GraphDefinition {
    /** @var string */
    protected string $name;

    /** @var string */
    protected string $type;

    /** @var array */
    protected array $config;

    /**
     * GraphDefinition constructor.
     *
     * @param string $name Graph name.
     * @param string $type Graph type.
     * @param array $config Graph configuration.
     */
    public function __construct(string $name, string $type, array $config = []) {
        $this->name = $name;
        $this->type = $type;
        $this->config = $config;
    }

    /**
     * Get graph name.
     *
     * @return string
     */
    public function get_name(): string {
        return $this->name;
    }

    /**
     * Get graph type.
     *
     * @return string
     */
    public function get_type(): string {
        return $this->type;
    }

    /**
     * Get graph configuration.
     *
     * @return array
     */
    public function get_config(): array {
        return $this->config;
    }
}
