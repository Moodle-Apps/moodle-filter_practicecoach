<?php
// This file is part of Practice Coach for Moodle - https://moodle.org/
//
// Practice Coach is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Practice Coach is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Practice Coach.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin version and maturity metadata.
 *
 * @package    filter_practicecoach
 * @copyright  2026 Practice Coach Contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->version   = 2026081301;
$plugin->requires  = 2024042200; // Moodle 4.5 LTS.
$plugin->supported = [405, 500];
$plugin->maturity  = MATURITY_STABLE;
$plugin->release   = '1.0.0';
$plugin->component = 'filter_practicecoach';
