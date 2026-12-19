<?php
/*
  =====================================================================
  functions.php - the FUNCTION LIBRARY for Study Corner (Week 2)

  This file contains ONLY functions: no HTML, no data, no output.
  index.php loads it with:  require_once 'functions.php';
  and then calls these functions wherever it needs them.

  A function = a named, reusable block of code.
    - It can take inputs  (parameters), e.g. $weeks, $courses, $level
    - It can give back a result with `return`
  =====================================================================
*/


/*
  formatDuration()
  Turns a number of weeks into readable text.
    formatDuration(1)  -> "1 week"
    formatDuration(6)  -> "6 weeks"

  Input:  $weeks (a number)
  Output: text (a string)
*/
function formatDuration($weeks) {
    // The ? : is a short if/else (called the "ternary operator"):
    // IF $weeks is exactly 1, return "1 week", OTHERWISE return "<number> weeks".
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}


/*
  getCoursesByLevel()
  Keeps ONLY the courses at one level, using array_filter.
    getCoursesByLevel($featuredCourses, "Beginner") -> only the Beginner courses

  Input:  $courses (the full list), $level (e.g. "Beginner")
  Output: a shorter list of courses

  array_filter = "KEEP SOME": it checks every item with a rule.
  If the rule is true, the item stays. If false, it is left out.
*/
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        // fn($course) => ...  is a short "arrow function": the rule to check.
        // It runs once for every course and keeps it only if its Level matches.
        fn($course) => $course["category"]["Level"] === $level
    );
}


/*
  getCourseSummaries()
  Builds one line of text for every course, in the form "Title (Length)",
  using array_map.
    e.g. "Web Development (6 weeks)"

  Input:  $courses (the full list)
  Output: a list of text lines, one per course

  array_map = "CHANGE EACH ONE": it runs the same change on every item
  and gives back a NEW list with the results (the original is not changed).
*/
function getCourseSummaries($courses) {
    return array_map(
        // The dot (.) joins pieces of text together in PHP.
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}


/*
  getTotalWeeks()
  Adds up the length of every course into ONE number, using array_reduce.
    e.g. 6 + 4 + 5 + 2 + 1 = 18

  Input:  $courses (the full list)
  Output: a number (total weeks)

  array_reduce = "ADD THEM UP INTO ONE VALUE".
  It keeps a running total (the "accumulator", here called $total).
  It starts at 0 (the last argument) and, for each course, adds its weeks.
*/
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        // (int) turns the text "6 weeks" into the number 6, so it can be added.
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
