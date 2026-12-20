<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(c.CourseName LIKE :search OR c.CourseCode LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'c.CourseCode = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course c';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.CourseCode, c.CourseName, c.CourseImage'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Fetch distinct CourseCodes for the filter dropdown & sidebar
$codeStmt = $pdo->query('SELECT DISTINCT CourseCode FROM Course ORDER BY CourseCode ASC');
$courseCodes = $codeStmt->fetchAll(PDO::FETCH_COLUMN);

$allCoursesStmt = $pdo->query('SELECT CourseCode, CourseName FROM Course ORDER BY CourseID DESC');
$allCourses = $allCoursesStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padhh!!!! | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header-wrapper">
        <div class="brand-logo">
            Padhh<span>!!!!</span>
        </div>
        <nav class="nav-container">
            <ul>
                <li><a href="index.php" class="nav-link active">Home</a></li>
                <li><a href="#modules" class="nav-link">Our Subjects</a></li>
                <li><a href="add.php" class="nav-link">+ Add Course</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php" class="nav-link">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="nav-link">Login</a></li>
                    <li><a href="register.php" class="nav-link">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="workspace-grid">
        <main>
            <section id="home" class="hero-billboard">
                <h2>Don't Just Study. Padhh!!!!</h2>
                <p>Welcome! This is a simple place where you can find quick study notes, guides, and easy cheat sheets to help you clear your classes without stress.</p>
            </section>

            <section id="modules">
                <h2 class="section-title">Cool Resources &amp; Notes</h2>
                <p class="section-desc">Here are the main modules we are covering right now. Search, filter by module code, or add new courses.</p>

                <!-- Search and Filter Bar -->
                <form method="get" action="index.php" class="search-filter-bar">
                    <input type="search" name="q" placeholder="Search module name or code..." value="<?= htmlspecialchars($search) ?>">
                    <select name="filter">
                        <option value="">All Module Codes</option>
                        <?php foreach ($courseCodes as $code): ?>
                            <option value="<?= htmlspecialchars($code) ?>" <?= $filter === $code ? 'selected' : '' ?>>
                                <?= htmlspecialchars($code) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-primary">Search</button>
                    <a href="index.php" class="btn-secondary">Reset</a>
                </form>

                <!-- Resource Cards -->
                <div class="resource-card-grid">
                    <?php if (!$rows): ?>
                        <p class="empty-state">No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($rows as $row): ?>
                        <article class="academic-card">
                            <?php if (!empty($row['CourseImage'])): ?>
                                <img src="uploads/<?= rawurlencode($row['CourseImage']) ?>" alt="<?= htmlspecialchars($row['CourseName']) ?>" class="card-hero-img">
                            <?php endif; ?>
                            <div class="card-body">
                                <span class="card-meta">
                                    <?= htmlspecialchars($row['CourseCode']) ?>
                                </span>
                                <h3><?= htmlspecialchars($row['CourseName']) ?></h3>
                                <p>Module code: <?= htmlspecialchars($row['CourseCode']) ?></p>

                                <div class="card-actions">
                                    <a href="edit.php?id=<?= (int) $row['CourseID'] ?>" class="action-link">Edit</a>
                                    <a href="delete.php?id=<?= (int) $row['CourseID'] ?>" class="action-link action-delete">Delete</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination-bar">
                        <?php
                        for ($i = 1; $i <= $totalPages; $i++) {
                            $linkParams = ['page' => $i];
                            if ($search !== '') {
                                $linkParams['q'] = $search;
                            }
                            if ($filter !== '') {
                                $linkParams['filter'] = $filter;
                            }
                            $url = 'index.php?' . http_build_query($linkParams);
                            $activeClass = ($i === $page) ? 'active-page' : '';
                            echo '<a href="' . htmlspecialchars($url) . '" class="page-link ' . $activeClass . '">' . $i . '</a>';
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </section>
        </main>

        <aside>
            <div class="panel-widget">
                <h3>Course at a Glance</h3>
                <ul class="bulletin-board">
                    <?php if (!$allCourses): ?>
                        <li>No courses added yet.</li>
                    <?php endif; ?>
                    <?php foreach ($allCourses as $c): ?>
                        <li><strong><?= htmlspecialchars($c['CourseCode']) ?>:</strong> <?= htmlspecialchars($c['CourseName']) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-time">Total modules: <?= count($allCourses) ?></p>
            </div>

            <div class="panel-widget panel-spaced">
                <h3>Helpful Links</h3>
                <ul class="bulletin-board">
                    <li><a href="#">📂 Student Handbook (PDF)</a></li>
                    <li><a href="#">📋 Exam Regulations Guidelines</a></li>
                    <li><a href="#">🕒 Weekly Class Timetable</a></li>
                </ul>
            </div>
        </aside>
    </div>

    <footer class="premium-footer">
        <div class="footer-container">
            <div class="footer-links-row">
                <a href="mailto:aadarsha.poudel@gmail.com">📧 aadarsha.poudel@gmail.com</a>
                <a href="tel:+9779800000000">📞 +977 980-0000000</a>
                <a href="#">📍 Boudhha, Kathmandu, Nepal</a>
            </div>
            <div class="footer-signature-bar">
                <p>&copy; 2026 Padhh!!!! Project. Built for the Herald College Workshop assignment.</p>
                <p><strong>Created by:</strong> Aadarsha Poudel | <strong>Student ID:</strong> 2607264</p>
            </div>
        </div>
    </footer>

</body>
</html>
