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

use assignsubmission_algorithm\local\testing;

/**
 * The tests of an assignment and the grade they suggest.
 *
 * @package    assignsubmission_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assignsubmission_algorithm\local\testing
 */
final class testing_test extends \basic_testcase {
    /**
     * Inputs and expected output, with --- between tests.
     */
    public function test_parse(): void {
        $parsed = testing::parse("2\r\n3\r\n===\r\n5\r\n---\r\n===\r\nHello\r\n");
        $this->assertSame('', $parsed['error']);
        $this->assertSame([['inputs' => "2\n3", 'expected' => '5'], ['inputs' => '', 'expected' => 'Hello']], $parsed['tests']);
        $this->assertSame(['tests' => [], 'error' => ''], testing::parse("  \n"));
    }

    /**
     * A test without ===, too long, or too many tests are errors.
     */
    public function test_parse_errors(): void {
        $this->assertSame('errortests', testing::parse('5')['error']);
        $this->assertSame('errortests', testing::parse(str_repeat('1', 4097) . "\n===\n1")['error']);
        $this->assertSame('errortoomanytests', testing::parse(implode("\n---\n", array_fill(0, 11, "1\n===\n1")))['error']);
    }

    /**
     * The share of passed tests, in the points of the assignment; nothing for a scale or without tests.
     */
    public function test_suggested_grade(): void {
        $this->assertSame(7.5, testing::suggested_grade(3, 4, 10.0));
        $this->assertSame(33.33, testing::suggested_grade(1, 3, 100.0));
        $this->assertSame(0.0, testing::suggested_grade(0, 2, 10.0));
        $this->assertNull(testing::suggested_grade(1, 1, -3.0));
        $this->assertNull(testing::suggested_grade(1, 1, 0.0));
        $this->assertNull(testing::suggested_grade(0, 0, 10.0));
    }
}
