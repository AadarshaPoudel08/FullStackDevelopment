<?php
    require_once 'functions.php';

    $featuredCourses = [
        [
            "title" => "Computer Science",
            "description" => "Check out basic notes on coding, data structures, and how servers talk to each other.",
            "image" => "cs.jpg",
            "alt" => "Lines of programming code on a monitor",
            "category" => ["Subject" => "CS", "Level" => "Beginner", "Length" => "8 weeks"]
        ],
        [
            "title" => "Artificial Intelligence",
            "description" => "An easy breakdown of machine learning algorithms, model training, and smart systems.",
            "image" => "ai.jpg",
            "alt" => "Microchip processor circuit board with AI lettering",
            "category" => ["Subject" => "AI", "Level" => "Intermediate", "Length" => "6 weeks"]
        ],
        [
            "title" => "Economics",
            "description" => "Simple explanations about supply, demand, global money markets, and banking math.",
            "image" => "eco.jpg",
            "alt" => "Financial stock candlestick chart shown on a mobile screen",
            "category" => ["Subject" => "Eco", "Level" => "Beginner", "Length" => "5 weeks"]
        ],
        [
            "title" => "Biotechnology",
            "description" => "Learn about DNA sequencing, laboratory basics, and how biology mixes with technology.",
            "image" => "bio.jpg",
            "alt" => "Laboratory professional handling specimen fluid samples with gloves",
            "category" => ["Subject" => "Biotech", "Level" => "Advanced", "Length" => "7 weeks"]
        ]
    ];

    $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
    $courseSummaries = getCourseSummaries($featuredCourses);
    $totalWeeks      = getTotalWeeks($featuredCourses);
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
                <li><a href="#home" class="nav-link active">Home</a></li>
                <li><a href="#modules" class="nav-link">Our Subjects</a></li>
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
                <p class="section-desc">Here are the main subjects we are covering right now. Pick one and start reading.</p>

                <div class="resource-card-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="academic-card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" class="card-hero-img">
                            <div class="card-body">
                                <span class="card-meta"><?= $course["category"]["Subject"] ?></span>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <a href="#" class="action-link">Open Notes</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="beginner">
                <h2 class="section-title">Beginner Courses</h2>
                <p class="section-desc">New here? Start with these.</p>

                <div class="resource-card-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="academic-card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" class="card-hero-img">
                            <div class="card-body">
                                <span class="card-meta"><?= $course["category"]["Subject"] ?></span>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <a href="#" class="action-link">Open Notes</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="media-hub">
                <h2 class="section-title">Today's Spotlight Lecture</h2>
                <p class="section-desc">Review your multimedia seminar material and audio briefs below before your weekly evaluation session.</p>
                <div class="media-container">
                    <figure>
                        <img src="photos/lec.jpg" alt="Group of diverse college students reviewing material together over a laptop" class="workshop-img">
                        <figcaption>Figure 1: Digital resource mapping and student workshop workflows.</figcaption>
                    </figure>

                    <div class="players-box">
                        <h4>Video Overview:</h4>
                        <video controls class="media-element">
                            <source src="video.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>

                        <h4>Audio Guide:</h4>
                        <audio controls class="media-element">
                            <source src="audio.mp3" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    </div>
                </div>
            </section>
        </main>

        <aside>
            <div class="panel-widget">
                <h3>Course at a Glance</h3>
                <ul class="bulletin-board">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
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
                <p>&copy; 2026 Padhh!!!! Project. Built for the Herald College Week 2 Workshop assignment.</p>
                <p><strong>Created by:</strong> Aadarsha Poudel | <strong>Student ID:</strong> 2607264</p>
            </div>
        </div>
    </footer>

</body>
</html>