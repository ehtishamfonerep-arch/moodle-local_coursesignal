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
 * Learner-facing report submission page.
 *
 * @package   local_coursesignal
 * @copyright 2026 FoneRep Technologies
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_coursesignal\form\report_form;
use local_coursesignal\local\report_manager;

$cmid = required_param('cmid', PARAM_INT);
$cm = get_coursemodule_from_id('', $cmid, 0, false, MUST_EXIST);
$course = get_course($cm->course);

require_login($course, true, $cm);

$context = context_course::instance($course->id);
require_capability('local/coursesignal:submit', $context);

$enabled = get_config('local_coursesignal', 'enabled');
if ($enabled !== false && empty($enabled)) {
    throw new moodle_exception('plugindisabled', 'local_coursesignal');
}

$modinfo = get_fast_modinfo($course);
$cminfo = $modinfo->get_cm($cmid);
if (!$cminfo->uservisible) {
    throw new required_capability_exception($context, 'local/coursesignal:submit', 'nopermissions', '');
}

$returnurl = $cminfo->url ?: new moodle_url('/course/view.php', ['id' => $course->id]);
$PAGE->set_url('/local/coursesignal/report.php', ['cmid' => $cmid]);
$PAGE->set_context($context);
$PAGE->set_title(get_string('reportproblem', 'local_coursesignal'));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->navbar->add(get_string('reportproblem', 'local_coursesignal'));

$form = new report_form(null, ['cmid' => $cmid]);
if ($form->is_cancelled()) {
    redirect($returnurl);
}

if ($data = $form->get_data()) {
    try {
        $reportid = report_manager::create(
            $cmid,
            $USER->id,
            $data->issuetype,
            $data->description ?? '',
            !empty($data->notifyreporter)
        );
    } catch (moodle_exception $exception) {
        redirect(
            new moodle_url('/local/coursesignal/report.php', ['cmid' => $cmid]),
            $exception->getMessage(),
            null,
            \core\output\notification::NOTIFY_ERROR
        );
    }

    redirect(
        new moodle_url('/local/coursesignal/view.php', ['id' => $reportid]),
        get_string('reportsubmitted', 'local_coursesignal'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('reportproblem', 'local_coursesignal'));
echo $OUTPUT->notification(
    get_string('reportintro', 'local_coursesignal', format_string($cminfo->name)),
    \core\output\notification::NOTIFY_INFO
);
$form->display();
echo $OUTPUT->footer();
