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
 * English strings for assignsubmission_algorithm.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Only the output after the last input';
$string['afterinput_help'] = 'If checked, the text the algorithm writes before it reads its last input, such as a question to the user, is not compared.';
$string['algorithm'] = 'Algorithm flowchart';
$string['blockssummary'] = '{$a} blocks';
$string['cachedef_results'] = 'Test results of submitted algorithms';
$string['default'] = 'Enabled by default';
$string['default_help'] = 'If set, this submission method will be enabled by default for all new assignments.';
$string['enabled'] = 'Algorithm flowchart';
$string['enabled_help'] = 'If enabled, students can draw and run an algorithm flowchart directly as their assignment submission.';
$string['errortests'] = 'The tests are not written correctly: each test needs its inputs, a line ===, and the expected output, with a line --- between tests; the inputs and the output are at most 4 KB.';
$string['errortoomanytests'] = 'There are more than 10 tests.';
$string['hidetools'] = 'Hide generated code and file tools';
$string['hidetools_help'] = 'Students do not see generated code or .fprg import/export while drawing their submission.';
$string['numbers'] = 'Compare only the numbers';
$string['numbers_help'] = 'If checked, only the numbers of the output are compared, so the words around them do not matter.';
$string['pluginname'] = 'Algorithm flowchart';
$string['privacy:metadata:algorithmpurpose'] = 'The flowchart algorithm submitted by the student.';
$string['privacy:metadata:assignmentid'] = 'Assignment ID.';
$string['privacy:metadata:blockcountpurpose'] = 'Number of blocks in the submitted flowchart.';
$string['privacy:metadata:submissionpurpose'] = 'The submission ID that links to submissions for the user.';
$string['privacy:metadata:tablepurpose'] = 'Stores the flowchart algorithm submitted for each assignment attempt.';
$string['showtests'] = 'Students see the tests';
$string['showtests_help'] = 'If checked, students see the inputs and the expected outputs under the editor and can run the tests before they submit.';
$string['suggestedgrade'] = 'Suggested grade: {$a->grade} of {$a->max}. It is not saved; enter the grade yourself.';
$string['template'] = 'Starter flowchart (optional)';
$string['template_help'] = 'Optional starting diagram given to students when they begin their submission. You can lock blocks that students should not change.';
$string['testdetail'] = 'Inputs: {$a->inputs}
Expected: {$a->expected}
Got: {$a->actual}';
$string['testfailed'] = 'Test {$a}: failed';
$string['testpassed'] = 'Test {$a}: passed';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Tests run on the algorithm of a student and suggest a grade. Write the inputs, one per line, then a line with three equal signs ===, then the expected output. Put a line with three hyphens --- between tests, up to 10 tests. The teacher sees the result of every test with each submission; the grade is never entered automatically.';
$string['testsneedqtype'] = 'To test submissions, install the Algorithm question type (qtype_algorithm): the tests run with its interpreter.';
$string['testssummary'] = 'Tests passed: {$a->passed} of {$a->total}';
