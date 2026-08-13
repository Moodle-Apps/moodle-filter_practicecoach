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

namespace filter_practicecoach;

/**
 * Filter that embeds Practice Coach widgets in course content.
 *
 * Replaces {pc_generator}, {pc_advisor} and {pc_ranking} tags with the
 * corresponding widget, rendered full width in the main content column.
 * The tag is removed when the matching block plugin is not installed or
 * the user cannot use it.
 *
 * @package    filter_practicecoach
 * @copyright  2026 Practice Coach Contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class text_filter extends \moodle_text_filter {

    /** @var int Render counter used to make DOM ids unique per page. */
    private static int $counter = 0;

    /**
     * Filter the text replacing the Practice Coach tags.
     *
     * @param string $text The text to filter.
     * @param array $options Filter options.
     * @return string The filtered text.
     */
    #[\Override]
    public function filter($text, array $options = []) {
        if (!is_string($text) || strpos($text, '{pc_') === false) {
            return $text;
        }

        return preg_replace_callback(
            '/\{pc_(generator|advisor|ranking)\}/',
            function ($matches) {
                return $this->render_tag($matches[1]);
            },
            $text
        );
    }

    /**
     * Render one Practice Coach tag.
     *
     * @param string $block One of generator, advisor, ranking.
     * @return string The widget HTML, or an empty string.
     */
    private function render_tag(string $block): string {
        // The block plugin must be installed to render its widgets.
        if (!class_exists(\block_practicecoach\widget::class)) {
            return '';
        }

        $coursecontext = $this->context->get_course_context(false);
        if (!$coursecontext) {
            return '';
        }

        self::$counter++;
        $suffix = 'f' . $this->context->id . 'x' . self::$counter;

        $html = \block_practicecoach\widget::render((int) $coursecontext->instanceid, $suffix, $block);

        return $html ?? '';
    }
}
