<?php

function getFeaturedCourse($courses) {
		return array_filter($courses, fn($course) => (
				$course["rating"] >= 4
			));
}

function getCourseSummary($courses) {
	return array_map(fn($course) => (
		$course["title"] . "==>" . $course["type"] . "Number of lessons: " . $course["lessons"]
	), $courses);
}

function getTotalLessons($courses) {
	return array_reduce($courses, fn($total, $course) => ($total + $course["lessons"]), 0);
}


?>