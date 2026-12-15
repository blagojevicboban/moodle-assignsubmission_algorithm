# Changelog

## 0.1.0 (2026-12-15)

- First release: students draw and run a Flowgorithm-style algorithm flowchart (the tiny_algorithm editor) as their
  assignment submission; the teacher opens each submission in the grader as a runnable viewer (Run, Step, watch, generated
  code).
- Setting of the assignment: hide the generated code and the .fprg import/export from students (for exams).
- The flowchart is stored as a base64 JSON model (up to 512 KB) with the number of blocks; garbage is never stored.
- Backup and restore, the Privacy API (export and deletion), copy of a submission, remove and delete of an assignment.
- Strings in English, Serbian Latin and Serbian Cyrillic; PHPUnit tests; Moodle Plugin CI on Moodle 4.5 to 5.3.
- Requires tiny_algorithm 2.46.0 (2026121502).
