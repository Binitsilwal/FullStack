<?php

// Function 1: Format course duration
function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Function 2: Get courses by level
function getCoursesByLevel($courses, $level) {
    return array_filter($courses, function ($course) use ($level) {
        return $course['LevelName'] === $level;
    });
}

// Function 3: Get course summaries
function getCourseSummaries($courses) {
    return array_map(function ($course) {
        return $course['Title'] . ' (' . formatDuration($course['LengthWeeks']) . ')';
    }, $courses);
}

// Function 4: Calculate total study weeks
function getTotalWeeks($courses) {
    return array_reduce($courses, function ($total, $course) {
        return $total + (int) $course['LengthWeeks'];
    }, 0);
}

// Function 5: Work out the image URL
// Old rows hold "image/course1.jpg.png". New uploads hold only a filename.
function courseImageSrc($imagePath) {
    if (empty($imagePath)) {
        return '';
    }
    if (strpos($imagePath, '/') !== false) {
        return $imagePath;
    }
    return 'uploads/' . rawurlencode($imagePath);
}