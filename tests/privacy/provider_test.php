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

namespace assignsubmission_algorithm\privacy;

use mod_assign\privacy\assign_plugin_request_data;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/tests/privacy/provider_test.php');

/**
 * Tests of the privacy provider of the Algorithm flowchart submission.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assignsubmission_algorithm\privacy\provider
 */
final class provider_test extends \mod_assign\tests\provider_testcase {
    /**
     * Make an assignment with a submitted flowchart.
     *
     * @return array the assign object, the student and the submission
     */
    private function submit_flowchart(): array {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $assign = $this->create_instance(['course' => $course, 'assignsubmission_algorithm_enabled' => 1]);
        $this->setUser($student->id);
        $submission = $assign->get_user_submission($student->id, true);
        $plugin = $assign->get_submission_plugin_by_type('algorithm');
        $model = ['functions' => [['name' => 'Main', 'body' => [['type' => 'declare', 'name' => 'x']]]]];
        $plugin->save($submission, (object) [
            \assign_submission_algorithm::FIELD => base64_encode(json_encode($model)),
        ]);
        return [$assign, $student, $submission];
    }

    /**
     * The metadata lists the table.
     */
    public function test_get_metadata(): void {
        $collection = new \core_privacy\local\metadata\collection('assignsubmission_algorithm');
        $this->assertNotEmpty(provider::get_metadata($collection));
    }

    /**
     * The flowchart is exported.
     */
    public function test_export(): void {
        [$assign, $student, $submission] = $this->submit_flowchart();
        $context = $assign->get_context();
        $exportdata = new assign_plugin_request_data($context, $assign, $submission, [], null);
        provider::export_submission_user_data($exportdata);
        $this->assertTrue(\core_privacy\local\request\writer::with_context($context)->has_any_data());
    }

    /**
     * Deleting for a user removes the record.
     */
    public function test_delete_for_user(): void {
        global $DB;
        [$assign, $student, $submission] = $this->submit_flowchart();
        $requestdata = new assign_plugin_request_data($assign->get_context(), $assign, $submission, [], $student);
        provider::delete_submission_for_userid($requestdata);
        $this->assertFalse($DB->record_exists('assignsubmission_algorithm', ['submission' => $submission->id]));
    }

    /**
     * Deleting for the context removes every record of the assignment.
     */
    public function test_delete_for_context(): void {
        global $DB;
        [$assign, $student, $submission] = $this->submit_flowchart();
        $requestdata = new assign_plugin_request_data($assign->get_context(), $assign);
        provider::delete_submission_for_context($requestdata);
        $this->assertSame(0, $DB->count_records('assignsubmission_algorithm', ['assignment' => $assign->get_instance()->id]));
    }
}
