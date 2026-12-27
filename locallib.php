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
 * ArchLab submission plugin for Moodle Assignments.
 *
 * @package    assignsubmission_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


/**
 * Library class for the ArchLab submission plugin.
 *
 * @package    assignsubmission_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign_submission_archlab extends assign_submission_plugin {
    /** @var string Name of the form field holding the serialized submission payload. */
    const FIELD = 'assignsubmission_archlab_data';

    /** @var int Maximum serialized submission size in bytes. */
    const MAX_BYTES = 262144;

    /** @var array<string, string[]> Built-in ArchLab presets grouped by module. */
    private const PRESETS = [
        'numbers' => [
            'numbers-dec-bin', 'numbers-bin-hex', 'numbers-twos', 'numbers-overflow',
            'numbers-bitwise', 'numbers-utf8', 'numbers-units',
        ],
        'cpu' => [
            'cpu-sum', 'cpu-countdown', 'cpu-echo', 'cpu-irq-timer', 'cpu-irq-button', 'cpu-transfer',
        ],
        'build' => [
            'build-office', 'build-gaming', 'build-small', 'build-ports',
            'build-fix-budget', 'build-fix-faults', 'project-office', 'project-storage',
        ],
        'bios' => [
            'bios-virtualization', 'bios-install-usb', 'bios-clock-password', 'bios-overclock',
            'bios-sandbox', 'fault-nopower', 'fault-noimage', 'fault-restarts',
            'fault-clicking', 'fault-nodisk', 'fault-date', 'bios-fix-boot',
        ],
        'processes' => [
            'sched-fcfs', 'sched-sjf', 'sched-srtf', 'sched-rr', 'sched-priority',
        ],
        'memory' => [
            'mem-fifo', 'mem-lru', 'mem-opt', 'mem-translate', 'mem-cache',
        ],
        'files' => [
            'files-chmod', 'files-access',
        ],
        'install' => [
            'install-clean', 'install-linux', 'install-dualboot', 'install-accounts',
            'install-maintenance', 'install-fix-group', 'install-fix-disk',
        ],
    ];

    /**
     * Build grouped preset options with localized titles from filter_archlab.
     *
     * @param string $current Currently saved preset ID, if any.
     * @return array[]
     */
    public static function preset_options(string $current = ''): array {
        $sm = get_string_manager();
        $label = static function (string $id) use ($sm): string {
            $key = 'preset_' . str_replace('-', '_', $id);
            if ($sm->string_exists($key, 'filter_archlab')) {
                return get_string($key, 'filter_archlab') . ' (' . $id . ')';
            }
            return $id;
        };
        $groups = [];
        $all = [];
        foreach (self::PRESETS as $module => $ids) {
            $modkey = 'module_' . $module;
            $groupname = $sm->string_exists($modkey, 'filter_archlab')
                ? get_string($modkey, 'filter_archlab')
                : ucfirst($module);
            $groups[$groupname] = array_combine($ids, array_map($label, $ids));
            $all = array_merge($all, $ids);
        }
        if ($current !== '' && !in_array($current, $all, true)) {
            $firstgroup = array_key_first($groups);
            $groups[$firstgroup][$current] = $label($current);
        }
        return $groups;
    }

    /**
     * Get the name of the submission plugin.
     *
     * @return string
     */
    public function get_name() {
        return get_string('pluginname', 'assignsubmission_archlab');
    }

    /**
     * Fetch the submission record from assignsubmission_archlab.
     *
     * @param int $submissionid
     * @return stdClass|false
     */
    private function get_record(int $submissionid) {
        global $DB;
        return $DB->get_record('assignsubmission_archlab', ['submission' => $submissionid]);
    }

    /**
     * Validate and count items in the submitted payload.
     *
     * @param string $raw
     * @return array [string $cleanpayload, int $count]
     */
    protected function parse_payload(string $raw): array {
        $trimmed = trim($raw);
        if ($trimmed === '' || strlen($trimmed) > self::MAX_BYTES) {
            return ['', 0];
        }
        $decoded = json_decode($trimmed, true);
        if (!is_array($decoded) || empty($decoded)) {
            return ['', 0];
        }
        $count = 0;
        foreach ($decoded as $val) {
            if (!is_string($val) && !is_bool($val)) {
                return ['', 0];
            }
            if ((is_string($val) && trim($val) !== '') || $val === true) {
                $count++;
            }
        }
        return $count > 0 ? [$trimmed, $count] : ['', 0];
    }

    /**
     * Settings for this submission plugin in the assignment form.
     *
     * @param MoodleQuickForm $mform
     * @return void
     */
    public function get_settings(MoodleQuickForm $mform) {
        $currentpreset = (string) ($this->get_config('preset') ?: 'numbers-dec-bin');
        $mform->addElement(
            'selectgroups',
            'assignsubmission_archlab_preset',
            get_string('preset', 'assignsubmission_archlab'),
            self::preset_options($currentpreset)
        );
        $mform->addHelpButton('assignsubmission_archlab_preset', 'preset', 'assignsubmission_archlab');
        $mform->setDefault('assignsubmission_archlab_preset', $currentpreset);
        $mform->hideIf('assignsubmission_archlab_preset', 'assignsubmission_archlab_enabled', 'notchecked');

        $mform->addElement(
            'textarea',
            'assignsubmission_archlab_config',
            get_string('config', 'assignsubmission_archlab'),
            ['rows' => 4, 'cols' => 60]
        );
        $mform->setType('assignsubmission_archlab_config', PARAM_RAW);
        $mform->addHelpButton('assignsubmission_archlab_config', 'config', 'assignsubmission_archlab');
        $mform->setDefault('assignsubmission_archlab_config', (string) $this->get_config('config'));
        $mform->hideIf('assignsubmission_archlab_config', 'assignsubmission_archlab_enabled', 'notchecked');
    }

    /**
     * Save the settings for the ArchLab submission plugin.
     *
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        $this->set_config('preset', trim((string) ($data->assignsubmission_archlab_preset ?? 'numbers-dec-bin')));
        $this->set_config('config', trim((string) ($data->assignsubmission_archlab_config ?? '')));
        return true;
    }

    /**
     * Add form elements for the student submission editor.
     *
     * @param mixed $submission
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @return bool
     */
    public function get_form_elements($submission, MoodleQuickForm $mform, stdClass $data) {
        global $PAGE;
        $stored = '';
        if ($submission) {
            $rec = $this->get_record((int) $submission->id);
            if ($rec && !empty($rec->payload)) {
                $stored = (string) $rec->payload;
            }
        }
        $mform->addElement('hidden', self::FIELD, $stored);
        $mform->setType(self::FIELD, PARAM_RAW);
        $hostid = 'assignsubmission_archlab_editor_' . ($submission ? (int) $submission->id : 0);
        $mform->addElement(
            'static',
            'assignsubmission_archlab_host',
            get_string('submissionlabel', 'assignsubmission_archlab'),
            $this->workspace($hostid)
        );
        $PAGE->requires->js_call_amd('assignsubmission_archlab/editor', 'initEditor', [$hostid, self::FIELD]);
        return true;
    }

    /**
     * Save the student's submission.
     *
     * @param stdClass $submission
     * @param stdClass $data
     * @return bool
     */
    public function save(stdClass $submission, stdClass $data) {
        global $DB;
        $raw = (string) ($data->{self::FIELD} ?? '');
        $trimmed = trim($raw);
        if (strlen($trimmed) > self::MAX_BYTES) {
            $this->set_error(get_string('error_toolarge', 'assignsubmission_archlab', (int) (self::MAX_BYTES / 1024)));
            return false;
        }
        [$payload, $count] = $this->parse_payload($raw);
        $existing = $this->get_record((int) $submission->id);
        if ($existing) {
            $existing->payload = $payload;
            $existing->summarycount = $count;
            return $DB->update_record('assignsubmission_archlab', $existing);
        }
        $rec = (object) [
            'assignment' => (int) $this->assignment->get_instance()->id,
            'submission' => (int) $submission->id,
            'payload' => $payload,
            'summarycount' => $count,
        ];
        return $DB->insert_record('assignsubmission_archlab', $rec) > 0;
    }

    /**
     * Short summary in the grading table (links to the full interactive view).
     *
     * @param stdClass $submission
     * @param bool $showviewlink
     * @return string
     */
    public function view_summary(stdClass $submission, &$showviewlink) {
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload) || (int) $rec->summarycount === 0) {
            return '';
        }
        $showviewlink = true;
        return get_string('summarycount', 'assignsubmission_archlab', (int) $rec->summarycount);
    }

    /**
     * Full interactive view for the teacher (in Grader) and the student.
     *
     * @param stdClass $submission
     * @return string
     */
    public function view(stdClass $submission) {
        global $PAGE;
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload)) {
            return '';
        }
        $hostid = 'assignsubmission_archlab_view_' . (int) $submission->id;
        $PAGE->requires->js_call_amd('assignsubmission_archlab/editor', 'initViewer', [$hostid]);
        return $this->workspace($hostid, ['data-payload' => (string) $rec->payload]);
    }

    /**
     * The element of the exercise. The scenario and the work are data attributes: js_call_amd is for short arguments.
     *
     * @param string $hostid
     * @param string[] $attributes
     * @return string
     */
    private function workspace(string $hostid, array $attributes = []): string {
        return html_writer::div('', 'assignsubmission_archlab_container', $attributes + [
            'id' => $hostid,
            'data-preset' => (string) ($this->get_config('preset') ?: 'numbers-dec-bin'),
            'data-config' => (string) $this->get_config('config'),
        ]);
    }

    /**
     * Whether the submission is empty.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function is_empty(stdClass $submission) {
        $rec = $this->get_record((int) $submission->id);
        return !$rec || empty($rec->payload) || (int) $rec->summarycount === 0;
    }

    /**
     * Copy submission data to a new attempt.
     *
     * @param stdClass $sourcesubmission
     * @param stdClass $destsubmission
     * @return bool
     */
    public function copy_submission(stdClass $sourcesubmission, stdClass $destsubmission) {
        global $DB;
        $rec = $this->get_record((int) $sourcesubmission->id);
        if ($rec) {
            unset($rec->id);
            $rec->submission = (int) $destsubmission->id;
            $DB->insert_record('assignsubmission_archlab', $rec);
        }
        return true;
    }

    /**
     * Remove a single submission record.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function remove(stdClass $submission) {
        global $DB;
        $DB->delete_records('assignsubmission_archlab', ['submission' => (int) $submission->id]);
        return true;
    }

    /**
     * Delete all records when the assignment instance is deleted.
     *
     * @return bool
     */
    public function delete_instance() {
        global $DB;
        $DB->delete_records('assignsubmission_archlab', ['assignment' => (int) $this->assignment->get_instance()->id]);
        return true;
    }
}
