# Changelog

## 0.3.1 (2027-01-01)

- Fixed (#1): the saved work and the settings of the exercise reach JavaScript as data attributes of the element, not as js_call_amd arguments, which Moodle limits to 1024 characters. A developer debugging notice on the submission pages is gone.

## 0.3.0 (2026-12-27)

- **Starter flowchart template:** teachers can provide an optional starting diagram (with locked blocks) in the assignment settings, pre-filled for new student submissions.
- **Bulk download of submissions:** *Download all submissions* now includes each student's flowchart as `algorithm.json`.
- **Mustache template:** test results and suggested grade are rendered via `templates/test_results.mustache`.
- **15 languages & Behat test:** expanded translations from 3 to all 15 languages of the Algorithm family and added a baseline Behat test (`tests/behat/submission.feature`).
- Requires tiny_algorithm 2.49.0.

## 0.2.1 (2026-12-22)

- Fixed: the teacher's view of a submission showed no flowchart (the runner was called with wrong arguments). It was so since 0.1.0.

## 0.2.0 (2026-12-22)

- **Tests and a suggested grade:** the settings of the assignment take up to 10 tests (inputs, ===, expected output). With each submission the teacher sees which tests passed and a suggested grade; the grading table shows the count. The grade is never written automatically. Options: compare only the output after the last input, only the numbers, and let students see and run the tests. The tests need qtype_algorithm (its interpreter runs them on the server).
- Fixed: the setting *Hide generated code and file tools* had no effect.

## 0.1.0 (2026-12-15)

- First release: students draw and run a Flowgorithm-style algorithm flowchart (the tiny_algorithm editor) as their
  assignment submission; the teacher opens each submission in the grader as a runnable viewer (Run, Step, watch, generated
  code).
- Setting of the assignment: hide the generated code and the .fprg import/export from students (for exams).
- The flowchart is stored as a base64 JSON model (up to 512 KB) with the number of blocks; garbage is never stored.
- Backup and restore, the Privacy API (export and deletion), copy of a submission, remove and delete of an assignment.
- Strings in English, Serbian Latin and Serbian Cyrillic; PHPUnit tests; Moodle Plugin CI on Moodle 4.5 to 5.3.
- Requires tiny_algorithm 2.46.0 (2026121502).
