@assignsubmission @assignsubmission_algorithm
Feature: Submit an Algorithm flowchart in an assignment
  As a student
  In order to submit a flowchart for an assignment
  I need the Algorithm flowchart editor to appear on the submission form

  Background:
    Given the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | student1 | Student   | One      | student1@example.com |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |
    And the following "activities" exist:
      | activity | course | name            | assignsubmission_algorithm_enabled | assignsubmission_file_enabled | assignsubmission_onlinetext_enabled |
      | assign   | C1     | Flowchart task  | 1                                  | 0                             | 0                                   |

  @javascript
  Scenario: A student sees the Algorithm flowchart editor when adding a submission
    Given I am on the "Flowchart task" "assign activity" page logged in as student1
    When I press "Add submission"
    Then ".tiny_algorithm-editor" "css_element" should exist
    And ".tiny_algorithm-canvas svg" "css_element" should exist
