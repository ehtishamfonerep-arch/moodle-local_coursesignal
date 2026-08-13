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
 * Teacher report workflow page.
 *
 * @package   local_coursesignal
 * @copyright 2026 FoneRep Technologies
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_coursesignal\form\manage_form;
use local_coursesignal\local\report_manager;

$reportid = required_param('id', PARAM_INT);
$report = report_manager::get_report($reportid);
$course = get_course($report->courseid);

require_login($course);

$context = context_course::instance($course->id);
require_capability('local/coursesignal:manage', $context);

$PAGE->set_url('/local/coursesignal/manage.php', ['id' => $reportid]);
$PAGE->set_context($context);
$PAGE->set_title(get_string('managereport', 'local_coursesignal'));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->navbar->add(get_string('coursereports', 'local_coursesignal'), new moodle_url('/local/coursesignal/index.php', [
    'courseid' => $course->id,
]));
$PAGE->navbar->add(get_string('managereport', 'local_coursesignal'));

$form = new manage_form(null, ['reportid' => $reportid]);
$form->set_data($report);

if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/coursesignal/view.php', ['id' => $reportid]));
}

if ($data = $form->get_data()) {
    try {
        report_manager::update(
            $reportid,
            $data->status,
            $data->response ?? '',
            (int) ($data->duplicateof ?? 0),
            $USER->id
        );
    } catch (moodle_exception $exception) {
        redirect(
            new moodle_url('/local/coursesignal/manage.php', ['id' => $reportid]),
            $exception->getMessage(),
            null,
            \core\output\notification::NOTIFY_ERROR
        );
    }

    redirect(
        new moodle_url('/local/coursesignal/view.php', ['id' => $reportid]),
        get_string('reportupdated', 'local_coursesignal'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('managereport', 'local_coursesignal'));
$form->display();
echo $OUTPUT->footer();
