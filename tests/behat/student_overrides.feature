@local @local_activityoverrides
Feature: Students with an override use their own dates
  In order to post or submit after the activity dates
  As a student with an override
  I need to see my own dates and be able to act inside them

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher  | Teacher   | One      | teacher@example.com  |
      | student1 | Student   | One      | student1@example.com |
      | student2 | Student   | Two      | student2@example.com |
    And the following "courses" exist:
      | fullname | shortname | category | showactivitydates |
      | Course 1 | C1        | 0        | 1                 |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher  | C1     | editingteacher |
      | student1 | C1     | student        |
      | student2 | C1     | student        |
    And the following "activities" exist:
      | activity | name       | course | idnumber | duedate       | cutoffdate    |
      | forum    | Test forum | C1     | forum1   | ##yesterday## | ##yesterday## |
    And the following "local_activityoverrides > overrides" exist:
      | activity | user     | duedate      | cutoffdate   |
      | forum1   | student1 | ##+2 days##  | ##+3 days##  |

  @javascript
  Scenario: Only the student with an override can post after the forum cut-off date, without its notice
    When I am on the "Test forum" "forum activity" page logged in as "student1"
    Then I should see "Add discussion topic"
    And I should not see "The cut-off date for posting to this forum is reached so you can no longer post to it."
    And I add a new discussion to "Test forum" forum with:
      | Subject | Late discussion            |
      | Message | Posted inside my extension |
    And I should see "Late discussion"
    And I am on the "Test forum" "forum activity" page logged in as "student2"
    And I should see "The cut-off date for posting to this forum is reached so you can no longer post to it."
    And I should not see "Add discussion topic"

  Scenario: The student sees their own due date in the course page and the calendar
    When I am on the "Course 1" course page logged in as "student1"
    Then I should see "##+2 days##%d %B %Y##" in the "Test forum" "activity"
    And I am viewing calendar in "upcoming" view
    And I should see "Test forum is due"
    And I am on the "Course 1" course page logged in as "student2"
    And I should see "##yesterday##%d %B %Y##" in the "Test forum" "activity"
    And I am viewing calendar in "upcoming" view
    And I should not see "Test forum is due"

  @javascript
  Scenario: Only the student with an override can submit after the workshop submissions deadline
    Given the following "activities" exist:
      | activity | name          | course | idnumber  | submissionstart | submissionend |
      | workshop | Test workshop | C1     | workshop1 | ##-3 days##     | ##yesterday## |
    And the following "local_activityoverrides > overrides" exist:
      | activity  | user     | submissionend |
      | workshop1 | student1 | ##+3 days##   |
    And I am on the "Test workshop" "workshop activity" page logged in as "teacher"
    And I change phase in workshop "Test workshop" to "Submission phase"
    # The workshop shows the button to everyone in the submission phase, and checks the deadline in the submission form.
    When I am on the "Test workshop" "workshop activity" page logged in as "student1"
    And I press "Add submission"
    Then "Title" "field" should exist
    And I am on the "Test workshop" "workshop activity" page logged in as "student2"
    And I press "Add submission"
    And "Title" "field" should not exist
