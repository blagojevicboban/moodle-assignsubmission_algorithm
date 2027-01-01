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

use assignsubmission_algorithm\local\testing;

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
     * The tests of this assignment, none when the interpreter is not installed.
     *
     * @return array
     */
    public function get_tests(): array {
        return testing::available() ? testing::parse((string) $this->get_config('tests'))['tests'] : [];
    }

    /**
     * What the tests compare.
     *
     * @return array
     */
    private function check_options(): array {
        $afterinput = $this->get_config('afterinput');
        return ['afterinput' => $afterinput === false || (bool) $afterinput, 'numbers' => (bool) $this->get_config('numbers')];
    }

    /**
     * Run the tests on a stored algorithm, for the people who grade.
     *
     * @param stdClass $record row of assignsubmission_algorithm
     * @return array results of the tests; empty without tests, for others, or for an unreadable algorithm
     */
    private function graders_results(stdClass $record): array {
        if (!has_capability('mod/assign:grade', $this->assignment->get_context())) {
            return [];
        }
        $tests = $this->get_tests();
        $model = $tests ? self::decode_model((string) $record->algorithm) : null;
        return $model ? testing::run($model, $tests, $this->check_options()) : [];
    }

    /**
     * How many tests passed and the grade they suggest, for the people who grade. The grade is not written anywhere.
     *
     * @param array $results
     * @return string html
     */
    private function results_report(array $results): string {
        global $OUTPUT;
        $tests = $this->get_tests();
        $passed = count(array_filter($results, fn($r) => $r['pass']));
        $summary = get_string(
            'testssummary',
            'assignsubmission_algorithm',
            (object) ['passed' => $passed, 'total' => count($results)]
        );
        $maxgrade = (float) $this->assignment->get_instance()->grade;
        $suggestedval = testing::suggested_grade($passed, count($results), $maxgrade);
        $suggested = $suggestedval !== null ? get_string('suggestedgrade', 'assignsubmission_algorithm', (object) [
            'grade' => format_float($suggestedval, 2, true, true),
            'max' => format_float($maxgrade, 2, true, true),
        ]) : '';
        $items = [];
        foreach ($results as $i => $result) {
            $detail = '';
            if (!$result['pass']) {
                $detail = get_string('testdetail', 'assignsubmission_algorithm', (object) [
                    'inputs' => $tests[$i]['inputs'],
                    'expected' => $tests[$i]['expected'],
                    'actual' => $result['error'] ?? $result['actual'],
                ]);
            }
            $items[] = [
                'label' => get_string($result['pass'] ? 'testpassed' : 'testfailed', 'assignsubmission_algorithm', $i + 1),
                'hasdetail' => $detail !== '',
                'detail' => $detail,
            ];
        }
        return $OUTPUT->render_from_template('assignsubmission_algorithm/test_results', [
            'summary' => $summary,
            'suggested' => $suggested,
            'items' => $items,
        ]);
    }

    /**
     * Settings for this submission plugin in the assignment form.
     *
     * @param MoodleQuickForm $mform
     * @return void
     */
    public function get_settings(MoodleQuickForm $mform) {
        global $PAGE;
        $mform->addElement(
            'advcheckbox',
            'assignsubmission_algorithm_hidetools',
            get_string('hidetools', 'assignsubmission_algorithm')
        );
        $mform->addHelpButton('assignsubmission_algorithm_hidetools', 'hidetools', 'assignsubmission_algorithm');
        $mform->setDefault('assignsubmission_algorithm_hidetools', (int) $this->get_config('hidetools'));
        $mform->hideIf('assignsubmission_algorithm_hidetools', 'assignsubmission_algorithm_enabled', 'notchecked');

        $template = (string) $this->get_config('template');
        $mform->addElement('hidden', 'assignsubmission_algorithm_template', $template);
        $mform->setType('assignsubmission_algorithm_template', PARAM_RAW);
        $tplhostid = 'assignsubmission_algorithm_template_host';
        $mform->addElement(
            'static',
            'assignsubmission_algorithm_template_box',
            get_string('template', 'assignsubmission_algorithm'),
            html_writer::div('', 'assignsubmission_algorithm_container', ['id' => $tplhostid])
        );
        $mform->addHelpButton('assignsubmission_algorithm_template_box', 'template', 'assignsubmission_algorithm');
        $mform->hideIf('assignsubmission_algorithm_template_box', 'assignsubmission_algorithm_enabled', 'notchecked');
        $PAGE->requires->js_call_amd('assignsubmission_algorithm/editor', 'initTemplateEditor', [
            $tplhostid,
            'assignsubmission_algorithm_template',
            current_language(),
        ]);

        if (!testing::available()) {
            $mform->addElement(
                'static',
                'assignsubmission_algorithm_notests',
                get_string('tests', 'assignsubmission_algorithm'),
                get_string('testsneedqtype', 'assignsubmission_algorithm')
            );
            $mform->hideIf('assignsubmission_algorithm_notests', 'assignsubmission_algorithm_enabled', 'notchecked');
            return;
        }
        $mform->addElement(
            'textarea',
            'assignsubmission_algorithm_tests',
            get_string('tests', 'assignsubmission_algorithm'),
            ['rows' => 8, 'cols' => 60, 'class' => 'text-monospace font-monospace']
        );
        $mform->addHelpButton('assignsubmission_algorithm_tests', 'tests', 'assignsubmission_algorithm');
        $mform->setType('assignsubmission_algorithm_tests', PARAM_RAW);
        $mform->setDefault('assignsubmission_algorithm_tests', (string) $this->get_config('tests'));
        $mform->hideIf('assignsubmission_algorithm_tests', 'assignsubmission_algorithm_enabled', 'notchecked');
        foreach (['afterinput' => 1, 'numbers' => 0, 'showtests' => 0] as $name => $default) {
            $element = 'assignsubmission_algorithm_' . $name;
            $mform->addElement('advcheckbox', $element, get_string($name, 'assignsubmission_algorithm'));
            $mform->addHelpButton($element, $name, 'assignsubmission_algorithm');
            $value = $this->get_config($name);
            $mform->setDefault($element, $value === false ? $default : (int) $value);
            $mform->hideIf($element, 'assignsubmission_algorithm_enabled', 'notchecked');
        }
    }

    /**
     * Check the tests of the settings form.
     *
     * @param array $data
     * @param array $files
     * @return array errors by field
     */
    public function settings_validation(array $data, array $files): array {
        if (empty($data['assignsubmission_algorithm_enabled'])) {
            return [];
        }
        $error = testing::parse((string) ($data['assignsubmission_algorithm_tests'] ?? ''))['error'];
        return $error === '' ? [] : ['assignsubmission_algorithm_tests' => get_string($error, 'assignsubmission_algorithm')];
    }

    /**
     * Save the settings for the Algorithm submission plugin.
     *
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        $this->set_config('hidetools', empty($data->assignsubmission_algorithm_hidetools) ? 0 : 1);
        $tpl = trim((string) ($data->assignsubmission_algorithm_template ?? ''));
        $tplmodel = $tpl !== '' ? self::decode_model($tpl) : null;
        $this->set_config('template', ($tplmodel && self::count_blocks($tplmodel) > 0) ? $tpl : '');
        if (!testing::available()) {
            return true;
        }
        $tests = (string) ($data->assignsubmission_algorithm_tests ?? '');
        $error = testing::parse($tests)['error'];
        if ($error !== '') {
            // A Moodle that does not call settings_validation: the tests are not saved and the teacher is told why.
            $this->set_error(get_string($error, 'assignsubmission_algorithm'));
            return false;
        }
        $this->set_config('tests', $tests);
        foreach (['afterinput', 'numbers', 'showtests'] as $name) {
            $field = 'assignsubmission_algorithm_' . $name;
            $this->set_config($name, empty($data->$field) ? 0 : 1);
        }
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
        if ($stored === '') {
            $stored = (string) $this->get_config('template');
        }
        $mform->addElement('hidden', self::FIELD, $stored);
        $mform->setType(self::FIELD, PARAM_RAW);
        $hostid = 'assignsubmission_algorithm_editor_' . ($submission ? (int) $submission->id : 0);
        $codeconfig = \tiny_algorithm\local\code_language::for_context($this->assignment->get_context());
        $mform->addElement(
            'static',
            'assignsubmission_algorithm_host',
            get_string('algorithm', 'assignsubmission_algorithm'),
            html_writer::div('', 'assignsubmission_algorithm_container', [
                'id' => $hostid,
                'data-settings' => json_encode([
                    'lang' => current_language(),
                    'hideTools' => !empty($this->get_config('hidetools')),
                    'codeConfig' => $codeconfig,
                    'tests' => $this->get_config('showtests') ? $this->get_tests() : [],
                    'check' => $this->check_options(),
                ]),
            ])
        );
        $PAGE->requires->js_call_amd('assignsubmission_algorithm/editor', 'initEditor', [$hostid, self::FIELD]);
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
        $summary = get_string('blockssummary', 'assignsubmission_algorithm', (int) $rec->blockcount);
        $results = $this->graders_results($rec);
        if ($results) {
            $passed = count(array_filter($results, fn($r) => $r['pass']));
            $summary .= html_writer::div(get_string(
                'testssummary',
                'assignsubmission_algorithm',
                (object) ['passed' => $passed, 'total' => count($results)]
            ), 'small');
        }
        return $summary;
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
        $PAGE->requires->js_call_amd('assignsubmission_algorithm/editor', 'initViewer', [$hostid]);
        $results = $this->graders_results($rec);
        $report = $results ? $this->results_report($results) : '';
        return $report . html_writer::div('', 'assignsubmission_algorithm_container', [
                'id' => $hostid,
                'data-payload' => (string) $rec->algorithm,
                'data-settings' => json_encode([
                    'lang' => current_language(),
                    'codeConfig' => $codeconfig,
                ]),
            ]);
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
     * Produce a downloadable JSON file for each submission (used by "Download all submissions").
     *
     * @param stdClass $submission
     * @param stdClass $user
     * @return array filename => content
     */
    public function get_files(stdClass $submission, stdClass $user) {
        $rec = $this->get_algorithm_record((int) $submission->id);
        if (!$rec || empty($rec->algorithm)) {
            return [];
        }
        $model = self::decode_model((string) $rec->algorithm);
        if (!$model) {
            return [];
        }
        return ['algorithm.json' => [json_encode($model, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)]];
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
