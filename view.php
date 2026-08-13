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
 * Report detail page.
 *
 * @package   local_coursesignal
 * @copyright 2026 FoneRep Technologies
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_coursesignal\local\report_manager;

$reportid = required_param('id', PARAM_INT);
$report = report_manager::get_report($reportid);
$course = get_course($report->courseid);

require_login();

$context = context_course::instance($course->id);
$canmanage = has_capability('local/coursesignal:manage', $context);
$canviewall = has_capability('local/coursesignal:viewall', context_system::instance());
$isreporter = (int) $report->userid === (int) $USER->id;
if (!$canmanage && !$canviewall && !$isreporter) {
    throw new required_capability_exception($context, 'local/coursesignal:manage', 'nopermissions', '');
}

$PAGE->set_url('/local/coursesignal/view.php', ['id' => $reportid]);
$PAGE->set_context($context);
$PAGE->set_title(get_string('reportnumber', 'local_coursesignal', $reportid));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->navbar->add(get_string('reportnumber', 'local_coursesignal', $reportid));

$reporter = $DB->get_record('user', ['id' => $report->userid]);
$activityurl = null;
if ($report->cmid && $DB->record_exists('course_modules', ['id' => $report->cmid, 'course' => $course->id])) {
    $cminfo = get_fast_modinfo($course)->get_cm($report->cmid);
    if ($cminfo->uservisible || $canmanage) {
        $activityurl = $cminfo->url;
    }
}

$status = html_writer::span(
    get_string('status_' . $report->status, 'local_coursesignal'),
    'local-coursesignal-status local-coursesignal-status--' . $report->status
);

$table = new html_table();
$table->attributes['class'] = 'generaltable local-coursesignal-detail';
$table->data[] = [get_string('reportid', 'local_coursesignal'), (string) $report->id];
$table->data[] = [get_string('course'), format_string($course->fullname)];
$activitydisplay = $activityurl
    ? html_writer::link($activityurl, format_string($report->activityname))
    : format_string($report->activityname) . ' ' . html_writer::span(
        get_string('activityunavailable', 'local_coursesignal'),
        'text-muted'
    );
$table->data[] = [get_string('activity'), $activitydisplay];
if ($canmanage || $canviewall) {
    $table->data[] = [
        get_string('reporter', 'local_coursesignal'),
        $reporter ? fullname($reporter) : get_string('deleteduser', 'local_coursesignal'),
    ];
}
$table->data[] = [
    get_string('issuetype', 'local_coursesignal'),
    get_string('type_' . $report->issuetype, 'local_coursesignal'),
];
$table->data[] = [get_string('status', 'local_coursesignal'), $status];
$description = $report->description !== ''
    ? format_text($report->description, FORMAT_PLAIN)
    : get_string('nodescription', 'local_coursesignal');
$table->data[] = [
    get_string('description', 'local_coursesignal'),
    $description,
];
$response = !empty($report->response)
    ? format_text($report->response, FORMAT_PLAIN)
    : get_string('noresponse', 'local_coursesignal');
$table->data[] = [
    get_string('teacherresponse', 'local_coursesignal'),
    $response,
];
if ($report->status === report_manager::STATUS_DUPLICATE && $report->duplicateof) {
    $table->data[] = [
        get_string('duplicateof', 'local_coursesignal'),
        html_writer::link(
            new moodle_url('/local/coursesignal/view.php', ['id' => $report->duplicateof]),
            get_string('reportnumber', 'local_coursesignal', $report->duplicateof)
        ),
    ];
}
$table->data[] = [get_string('reportedon', 'local_coursesignal'), userdate($report->timecreated)];
$table->data[] = [get_string('lastupdated', 'local_coursesignal'), userdate($report->timemodified)];

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('reportnumber', 'local_coursesignal', $reportid));
echo html_writer::table($table);

$buttons = [];
if ($canmanage) {
    $buttons[] = $OUTPUT->single_button(
        new moodle_url('/local/coursesignal/manage.php', ['id' => $reportid]),
        get_string('managereport', 'local_coursesignal'),
        'get',
        ['type' => single_button::BUTTON_PRIMARY]
    );
    $buttons[] = $OUTPUT->single_button(
        new moodle_url('/local/coursesignal/index.php', ['courseid' => $course->id]),
        get_string('backtoreports', 'local_coursesignal'),
        'get'
    );
} elseif ($canviewall) {
    $buttons[] = $OUTPUT->single_button(
        new moodle_url('/local/coursesignal/index.php'),
        get_string('backtoreports', 'local_coursesignal'),
        'get'
    );
} else {
    $buttons[] = $OUTPUT->single_button(
        new moodle_url('/local/coursesignal/my.php'),
        get_string('myreports', 'local_coursesignal'),
        'get'
    );
}
echo html_writer::div(implode('', $buttons), 'local-coursesignal-actions');
echo $OUTPUT->footer();
