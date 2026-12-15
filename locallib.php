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
 * Algorithm flowchart submission plugin for Moodle Assignments.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Library class for the Algorithm submission plugin, extends the submission plugin base class.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign_submission_algorithm extends assign_submission_plugin {
    /** @var string Name of the form field holding the base64-encoded JSON flowchart model. */
    const FIELD = 'assignsubmission_algorithm_data';

    /** @var int Maximum serialized submission size in bytes. */
    const MAX_BYTES = 524288;

    /**
     * Get the name of the submission plugin.
     *
     * @return string
     */
    public function get_name() {
        return get_string('pluginname', 'assignsubmission_algorithm');
    }

    /**
     * Fetch the submission record from assignsubmission_algorithm.
     *
     * @param int $submissionid
     * @return stdClass|false
     */
    private function get_algorithm_record(int $submissionid) {
        global $DB;
        return $DB->get_record('assignsubmission_algorithm', ['submission' => $submissionid]);
    }

    /**
     * Count blocks in a decoded algorithm model.
     *
     * @param array|null $model
     * @return int
     */
    public static function count_blocks(?array $model): int {
        if (!$model || !is_array($model['functions'] ?? null)) {
            return 0;
        }
        $count = 0;
        $visit = function (array $list) use (&$visit, &$count): void {
            foreach ($list as $b) {
                if (!is_array($b)) {
                    continue;
                }
                $count++;
                foreach (['then', 'else', 'body', 'default'] as $key) {
                    if (!empty($b[$key]) && is_array($b[$key])) {
                        $visit($b[$key]);
                    }
                }
                foreach ($b['cases'] ?? [] as $cs) {
                    if (is_array($cs) && is_array($cs['body'] ?? null)) {
                        $visit($cs['body']);
                    }
                }
            }
        };
        foreach ($model['functions'] as $fn) {
            if (is_array($fn) && is_array($fn['body'] ?? null)) {
                $visit($fn['body']);
            }
        }
        return $count;
    }

    /**
     * Decode a base64-encoded JSON flowchart model.
     *
     * @param string $encoded
     * @return array|null
     */
    public static function decode_model(string $encoded): ?array {
        $raw = trim($encoded);
        if ($raw === '' || strlen($raw) > self::MAX_BYTES) {
            return null;
        }
        $json = base64_decode($raw, true);
        if ($json === false) {
            return null;
        }
        $data = json_decode($json, true);
        return is_array($data) && isset($data['functions']) && is_array($data['functions']) ? $data : null;
    }

    /**
     * Settings for this submission plugin in the assignment form.
     *
     * @param MoodleQuickForm $mform
     * @return void
     */
    public function get_settings(MoodleQuickForm $mform) {
        $mform->addElement(
            'advcheckbox',
            'assignsubmission_algorithm_hidetools',
            get_string('hidetools', 'assignsubmission_algorithm')
        );
        $mform->addHelpButton('assignsubmission_algorithm_hidetools', 'hidetools', 'assignsubmission_algorithm');
        $mform->setDefault('assignsubmission_algorithm_hidetools', (int) $this->get_config('hidetools'));
        $mform->hideIf('assignsubmission_algorithm_hidetools', 'assignsubmission_algorithm_enabled', 'notchecked');
    }

    /**
     * Save the settings for the Algorithm submission plugin.
     *
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        $this->set_config('hidetools', empty($data->assignsubmission_algorithm_hidetools) ? 0 : 1);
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
            $rec = $this->get_algorithm_record((int) $submission->id);
            if ($rec && !empty($rec->algorithm)) {
                $stored = (string) $rec->algorithm;
            }
        }
        $mform->addElement('hidden', self::FIELD, $stored);
        $mform->setType(self::FIELD, PARAM_RAW);
        $hostid = 'assignsubmission_algorithm_editor_' . ($submission ? (int) $submission->id : 0);
        $mform->addElement(
            'static',
            'assignsubmission_algorithm_host',
            get_string('algorithm', 'assignsubmission_algorithm'),
            html_writer::div('', 'assignsubmission_algorithm_container', ['id' => $hostid])
        );
        $codeconfig = \tiny_algorithm\local\code_language::for_context($this->assignment->get_context());
        $PAGE->requires->js_call_amd('assignsubmission_algorithm/editor', 'initEditor', [
            $hostid,
            self::FIELD,
            current_language(),
            !empty($this->get_config('hidetools')),
            $codeconfig,
        ]);
        return true;
    }

    /**
     * Save the student's flowchart submission.
     *
     * @param stdClass $submission
     * @param stdClass $data
     * @return bool
     */
    public function save(stdClass $submission, stdClass $data) {
        global $DB;
        $encoded = trim((string) ($data->{self::FIELD} ?? ''));
        $model = self::decode_model($encoded);
        $blocks = self::count_blocks($model);
        $existing = $this->get_algorithm_record((int) $submission->id);
        if ($existing) {
            $existing->algorithm = $model ? $encoded : '';
            $existing->blockcount = $blocks;
            return $DB->update_record('assignsubmission_algorithm', $existing);
        }
        $rec = (object) [
            'assignment' => (int) $this->assignment->get_instance()->id,
            'submission' => (int) $submission->id,
            'algorithm' => $model ? $encoded : '',
            'blockcount' => $blocks,
        ];
        return $DB->insert_record('assignsubmission_algorithm', $rec) > 0;
    }

    /**
     * Short summary in the grading table (links to the runnable full view).
     *
     * @param stdClass $submission
     * @param bool $showviewlink
     * @return string
     */
    public function view_summary(stdClass $submission, &$showviewlink) {
        $rec = $this->get_algorithm_record((int) $submission->id);
        if (!$rec || empty($rec->algorithm) || (int) $rec->blockcount === 0) {
            return '';
        }
        $showviewlink = true;
        return get_string('blockssummary', 'assignsubmission_algorithm', (int) $rec->blockcount);
    }

    /**
     * Full runnable flowchart view for the teacher (in Grader) and the student.
     *
     * @param stdClass $submission
     * @return string
     */
    public function view(stdClass $submission) {
        global $PAGE;
        $rec = $this->get_algorithm_record((int) $submission->id);
        if (!$rec || empty($rec->algorithm)) {
            return '';
        }
        $hostid = 'assignsubmission_algorithm_view_' . (int) $submission->id;
        $codeconfig = \tiny_algorithm\local\code_language::for_context($this->assignment->get_context());
        $PAGE->requires->js_call_amd('assignsubmission_algorithm/editor', 'initViewer', [
            $hostid,
            (string) $rec->algorithm,
            current_language(),
            $codeconfig,
        ]);
        return html_writer::div('', 'assignsubmission_algorithm_container', ['id' => $hostid]);
    }

    /**
     * Whether the submission is empty.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function is_empty(stdClass $submission) {
        $rec = $this->get_algorithm_record((int) $submission->id);
        return !$rec || empty($rec->algorithm) || (int) $rec->blockcount === 0;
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
        $rec = $this->get_algorithm_record((int) $sourcesubmission->id);
        if ($rec) {
            unset($rec->id);
            $rec->submission = (int) $destsubmission->id;
            $DB->insert_record('assignsubmission_algorithm', $rec);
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
        $DB->delete_records('assignsubmission_algorithm', ['submission' => (int) $submission->id]);
        return true;
    }

    /**
     * Delete all records when the assignment instance is deleted.
     *
     * @return bool
     */
    public function delete_instance() {
        global $DB;
        $DB->delete_records('assignsubmission_algorithm', ['assignment' => (int) $this->assignment->get_instance()->id]);
        return true;
    }
}
