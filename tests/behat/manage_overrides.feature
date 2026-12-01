@local @local_activityoverrides
Feature: Manage the overrides of an activity
  In order to give some students other dates
  As a teacher
  I need to create, edit and delete overrides in the activities that support them

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher  | Teacher   | One      | teacher@example.com  |
      | student1 | Student   | One      | student1@example.com |
      | student2 | Student   | Two      | student2@example.com |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher  | C1     | editingteacher |
      | student1 | C1     | student        |
      | student2 | C1     | student        |
    And the following "groups" exist:
      | name    | course | idnumber |
      | Group 1 | C1     | G1       |
    And the following "group members" exist:
      | user     | group |
      | student1 | G1    |
    And the following "activities" exist:
      | activity | name       | course | idnumber | cutoffdate    |
      | forum    | Test forum | C1     | forum1   | ##yesterday## |
    And the following "activities" exist:
      | activity | name          | course | idnumber  |
      | workshop | Test workshop | C1     | workshop1 |
      | quiz     | Test quiz     | C1     | quiz1     |

  @javascript
  Scenario: Add, edit and delete a user override in a forum
    Given I am on the "Test forum" "forum activity" page logged in as "teacher"
    And I change window size to "large"
    When I navigate to "Overrides" in current page administration
    And I press "Add user override"
    And I set the following fields to these values:
      | Override user         | Student One                |
      | cutoffdate[enabled]   | 1                          |
      | Cut-off date          | ## 1 January 2030 08:00 ## |
    And I press "Save"
    Then I should see "Tuesday, 1 January 2030, 8:00" in the "Student One" "table_row"
    And I should see "Cut-off date" in the "Student One" "table_row"
    And I click on "Edit" "link" in the "Student One" "table_row"
    And I set the following fields to these values:
      | cutoffdate[year] | 2031 |
    And I press "Save"
    And I should see "Wednesday, 1 January 2031, 8:00" in the "Student One" "table_row"
    And I click on "Delete" "link" in the "Student One" "table_row"
    And I should see "Are you sure you want to delete the override for user Student One"
    And I press "Continue"
    And I should not see "Student One"

  @javascript
  Scenario: The override form validates the dates as the forum does
    Given I am on the "forum1" "local_activityoverrides > Overrides" page logged in as "teacher"
    And I press "Add user override"
    When I set the following fields to these values:
      | Override user             | Student Two                |
      | allowpostingfrom[enabled] | 1                          |
      | Allow posting from        | ## 2 January 2030 08:00 ## |
      | cutoffdate[enabled]       | 1                          |
      | Cut-off date              | ## 1 January 2030 08:00 ## |
    And I press "Save"
    Then I should see "The cut-off date must be later than the date posting is allowed from."
    And I am on the "forum1" "local_activityoverrides > Overrides" page
    And I should see "No user overrides have been created for this activity."

  @javascript
  Scenario: Add a group override in a workshop, with the warning about its phases
    Given I am on the "Test workshop" "workshop activity" page logged in as "teacher"
    When I navigate to "Overrides" in current page administration
    And I should see "User overrides"
    And I am on the "workshop1" "local_activityoverrides > Group overrides" page
    And I press "Add group override"
    Then I should see "These dates extend the user inside the current phase"
    And I set the following fields to these values:
      | Override group           | Group 1                    |
      | submissionend[enabled]   | 1                          |
      | Submissions deadline     | ## 1 January 2030 08:00 ## |
    And I press "Save"
    And I should see "Tuesday, 1 January 2030, 8:00" in the "Group 1" "table_row"

  # The error of the activities without overrides is tested in PHPUnit (adapters_test), as Behat fails on error pages.
  Scenario: The activities with their own overrides in Moodle go to their own page
    Given I am on the "quiz1" "local_activityoverrides > Overrides" page logged in as "teacher"
    Then I should see "No user settings overrides have been created for this quiz."
