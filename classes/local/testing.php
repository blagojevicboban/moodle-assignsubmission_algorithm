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

namespace assignsubmission_algorithm\local;

/**
 * The tests of an assignment and the grade they suggest. The algorithm runs on the server with the interpreter of
 * qtype_algorithm, so the tests work only when that plugin is installed.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class testing {
    /** The most tests of one assignment. */
    const MAX_TESTS = 10;

    /** The most bytes of the inputs or of the expected output of one test. */
    const MAX_TEST_BYTES = 4096;

    /**
     * Is the interpreter installed?
     *
     * @return bool
     */
    public static function available(): bool {
        return class_exists('\qtype_algorithm\local\tester');
    }

    /**
     * Read the tests the teacher wrote: the inputs (one per line), a line ===, the expected output, and a line ---
     * between tests.
     *
     * @param string $text
     * @return array ['tests' => [['inputs' => string, 'expected' => string]], 'error' => string key or '']
     */
    public static function parse(string $text): array {
        $text = trim(str_replace("\r\n", "\n", $text));
        if ($text === '') {
            return ['tests' => [], 'error' => ''];
        }
        $tests = [];
        foreach (preg_split('/^---[ \t]*$/m', $text) as $block) {
            $parts = preg_split('/^===[ \t]*$/m', $block);
            if (count($parts) !== 2) {
                return ['tests' => [], 'error' => 'errortests'];
            }
            $inputs = trim($parts[0], "\n");
            $expected = trim($parts[1], "\n");
            if (strlen($inputs) > self::MAX_TEST_BYTES || strlen($expected) > self::MAX_TEST_BYTES) {
                return ['tests' => [], 'error' => 'errortests'];
            }
            $tests[] = ['inputs' => $inputs, 'expected' => $expected];
        }
        if (count($tests) > self::MAX_TESTS) {
            return ['tests' => [], 'error' => 'errortoomanytests'];
        }
        return ['tests' => $tests, 'error' => ''];
    }

    /**
     * Run the tests on a submitted algorithm. The results are cached, so the grading table does not run them again.
     *
     * @param array $model decoded algorithm
     * @param array $tests as parse() gives them
     * @param array $check what is compared, see \qtype_algorithm\local\tester::checked_output()
     * @return array results of tester::run_tests
     */
    public static function run(array $model, array $tests, array $check): array {
        $cache = \cache::make('assignsubmission_algorithm', 'results');
        // Error messages are in the user's language, and a new interpreter may give other results.
        $key = sha1(json_encode([get_config('qtype_algorithm', 'version'), current_language(), $model, $tests, $check]));
        $results = $cache->get($key);
        if (!is_array($results)) {
            $results = \qtype_algorithm\local\tester::run_tests(
                $model,
                $tests,
                $check,
                get_string('noinput', 'qtype_algorithm')
            );
            $cache->set($key, $results);
        }
        return $results;
    }

    /**
     * The grade the passed tests suggest.
     *
     * @param int $passed
     * @param int $total
     * @param float $maxgrade maximum points of the assignment (0 or less for a scale or no grade)
     * @return float|null null when there is nothing to suggest
     */
    public static function suggested_grade(int $passed, int $total, float $maxgrade): ?float {
        return $total > 0 && $maxgrade > 0 ? round($maxgrade * $passed / $total, 2) : null;
    }
}
