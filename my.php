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
 * Current user's report history.
 *
 * @package   local_coursesignal
 * @copyright 2026 FoneRep Technologies
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_login();

$page = max(0, optional_param('page', 0, PARAM_INT));
$perpage = 20;
$total = $DB->count_records('local_coursesignal_reports', ['userid' => $USER->id]);

$sql = "SELECT r.*, c.fullname AS coursefullname
          FROM {local_coursesignal_reports} r
          JOIN {course} c ON c.id = r.courseid
         WHERE r.userid = :userid
      ORDER BY r.timemodified DESC, r.id DESC";
$reports = $DB->get_records_sql($sql, ['userid' => $USER->id], $page * $perpage, $perpage);

$PAGE->set_url('/local/coursesignal/my.php', ['page' => $page]);
$PAGE->set_context(context_system::instance());
$PAGE->set_title(get_string('myreports', 'local_coursesignal'));
$PAGE->set_heading(get_string('myreports', 'local_coursesignal'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('myreports', 'local_coursesignal'));

if (!$reports) {
    echo $OUTPUT->notification(get_string('noreportsmine', 'local_coursesignal'), \core\output\notification::NOTIFY_INFO);
} else {
    $table = new html_table();
    $table->head = [
        get_string('reportid', 'local_coursesignal'),
        get_string('course'),
        get_string('activity'),
        get_string('issuetype', 'local_coursesignal'),
        get_string('status', 'local_coursesignal'),
        get_string('lastupdated', 'local_coursesignal'),
        get_string('actions'),
    ];
    $table->attributes['class'] = 'generaltable local-coursesignal-table';

    foreach ($reports as $report) {
        $status = html_writer::span(
            get_string('status_' . $report->status, 'local_coursesignal'),
            'local-coursesignal-status local-coursesignal-status--' . $report->status
        );
        $table->data[] = [
            (string) $report->id,
            format_string($report->coursefullname),
            format_string($report->activityname),
            get_string('type_' . $report->issuetype, 'local_coursesignal'),
            $status,
            userdate($report->timemodified),
            html_writer::link(
                new moodle_url('/local/coursesignal/view.php', ['id' => $report->id]),
                get_string('view')
            ),
        ];
    }
    echo html_writer::table($table);
    echo $OUTPUT->paging_bar($total, $page, $perpage, new moodle_url('/local/coursesignal/my.php'));
}

echo $OUTPUT->footer();
