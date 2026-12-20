<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$errors = [];
$courseCode = '';
$courseName = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseCode = trim($_POST['course_code'] ?? '');
    $courseName = trim($_POST['course_name'] ?? '');

    if ($courseCode === '' || mb_strlen($courseCode) > 20) {
        $errors[] = 'Course code is required (max 20 characters, e.g. 5CS045).';
    }
    if ($courseName === '' || mb_strlen($courseName) > 150) {
        $errors[] = 'Course name is required (max 150 characters).';
    }

    // Secure Image Upload Validation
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
                'INSERT INTO Course (CourseCode, CourseName, CourseImage) 
                 VALUES (:code, :name, :image)'
            );
            $stmt->execute([
                'code'  => $courseCode,
                'name'  => $courseName,
                'image' => $imageFile,
            ]);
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
    <title>Add Course | Padhh!!!!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header-wrapper">
        <div class="brand-logo">
            Padhh<span>!!!!</span>
        </div>
        <nav class="nav-container">
            <ul>
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="add.php" class="nav-link active">+ Add Course</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="form-wrapper">
        <div class="form-card">
            <h2 class="section-title">Add New Course</h2>
            <p class="section-desc">Fill in the module details below to publish a new course.</p>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="luxury-form">
                <div class="form-group">
                    <label for="course_code">Course Code</label>
                    <input type="text" id="course_code" name="course_code" value="<?= htmlspecialchars($courseCode) ?>" placeholder="e.g. 5CS045">
                </div>

                <div class="form-group">
                    <label for="course_name">Course Name</label>
                    <input type="text" id="course_name" name="course_name" value="<?= htmlspecialchars($courseName) ?>" placeholder="e.g. Full Stack Web Development">
                </div>

                <div class="form-group">
                    <label for="file">Cover Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Add Course</button>
                    <a href="index.php" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <footer class="premium-footer">
        <div class="footer-container">
            <div class="footer-signature-bar">
                <p>&copy; 2026 Padhh!!!! Project. Built by Aadarsha Poudel (ID: 2607264).</p>
            </div>
        </div>
    </footer>

</body>
</html>
