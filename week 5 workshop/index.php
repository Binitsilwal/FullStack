<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';


$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Course c JOIN CourseLevel cl ON cl.LevelID = c.LevelID';


$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;


$sql = 'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt,
               c.LengthWeeks, c.PageLink, cl.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();


$levels = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID')
              ->fetchAll();


$allStmt = $pdo->prepare(
    'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt,
            c.LengthWeeks, c.PageLink, cl.LevelName
     FROM Course c
     JOIN CourseLevel cl ON cl.LevelID = c.LevelID
     ORDER BY c.CourseID DESC'
);
$allStmt->execute();
$allCourses = $allStmt->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);

$loggedIn = isset($_SESSION['user_id']);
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

   
    <header class="navbar">
        <a href="index.php" class="logo">
            <img src="image/logo.png.png" alt="Hamro Online School logo">
            <span>Hamro Online School</span>
        </a>
        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#about">About Us</a>
            <?php if ($loggedIn): ?>
                <a href="add.php">Add Course</a>
                <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

       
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

      
        <section class="search">
            <form method="get" action="index.php" class="search-form">
                <input type="search" name="q" placeholder="Search for a course..."
                       value="<?= htmlspecialchars($search) ?>">
                <select name="filter">
                    <option value="">All levels</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= (int) $level['LevelID'] ?>"
                            <?= (string) $level['LevelID'] === $filter ? 'selected' : '' ?>>
                            <?= htmlspecialchars($level['LevelName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Search</button>
                <a href="index.php" class="reset-link">Reset</a>
            </form>
        </section>

      
        <div class="page-layout">
            <div class="content">

               
                <section class="courses" id="courses">
                    <h2>All Courses</h2>
                    <div class="course-list">

                        <?php if (!$courses): ?>
                            <p>No records found.</p>
                        <?php endif; ?>

                        <?php foreach ($courses as $course): ?>
                            <article class="course-card">
                                <?php if (!empty($course['ImagePath'])): ?>
                                    <img src="<?= htmlspecialchars(courseImageSrc($course['ImagePath'])) ?>"
                                         alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>">
                                <?php endif; ?>

                                <h3><?= htmlspecialchars($course['Title']) ?></h3>
                                <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>
                                <p><?= htmlspecialchars($course['LevelName']) ?></p>

                                <a href="<?= htmlspecialchars($course['PageLink'] ?: '#') ?>" class="btn">
                                    View Course
                                </a>
                                <?php if ($loggedIn): ?>
                                    <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                                    <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>

                    </div>

                   
                    <div class="pagination">
                        <?php
                        for ($i = 1; $i <= $totalPages; $i++) {
                            $linkParams = ['page' => $i];
                            if ($search !== '') {
                                $linkParams['q'] = $search;
                            }
                            if ($filter !== '') {
                                $linkParams['filter'] = $filter;
                            }
                            $url = 'index.php?' . http_build_query($linkParams) . '#courses';
                            $class = ($i === $page) ? ' class="active"' : '';
                            echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
                        }
                        ?>
                    </div>
                </section>

                <!-- BEGINNER COURSES -->
                <section class="courses">
                    <h2>Beginner Courses</h2>
                    <div class="course-list">

                        <?php if (!$beginnerCourses): ?>
                            <p>No records found.</p>
                        <?php endif; ?>

                        <?php foreach ($beginnerCourses as $course): ?>
                            <article class="course-card">
                                <?php if (!empty($course['ImagePath'])): ?>
                                    <img src="<?= htmlspecialchars(courseImageSrc($course['ImagePath'])) ?>"
                                         alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>">
                                <?php endif; ?>

                                <h3><?= htmlspecialchars($course['Title']) ?></h3>
                                <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>
                                <p><?= htmlspecialchars($course['LevelName']) ?></p>
                            </article>
                        <?php endforeach; ?>

                    </div>
                </section>

               
                <section class="courses">
                    <h2>Course at a Glance</h2>
                    <ul>
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>

             
                <section class="courses">
                    <h2>Total Study Time</h2>
                    <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
                </section>

              
                <section class="resources" id="resources">
                    <h2>Study Resources</h2>
                    <ul>
                        <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
                        <li><a href="https://www.freecodecamp.org" target="_blank">FreeCodeCamp</a></li>
                        <li><a href="https://web.dev/learn" target="_blank">Web Development Learning</a></li>
                    </ul>
                </section>

              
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
        <p>&copy; 2026 Hamro Online School Nepal. All rights reserved.</p>
    </footer>

</body>
</html>