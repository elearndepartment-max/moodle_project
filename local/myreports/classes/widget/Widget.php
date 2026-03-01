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
 * Widget definition model.
 *
 * @package     local_myreports
 * @copyright   2025 Your Name
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_myreports\widget;

defined('MOODLE_INTERNAL') || die();

/**
 * Widget stores metadata for a widget.
 */
class Widget {
    /** @var string */
    protected string $name;

    /** @var string */
    protected string $position;

    /** @var array */
    protected array $config;

    /**
     * Widget constructor.
     *
     * @param string $name Widget name.
     * @param string $position Widget position.
     * @param array $config Widget configuration.
     */
    public function __construct(string $name, string $position, array $config = []) {
        $this->name = $name;
        $this->position = $position;
        $this->config = $config;
    }

    /**
     * Get widget name.
     *
     * @return string
     */
    public function get_name(): string {
        return $this->name;
    }

    /**
     * Get widget position.
     *
     * @return string
     */
    public function get_position(): string {
        return $this->position;
    }

    /**
     * Get widget configuration.
     *
     * @return array
     */
    public function get_config(): array {
        return $this->config;
    }
}
