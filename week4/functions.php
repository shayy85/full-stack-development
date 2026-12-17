
<?php

// course duration format
function formatDuration($weeks) {

    return $weeks === 1 ? "1 week" : $weeks . " weeks";

}


// filtering courses by level
function getCoursesByLevel($courses, $level) {

    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );

}


// generating courses summery
function getCourseSummaries($courses) {

    return array_map(
        fn($course) => $course["title"] . " (" .
        formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );

}


// calculating total course duration
function getTotalWeeks($courses) {

    return array_reduce(
        $courses,
        fn($total, $course) => $total +
        (int) $course["category"]["Length"],
        0
    );

}

?>
