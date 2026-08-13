<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Library callbacks for CourseSignal.
 *
 * @package   local_coursesignal
 * @copyright 2026 FoneRep Technologies
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Add the CourseSignal report dashboard to course navigation.
 *
 * @param navigation_node $navigation Course navigation node.
 * @param stdClass $course Course record.
 * @param context_course $context Course context.
 * @return void
 */
function local_coursesignal_extend_navigation_course(
    navigation_node $navigation,
    stdClass $course,
    context_course $context
): void {
    if (has_capability('local/coursesignal:submit', $context)) {
        $navigation->add(
            get_string('myreports', 'local_coursesignal'),
            new moodle_url('/local/coursesignal/my.php'),
            navigation_node::TYPE_SETTING,
            null,
            'local_coursesignal_myreports',
            new pix_icon('i/flagged', '')
        );
    }

    if (has_capability('local/coursesignal:manage', $context)) {
        $navigation->add(
            get_string('coursereports', 'local_coursesignal'),
            new moodle_url('/local/coursesignal/index.php', ['courseid' => $course->id]),
            navigation_node::TYPE_SETTING,
            null,
            'local_coursesignal_coursereports',
            new pix_icon('i/flagged', '')
        );
    }
}
