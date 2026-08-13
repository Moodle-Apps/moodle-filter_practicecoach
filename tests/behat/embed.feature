@filter @filter_practicecoach @javascript
Feature: Embed Practice Coach widgets in course content
  In order to show the widgets full width in the course page
  As a teacher
  I need to embed them with filter tags

  Background:
    Given the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "users" exist:
      | username | firstname | lastname |
      | student1 | Student   | One      |
      | student2 | Student   | Two      |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |
      | student2 | C1     | student |
    And the following "block_practicecoach > ranking cache rows" exist:
      | course | user     | score | attempts | position |
      | C1     | student1 | 90.00 | 10       | 1        |
      | C1     | student2 | 80.00 | 10       | 2        |
    And the following "activities" exist:
      | activity | course | idnumber | intro                                          |
      | label    | C1     | label1   | Embedded: {pc_ranking} {pc_advisor} {pc_generator} |

  Scenario: Student sees the embedded widgets full width
    When I am on the "C1" course page logged in as "student1"
    Then I should see "Course ranking"
    And I should see "Practice advisor"
    And I should see "Practice quiz generator"
    And I should see "Student One"
    And I should see "Student #2"
    And I should not see "Student Two"
