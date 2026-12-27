<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, ImagePath, ImageAlt, LengthWeeks, PageLink, LevelID
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID')
              ->fetchAll();

$errors = [];
$title       = $record['Title'];
$description = $record['Description'] ?? '';
$imageAlt    = $record['ImageAlt'] ?? '';
$lengthWeeks = (string) $record['LengthWeeks'];
$pageLink    = $record['PageLink'] ?? '';
$levelId     = (string) $record['LevelID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageAlt    = trim($_POST['image_alt'] ?? '');
    $lengthWeeks = trim($_POST['length_weeks'] ?? '');
    $pageLink    = trim($_POST['page_link'] ?? '');
    $levelId     = trim($_POST['level_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if (mb_strlen($description) > 255) {
        $errors[] = 'Description must be 255 characters or fewer.';
    }
    if (mb_strlen($imageAlt) > 150) {
        $errors[] = 'Image description must be 150 characters or fewer.';
    }
    if (mb_strlen($pageLink) > 255) {
        $errors[] = 'Page link must be 255 characters or fewer.';
    }

    $weeks = filter_var($lengthWeeks, FILTER_VALIDATE_INT);
    if ($weeks === false || $weeks < 1) {
        $errors[] = 'Length must be a whole number of weeks (1 or more).';
    }

    $levelInt = filter_var($levelId, FILTER_VALIDATE_INT);
    $levelOk = false;
    if ($levelInt !== false) {
        foreach ($levels as $level) {
            if ((int) $level['LevelID'] === $levelInt) {
                $levelOk = true;
                break;
            }
        }
    }
    if (!$levelOk) {
        $errors[] = 'Please choose a valid level.';
    }

    // ---------- secure image upload ----------
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title,
                     Description = :description,
                     ImagePath = COALESCE(:image, ImagePath),
                     ImageAlt = :alt,
                     LengthWeeks = :weeks,
                     PageLink = :link,
                     LevelID = :level
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description !== '' ? $description : null,
                'image'       => $imageFile, // NULL keeps the current image
                'alt'         => $imageAlt !== '' ? $imageAlt : null,
                'weeks'       => $weeks,
                'link'        => $pageLink !== '' ? $pageLink : null,
                'level'       => $levelInt,
                'id'          => $id,
            ]);

            // remove the old uploaded file after the new one is saved
            // (old sample rows such as image/course1.jpg.png contain a "/" and are never deleted)
            if ($imageFile !== null && !empty($record['ImagePath'])
                && strpos($record['ImagePath'], '/') === false) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['ImagePath']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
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
        <h2>Edit Course</h2>

        <?php if ($errors): ?>
            <ul class="errors" style="color:#c0392b;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <p>
                <label for="title">Title</label><br>
                <input type="text" id="title" name="title" maxlength="150"
                       value="<?= htmlspecialchars($title) ?>">
            </p>
            <p>
                <label for="description">Description</label><br>
                <textarea id="description" name="description" maxlength="255"
                          rows="3"><?= htmlspecialchars($description) ?></textarea>
            </p>
            <?php if (!empty($record['ImagePath'])): ?>
                <p>
                    Current image:<br>
                    <img src="<?= htmlspecialchars(courseImageSrc($record['ImagePath'])) ?>"
                         alt="<?= htmlspecialchars($record['ImageAlt'] ?? '') ?>"
                         style="max-width:150px;">
                </p>
            <?php endif; ?>
            <p>
                <label for="file">New image (JPG, PNG or WEBP, maximum 2 MB). Leave empty to keep the current image.</label><br>
                <input type="file" id="file" name="file"
                       accept="image/jpeg,image/png,image/webp">
            </p>
            <p>
                <label for="image_alt">Image description (alt text)</label><br>
                <input type="text" id="image_alt" name="image_alt" maxlength="150"
                       value="<?= htmlspecialchars($imageAlt) ?>">
            </p>
            <p>
                <label for="length_weeks">Length (weeks)</label><br>
                <input type="number" id="length_weeks" name="length_weeks" min="1"
                       value="<?= htmlspecialchars($lengthWeeks) ?>">
            </p>
            <p>
                <label for="page_link">Page link</label><br>
                <input type="text" id="page_link" name="page_link" maxlength="255"
                       value="<?= htmlspecialchars($pageLink) ?>">
            </p>
            <p>
                <label for="level_id">Level</label><br>
                <select id="level_id" name="level_id">
                    <option value="">Choose a level</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= (int) $level['LevelID'] ?>"
                            <?= (string) $level['LevelID'] === (string) $levelId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($level['LevelName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>

            <button type="submit" class="btn">Save changes</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>

</body>
</html>