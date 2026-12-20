<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, CourseCode, CourseName, CourseImage FROM Course WHERE CourseID = :id');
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

        if (!empty($record['CourseImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['CourseImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted (it may be linked to existing resources).';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | Padhh!!!!</title>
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
                <li><a href="add.php" class="nav-link">+ Add Course</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="form-wrapper">
        <div class="form-card delete-card">
            <h2 class="section-title">Confirm Deletion</h2>

            <?php if ($error): ?>
                <p class="errors"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <p class="delete-prompt">
                Are you sure you want to delete <strong><?= htmlspecialchars($record['CourseCode'] . ' - ' . $record['CourseName']) ?></strong>? This action cannot be undone.
            </p>

            <form method="post" class="form-actions">
                <button type="submit" class="btn-danger">Yes, delete</button>
                <a href="index.php" class="btn-secondary">Cancel</a>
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
