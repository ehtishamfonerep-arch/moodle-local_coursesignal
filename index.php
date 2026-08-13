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
 * Course and site-wide CourseSignal dashboard.
 *
 * @package   local_coursesignal
 * @copyright 2026 FoneRep Technologies
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_coursesignal\local\report_manager;

$courseid = optional_param('courseid', 0, PARAM_INT);
$status = optional_param('status', '', PARAM_ALPHANUMEXT);
$issuetype = optional_param('issuetype', '', PARAM_ALPHANUMEXT);
$page = max(0, optional_param('page', 0, PARAM_INT));
$perpage = 25;

$course = null;
if ($courseid) {
    $course = get_course($courseid);
    require_login($course);
    $context = context_course::instance($courseid);
    require_capability('local/coursesignal:manage', $context);

    $PAGE->set_url('/local/coursesignal/index.php', [
        'courseid' => $courseid,
        'status' => $status,
        'issuetype' => $issuetype,
        'page' => $page,
    ]);
    $PAGE->set_context($context);
    $PAGE->set_title(get_string('coursereports', 'local_coursesignal'));
    $PAGE->set_heading(format_string($course->fullname));
    $PAGE->navbar->add(get_string('coursereports', 'local_coursesignal'));
} else {
    require_once($CFG->libdir . '/adminlib.php');
    admin_externalpage_setup('local_coursesignal_reports');
    $context = context_system::instance();
}

if ($status !== '' && !in_array($status, report_manager::statuses(), true)) {
    $status = '';
}
if ($issuetype !== '' && !in_array($issuetype, report_manager::issue_types(), true)) {
    $issuetype = '';
}

$where = [];
$params = [];
if ($courseid) {
    $where[] = 'r.courseid = :courseid';
    $params['courseid'] = $courseid;
}
if ($status !== '') {
    $where[] = 'r.status = :status';
    $params['status'] = $status;
}
if ($issuetype !== '') {
    $where[] = 'r.issuetype = :issuetype';
    $params['issuetype'] = $issuetype;
}
$wheresql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countsql = "SELECT COUNT(1)
               FROM {local_coursesignal_reports} r
               $wheresql";
$total = $DB->count_records_sql($countsql, $params);

$sql = "SELECT r.*, c.fullname AS coursefullname,
               u.firstname, u.lastname, u.firstnamephonetic, u.lastnamephonetic,
               u.middlename, u.alternatename
          FROM {local_coursesignal_reports} r
          JOIN {course} c ON c.id = r.courseid
     LEFT JOIN {user} u ON u.id = r.userid
          $wheresql
      ORDER BY r.timecreated DESC, r.id DESC";
$reports = $DB->get_records_sql($sql, $params, $page * $perpage, $perpage);

$baseparams = ['courseid' => $courseid, 'status' => $status, 'issuetype' => $issuetype];
$baseurl = new moodle_url('/local/coursesignal/index.php', $baseparams);

echo $OUTPUT->header();
echo $OUTPUT->heading($courseid
    ? get_string('coursereports', 'local_coursesignal')
    : get_string('sitereports', 'local_coursesignal'));

$statusoptions = ['' => get_string('allstatuses', 'local_coursesignal')];
foreach (report_manager::statuses() as $statuskey) {
    $statusoptions[$statuskey] = get_string('status_' . $statuskey, 'local_coursesignal');
}
$typeoptions = ['' => get_string('alltypes', 'local_coursesignal')];
foreach (report_manager::issue_types() as $typekey) {
    $typeoptions[$typekey] = get_string('type_' . $typekey, 'local_coursesignal');
}

$filterform = html_writer::start_tag('form', [
    'method' => 'get',
    'action' => (new moodle_url('/local/coursesignal/index.php'))->out(false),
    'class' => 'local-coursesignal-filters',
]);
if ($courseid) {
    $filterform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'courseid', 'value' => $courseid]);
}
$filterform .= html_writer::label(get_string('status', 'local_coursesignal'), 'coursesignal-status-filter');
$filterform .= html_writer::select($statusoptions, 'status', $status, false, [
    'id' => 'coursesignal-status-filter',
    'class' => 'custom-select',
]);
$filterform .= html_writer::label(get_string('issuetype', 'local_coursesignal'), 'coursesignal-type-filter');
$filterform .= html_writer::select($typeoptions, 'issuetype', $issuetype, false, [
    'id' => 'coursesignal-type-filter',
    'class' => 'custom-select',
]);
$filterform .= html_writer::tag('button', get_string('applyfilters', 'local_coursesignal'), [
    'type' => 'submit',
    'class' => 'btn btn-secondary',
]);
$filterform .= html_writer::end_tag('form');
echo $filterform;

if (!$reports) {
    echo $OUTPUT->notification(get_string('noreports', 'local_coursesignal'), \core\output\notification::NOTIFY_INFO);
} else {
    $table = new html_table();
    $table->head = [
        get_string('reportid', 'local_coursesignal'),
        get_string('activity'),
        get_string('reporter', 'local_coursesignal'),
        get_string('issuetype', 'local_coursesignal'),
        get_string('status', 'local_coursesignal'),
        get_string('reportedon', 'local_coursesignal'),
        get_string('actions'),
    ];
    if (!$courseid) {
        array_splice($table->head, 1, 0, [get_string('course')]);
    }
    $table->attributes['class'] = 'generaltable local-coursesignal-table';

    foreach ($reports as $report) {
        $reportername = !empty($report->firstname)
            ? fullname($report)
            : get_string('deleteduser', 'local_coursesignal');
        $statusbadge = html_writer::span(
            get_string('status_' . $report->status, 'local_coursesignal'),
            'local-coursesignal-status local-coursesignal-status--' . $report->status
        );
        $actions = html_writer::link(
            new moodle_url('/local/coursesignal/view.php', ['id' => $report->id]),
            get_string('view')
        );
        $reportcontext = context_course::instance($report->courseid);
        if (has_capability('local/coursesignal:manage', $reportcontext)) {
            $actions .= ' ' . html_writer::link(
                new moodle_url('/local/coursesignal/manage.php', ['id' => $report->id]),
                get_string('edit')
            );
        }

        $row = [
            (string) $report->id,
            format_string($report->activityname),
            $reportername,
            get_string('type_' . $report->issuetype, 'local_coursesignal'),
            $statusbadge,
            userdate($report->timecreated),
            $actions,
        ];
        if (!$courseid) {
            array_splice($row, 1, 0, [format_string($report->coursefullname)]);
        }
        $table->data[] = $row;
    }

    echo html_writer::table($table);
    echo $OUTPUT->paging_bar($total, $page, $perpage, $baseurl);
}

echo $OUTPUT->footer();
