

<?php


require_once 'functions.php';



$featuredCourses = [

    [
        "title" => "Course 1: HTML Basics",
        "description" => "Learn headings, paragraphs, lists, links and images step by step.",
        "image" => "image/course1.jpg.png",
        "alt" => "HTML basics course",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ],
        "link" => "course1.html"
    ],

    [
        "title" => "Course 2: CSS Styling",
        "description" => "Add colors, fonts and spacing to make your pages look great.",
        "image" => "image/course2.jpg.png",
        "alt" => "CSS styling course",
        "category" => [
            "Level" => "Beginner",
            "Length" => 5
        ],
        "link" => "#"
    ],

    [
        "title" => "Course 3: Responsive Design",
        "description" => "Build websites that work on mobile, tablet and desktop.",
        "image" => "image/course3.jpg.png",
        "alt" => "Responsive design course",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ],
        "link" => "#"
    ]

];


// ========================================
// TASK 3 AND 4: CALL REUSABLE FUNCTIONS
// ========================================

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hamro Online School Nepal</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- TOP BAR -->

    <header class="navbar">

        <a href="#home" class="logo">

            <img src="image/logo.png.png"
                 alt="Hamro Online School logo">

            <span>Hamro Online School</span>

        </a>

        <nav>

            <a href="#home">Home</a>

            <a href="#courses">Courses</a>

            <a href="#resources">Resources</a>

            <a href="#about">About Us</a>

        </nav>

    </header>


    <main>

        <!-- INTRODUCTION -->

        <section class="intro" id="home">

            <div class="intro-text">

                <h1>Learn HTML and CSS Online</h1>

                <p>
                    Welcome to our online learning platform!
                    Explore the fundamentals of HTML and CSS,
                    build your coding skills, and create amazing websites.
                    Learn at your own pace and turn your ideas into reality!
                </p>

            </div>

            <div class="intro-image">

                <img src="image/intro.jpg.png"
                     alt="Students learning web development together">

            </div>

        </section>


        <!-- SEARCH -->

        <section class="search">

            <input type="text"
                   placeholder="Search for a course...">

            <button>Search</button>

        </section>


        <!-- PAGE LAYOUT -->

        <div class="page-layout">

            <div class="content">


                <!-- TASK 2: ALL COURSES USING FOREACH -->

                <section class="courses" id="courses">

                    <h2>All Courses</h2>

                    <div class="course-list">

                        <?php foreach ($featuredCourses as $course): ?>

                            <article class="course-card">

                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                                >

                                <h3>
                                    <?= htmlspecialchars($course["title"]) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course["description"]) ?>
                                </p>

                                <p>
                                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                                </p>

                                <a href="<?= htmlspecialchars($course["link"]) ?>"
                                   class="btn">
                                    View Course
                                </a>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>


                <!-- TASK 3.1: BEGINNER COURSES -->

                <section class="courses">

                    <h2>Beginner Courses</h2>

                    <div class="course-list">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="course-card">

                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                                >

                                <h3>
                                    <?= htmlspecialchars($course["title"]) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course["description"]) ?>
                                </p>

                                <p>
                                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>


                <!-- TASK 3.2: COURSE SUMMARIES -->

                <section class="courses">

                    <h2>Course at a Glance</h2>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li>
                                <?= htmlspecialchars($summary) ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </section>


                <!-- TASK 3.3: TOTAL COURSE WEEKS -->

                <section class="courses">

                    <h2>Total Study Time</h2>

                    <p>
                        Total study time:
                        <?= formatDuration($totalWeeks) ?>
                    </p>

                </section>


                <!-- STUDY RESOURCES -->

                <section class="resources" id="resources">

                    <h2>Study Resources</h2>

                    <ul>

                        <li>
                            <a href="https://developer.mozilla.org"
                               target="_blank">
                                MDN Web Docs
                            </a>
                        </li>

                        <li>
                            <a href="https://www.freecodecamp.org"
                               target="_blank">
                                FreeCodeCamp
                            </a>
                        </li>

                        <li>
                            <a href="https://web.dev/learn"
                               target="_blank">
                                Web Development Learning
                            </a>
                        </li>

                    </ul>

                </section>


                <!-- ABOUT US -->

                <section class="about" id="about">

                    <h2>About Us</h2>

                    <p>
                        Welcome to Hamro Online School Nepal.
                        Our platform helps students learn web development
                        and improve their coding skills.
                    </p>

                </section>


            </div>


            <!-- SIDEBAR -->

            <aside class="sidebar">

                <h3>Announcements</h3>

                <ul>

                    <li>New batch starts next Sunday</li>

                    <li>Workshop on Friday at 3 PM</li>

                    <li>Assignment 1 due this week</li>

                </ul>


                <h3>Study Tips</h3>

                <ol>

                    <li>Practice daily</li>

                    <li>Build small projects</li>

                    <li>Read MDN docs</li>

                </ol>

            </aside>


        </div>

    </main>


    <!-- FOOTER -->

    <footer>

        <p>
            &copy; 2026 Hamro Online School Nepal. All rights reserved.
        </p>

    </footer>

</body>

</html>
