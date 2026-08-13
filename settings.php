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
 * Administration settings for CourseSignal.
 *
 * @package   local_coursesignal
 * @copyright 2026 FoneRep Technologies
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_coursesignal', get_string('pluginname', 'local_coursesignal'));

    $settings->add(new admin_setting_configcheckbox(
        'local_coursesignal/enabled',
        get_string('enabled', 'local_coursesignal'),
        get_string('enabled_desc', 'local_coursesignal'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_coursesignal/notifyteachers',
        get_string('notifyteachers', 'local_coursesignal'),
        get_string('notifyteachers_desc', 'local_coursesignal'),
        1
    ));

    $settings->add(new admin_setting_configtext(
        'local_coursesignal/maxdescription',
        get_string('maxdescription', 'local_coursesignal'),
        get_string('maxdescription_desc', 'local_coursesignal'),
        2000,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'local_coursesignal/maxreportsperhour',
        get_string('maxreportsperhour', 'local_coursesignal'),
        get_string('maxreportsperhour_desc', 'local_coursesignal'),
        20,
        PARAM_INT
    ));

    $positions = [
        'bottomright' => get_string('position_bottomright', 'local_coursesignal'),
        'bottomleft' => get_string('position_bottomleft', 'local_coursesignal'),
    ];
    $settings->add(new admin_setting_configselect(
        'local_coursesignal/buttonposition',
        get_string('buttonposition', 'local_coursesignal'),
        get_string('buttonposition_desc', 'local_coursesignal'),
        'bottomright',
        $positions
    ));

    $ADMIN->add('localplugins', $settings);
}

$ADMIN->add('reports', new admin_externalpage(
    'local_coursesignal_reports',
    get_string('sitereports', 'local_coursesignal'),
    new moodle_url('/local/coursesignal/index.php'),
    'local/coursesignal:viewall'
));
