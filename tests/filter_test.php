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

global $CFG;
require_once($CFG->libdir . '/filterlib.php');

/**
 * Tests for the Practice Coach embed filter.
 *
 * @package    filter_practicecoach
 * @copyright  2026 Practice Coach Contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \filter_practicecoach
 */
final class filter_test extends \advanced_testcase {

    /**
     * Text without tags must pass through untouched.
     */
    public function test_text_without_tags_is_untouched(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $context = \context_course::instance($course->id);
        $filter = new \filter_practicecoach\text_filter($context, []);

        $text = 'Just plain text with {curly} but no tags.';
        $this->assertEquals($text, $filter->filter($text, []));
    }

    /**
     * Each tag must be replaced by its widget HTML.
     */
    public function test_tags_are_replaced_with_widgets(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);

        $context = \context_course::instance($course->id);
        $filter = new \filter_practicecoach\text_filter($context, []);

        $html = $filter->filter('A {pc_generator} B {pc_advisor} C {pc_ranking} D', []);

        $this->assertStringContainsString('pc-block--generator', $html);
        $this->assertStringContainsString('pc-block--advisor', $html);
        $this->assertStringContainsString('pc-block--ranking', $html);
        $this->assertStringNotContainsString('{pc_', $html);
    }

    /**
     * Each rendered tag instance must get unique element ids.
     */
    public function test_repeated_tags_get_unique_ids(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);

        $context = \context_course::instance($course->id);
        $filter = new \filter_practicecoach\text_filter($context, []);

        $html = $filter->filter('{pc_ranking} and again {pc_ranking}', []);

        preg_match_all('/id="pc-root-([^"]+)"/', $html, $matches);
        $this->assertCount(2, $matches[1]);
        $this->assertNotEquals($matches[1][0], $matches[1][1]);
    }

    /**
     * Users without the use capability must not see the widget.
     */
    public function test_tag_removed_without_capability(): void {
        $this->resetAfterTest();

        $course = $this->getDataGenerator()->create_course();
        // Not enrolled: no :use capability in the course context.
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $context = \context_course::instance($course->id);
        $filter = new \filter_practicecoach\text_filter($context, []);
        $html = $filter->filter('Rank: {pc_ranking}', []);

        $this->assertStringNotContainsString('pc-block--ranking', $html);
        $this->assertStringNotContainsString('{pc_ranking}', $html);
    }
}
