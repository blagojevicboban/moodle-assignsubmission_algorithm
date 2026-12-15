# Algorithm Flowchart Submission (Moodle Assignment Submission Plugin)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-assignsubmission_algorithm/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-assignsubmission_algorithm/actions/workflows/ci.yml)

**Algorithm flowchart** (`assignsubmission_algorithm`) lets students draw, run and submit Flowgorithm-style algorithm flowcharts directly inside a Moodle **Assignment**, and lets teachers run and step through each submission right inside the Moodle Grader interface alongside rubrics and feedback.

## Requirements

- **Moodle**: 4.5 LTS to 5.3
- **PHP**: 8.2+
- **[tiny_algorithm](https://github.com/blagojevicboban/moodle-tiny_algorithm)** 2.46.0 or newer: must be installed first (it provides the editor and the runner)

## Installation

Extract to `mod/assign/submission/algorithm` (`public/mod/assign/submission/algorithm` in Moodle 5.1+) and visit **Site administration → Notifications**.

## Setup

In the settings of an assignment, under **Submission types**, enable **Algorithm flowchart**. The option *Hide generated code and file tools* hides the generated code and the .fprg import/export from students (useful for exams).

## Privacy

The flowchart is stored with the submission and is included in the Moodle privacy export and deletion, backup and restore. Nothing is sent to an external service.

## License

GNU GPL v3 or later.
