<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * English strings for assignsubmission_archlab.
 *
 * @package    assignsubmission_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['config'] = 'Custom archlab-v1 JSON';
$string['config_help'] = 'Optional custom archlab-v1 JSON configuration. Overrides the preset if provided.';
$string['default'] = 'Enabled by default';
$string['default_help'] = 'If set, this submission method will be enabled by default for all new assignments.';
$string['enabled'] = 'ArchLab';
$string['enabled_help'] = 'If enabled, students can complete an interactive ArchLab exercise directly as their assignment submission.';
$string['error_toolarge'] = 'The ArchLab submission exceeds the {$a} KB size limit.';
$string['pluginname'] = 'ArchLab';
$string['preset'] = 'Preset ID';
$string['preset_help'] = 'Built-in ArchLab preset identifier (for example numbers-dec-bin, cpu-add, build-pc, bios-boot).';
$string['privacy:metadata:assignmentid'] = 'Assignment ID.';
$string['privacy:metadata:payloadpurpose'] = 'The ArchLab data submitted by the student.';
$string['privacy:metadata:submissionpurpose'] = 'The submission ID that links to submissions for the user.';
$string['privacy:metadata:summarycountpurpose'] = 'Number of items in the submitted work.';
$string['privacy:metadata:tablepurpose'] = 'Stores the ArchLab work submitted for each assignment attempt.';
$string['submissionlabel'] = 'ArchLab';
$string['summarycount'] = '{$a} fields';
