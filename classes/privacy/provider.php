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

namespace filter_practicecoach\privacy;

/**
 * Privacy provider for the Practice Coach embed filter (stores no data).
 *
 * @package    filter_practicecoach
 * @copyright  2026 Practice Coach Contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements \core_privacy\local\metadata\null_provider {

    /**
     * Reason why this plugin stores no personal data.
     *
     * @return string
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
