<?php

// writes the weeks as text, 1 week or 6 weeks
function formatDuration($weeks) {
  if ($weeks == 1) {
    return "1 week";
  } else {
    return $weeks . " weeks";
  }
}

// keeps only the courses that have the level I give
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// makes one line for every course like: Title (Length)
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
    $courses
  );
}

// adds the weeks of all courses and gives back one number
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}
