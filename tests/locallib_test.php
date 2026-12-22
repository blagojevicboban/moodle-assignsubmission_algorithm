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

namespace assignsubmission_algorithm;

use mod_assign_test_generator;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');
require_once($CFG->dirroot . '/mod/assign/submission/algorithm/locallib.php');

/**
 * Tests of the Algorithm flowchart submission plugin in an assignment.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assign_submission_algorithm
 */
final class locallib_test extends \advanced_testcase {
    use mod_assign_test_generator;

    /**
     * A small flowchart: an If with one block in each branch and one block after it.
     *
     * @return array
     */
    private function model(): array {
        return ['functions' => [['name' => 'Main', 'body' => [
            ['type' => 'declare', 'name' => 'x'],
            ['type' => 'if', 'then' => [['type' => 'output']], 'else' => [['type' => 'assign']]],
        ]]]];
    }

    /**
     * Encode a model as the form field holds it.
     *
     * @param array $model
     * @return string
     */
    private function encode(array $model): string {
        return base64_encode(json_encode($model));
    }

    /**
     * Make an assignment with the plugin and a student who is logged in.
     *
     * @return array the assign object, the student and the plugin
     */
    private function setup_assignment(): array {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $assign = $this->create_instance($course, ['assignsubmission_algorithm_enabled' => 1]);
        $this->setUser($student->id);
        return [$assign, $student, $assign->get_submission_plugin_by_type('algorithm')];
    }

    /**
     * Blocks are counted in the branches too.
     */
    public function test_count_blocks(): void {
        $this->assertSame(4, \assign_submission_algorithm::count_blocks($this->model()));
        $this->assertSame(0, \assign_submission_algorithm::count_blocks(null));
        $this->assertSame(0, \assign_submission_algorithm::count_blocks(['functions' => []]));
    }

    /**
     * Only a base64 JSON model with functions is accepted.
     */
    public function test_decode_model(): void {
        $model = $this->model();
        $this->assertSame($model, \assign_submission_algorithm::decode_model($this->encode($model)));
        $this->assertNull(\assign_submission_algorithm::decode_model(''));
        $this->assertNull(\assign_submission_algorithm::decode_model('not base64 !!'));
        $this->assertNull(\assign_submission_algorithm::decode_model(base64_encode('{"a":1}')));
        $this->assertNull(\assign_submission_algorithm::decode_model(str_repeat('A', 524289)));
    }

    /**
     * Saving stores the model and the block count; an empty plugin is empty.
     */
    public function test_save_and_read(): void {
        global $DB;
        [$assign, $student, $plugin] = $this->setup_assignment();
        $submission = $assign->get_user_submission($student->id, true);
        $this->assertTrue($plugin->is_empty($submission));

        $encoded = $this->encode($this->model());
        $this->assertTrue($plugin->save($submission, (object) [\assign_submission_algorithm::FIELD => $encoded]));
        $record = $DB->get_record('assignsubmission_algorithm', ['submission' => $submission->id], '*', MUST_EXIST);
        $this->assertSame($encoded, $record->algorithm);
        $this->assertEquals(4, $record->blockcount);
        $this->assertFalse($plugin->is_empty($submission));
        $showlink = false;
        $this->assertStringContainsString('4', $plugin->view_summary($submission, $showlink));
        $this->assertTrue($showlink);
    }

    /**
     * Saving garbage stores nothing, and a second save updates the same record.
     */
    public function test_save_invalid_and_update(): void {
        global $DB;
        [$assign, $student, $plugin] = $this->setup_assignment();
        $submission = $assign->get_user_submission($student->id, true);
        $plugin->save($submission, (object) [\assign_submission_algorithm::FIELD => 'garbage']);
        $this->assertTrue($plugin->is_empty($submission));

        $plugin->save($submission, (object) [\assign_submission_algorithm::FIELD => $this->encode($this->model())]);
        $this->assertSame(1, $DB->count_records('assignsubmission_algorithm', ['submission' => $submission->id]));
        $this->assertFalse($plugin->is_empty($submission));
    }

    /**
     * The graders see the results of the tests and a suggested grade; the student does not, and no grade is written.
     */
    public function test_tests_and_suggested_grade(): void {
        global $DB;
        if (!\assignsubmission_algorithm\local\testing::available()) {
            $this->markTestSkipped('qtype_algorithm is not installed');
        }
        [$assign, $student, $plugin] = $this->setup_assignment();
        $plugin->set_config('tests', "3\n===\n6\n---\n4\n===\n9");
        $model = ['functions' => [['name' => 'Main', 'params' => [], 'body' => [
            ['id' => 'a', 'type' => 'declare', 'name' => 'n', 'vartype' => 'Integer'],
            ['id' => 'b', 'type' => 'input', 'target' => 'n'],
            ['id' => 'c', 'type' => 'output', 'expr' => 'n * 2'],
        ]]]];
        $submission = $assign->get_user_submission($student->id, true);
        $plugin->save($submission, (object) [\assign_submission_algorithm::FIELD => $this->encode($model)]);

        $showlink = false;
        $this->assertStringNotContainsString('1 of 2', $plugin->view_summary($submission, $showlink));

        $this->setAdminUser();
        $this->assertStringContainsString('1 of 2', $plugin->view_summary($submission, $showlink));
        $view = $plugin->view($submission);
        $this->assertStringContainsString('Suggested grade: 50 of 100', $view);
        $this->assertStringContainsString('Test 2: failed', $view);
        $this->assertSame(0, $DB->count_records('assign_grades'));
    }

    /**
     * Removing a submission deletes the record.
     */
    public function test_remove(): void {
        global $DB;
        [$assign, $student, $plugin] = $this->setup_assignment();
        $submission = $assign->get_user_submission($student->id, true);
        $plugin->save($submission, (object) [\assign_submission_algorithm::FIELD => $this->encode($this->model())]);
        $plugin->remove($submission);
        $this->assertFalse($DB->record_exists('assignsubmission_algorithm', ['submission' => $submission->id]));
    }
}
