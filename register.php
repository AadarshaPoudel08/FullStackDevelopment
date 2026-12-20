<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Padhh!!!!</title>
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
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php" class="nav-link">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="nav-link">Login</a></li>
                    <li><a href="register.php" class="nav-link active">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="form-wrapper">
        <div class="form-card">
            <h2 class="section-title">Register</h2>
            <p class="section-desc">Create an account to add, edit, or delete courses.</p>

            <?php if ($error): ?>
                <p class="errors"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post" class="luxury-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Username">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Password">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Register</button>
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
