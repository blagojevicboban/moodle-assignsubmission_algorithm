# Changelog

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
