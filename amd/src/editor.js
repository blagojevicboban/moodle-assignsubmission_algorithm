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
 * Algorithm assignment submission editor (student) and runnable viewer (teacher Grader / review).
 *
 * @module     assignsubmission_algorithm/editor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {AlgorithmEditor} from 'tiny_algorithm/editor';
import {AlgorithmRunner} from 'tiny_algorithm/runner';
import {createProgram, deserialize, serialize} from 'tiny_algorithm/model';
import {TestsPanel} from 'tiny_algorithm/tests';
import {load as loadStrings} from 'tiny_algorithm/langstrings';

/**
 * Decode a base64-encoded model string or return an empty program.
 *
 * @param {string} raw
 * @returns {Object}
 */
const decodeOrEmpty = (raw) => {
    try {
        return raw ? deserialize(raw) : createProgram();
    } catch (e) {
        return createProgram();
    }
};

/**
 * Mount the interactive flowchart editor inside the assignment submission form.
 *
 * @param {string} hostId container element id
 * @param {string} fieldName hidden input name
 * @param {string} lang UI language code
 * @param {boolean} hideTools hide code panel and file import/export
 * @param {Object} [codeConfig] site/course code language settings
 * @param {Array} [tests] tests the student may run, [{inputs, expected}]
 * @param {Object} [check] what the tests compare
 */
export const initEditor = async(hostId, fieldName, lang, hideTools = false, codeConfig = {}, tests = [], check = {}) => {
    await loadStrings();
    const host = document.getElementById(hostId);
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (!host || !input) {
        return;
    }
    const program = decodeOrEmpty(input.value);
    const editor = new AlgorithmEditor(host, {
        program,
        lang,
        showCode: !hideTools,
        fileTools: !hideTools,
        codeConfig,
        onChange: (updated) => {
            input.value = serialize(updated);
        },
    });
    input.value = serialize(editor.getProgram());
    if (tests.length) {
        new TestsPanel(host, {tests, mode: 'student', lang, check, codeConfig, getProgram: () => editor.getProgram()});
    }
};

/**
 * Mount the runnable flowchart viewer for teacher grading or submission review.
 *
 * @param {string} hostId container element id
 * @param {string} encoded base64-encoded JSON flowchart model
 * @param {string} lang UI language code
 * @param {Object} [codeConfig] site/course code language settings
 */
export const initViewer = async(hostId, encoded, lang, codeConfig = {}) => {
    await loadStrings();
    const host = document.getElementById(hostId);
    if (!host || !encoded) {
        return;
    }
    const program = decodeOrEmpty(encoded);
    new AlgorithmRunner(host, program, {
        lang,
        showCode: true,
        showWatch: true,
        codeConfig,
    });
};

/**
 * Mount the teacher's starter template editor (with block locking enabled) inside assignment settings.
 *
 * @param {string} hostId container element id
 * @param {string} fieldName hidden input name
 * @param {string} lang UI language code
 */
export const initTemplateEditor = async(hostId, fieldName, lang) => {
    await loadStrings();
    const host = document.getElementById(hostId);
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (!host || !input) {
        return;
    }
    const program = decodeOrEmpty(input.value);
    const editor = new AlgorithmEditor(host, {
        program,
        lang,
        showCode: false,
        fileTools: true,
        lockTools: true,
        onChange: (updated) => {
            input.value = serialize(updated);
        },
    });
    if (input.value) {
        input.value = serialize(editor.getProgram());
    }
};
