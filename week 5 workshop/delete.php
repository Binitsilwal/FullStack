<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, ImagePath FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        // remove the uploaded image file too
        // (old sample rows such as image/course1.jpg.png contain a "/" and are never deleted)
        if (!empty($record['ImagePath']) && strpos($record['ImagePath'], '/') === false) {
            $path = __DIR__ . '/uploads/' . basename($record['ImagePath']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="logo">
            <img src="image/logo.png.png" alt="Hamro Online School logo">
            <span>Hamro Online School</span>
        </a>
        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#courses">Courses</a>
            <a href="add.php">Add Course</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="content" style="max-width:600px; margin:30px auto; padding:0 20px;">
        <h2>Delete Course</h2>

        <?php if ($error): ?>
            <p class="error" style="color:#c0392b;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
           <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

        <form method="post">
            <button type="submit" class="btn">Yes, delete</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>

</body>
</html>