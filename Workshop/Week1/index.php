<?php
require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body id="home">

    <header class="site-header">
        <nav class="nav">

            <div class="logo">
                <a href="#home">STUDY KTM</a>
            </div>

            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#about_us">About Us</a></li>
            </ul>

        </nav>
    </header>

    <article class="hero">

        <div class="hero_img">
            <img src="images/online_courses.jpeg" alt="Online Courses">
        </div>

        <div class="hero_text">
            <h1>Open Source Courses</h1>
            <p>
                Access complete, freely available training course materials and adapt them to fit your learning environment, training curriculum, or developer community needs.
            </p>

            <a href="#courses">
                <button>Explore Open Source Courses</button>
            </a>
        </div>

    </article>

    <main>

        <?php

            $courses = [
                    [
                        "title" => "Data Science",
                        "description" => "Use for solving complex problems, automate tasks, and guide strategic decisions.",
                        "image" => "images/Data_Science.jpg",
                        "alt" => "data science",
                        "level" => "Beginner",
                        "length" => 6
                    ],
                      [
                        "title" => "Machine Learning",
                        "description" => "Uses algorithms to find patterns in data and make predictions.",
                        "image" => "images/Machine_Learning.jpg",
                        "alt" => "machine learning",
                        "level" => "Intermediate",
                        "length" => 5
                    ],
                      [
                        "title" => "Bio Technology",
                        "description" => "Use of living organisms, cells and biological processes.",
                        "image" => "images/Bio_Technology.jpg",
                        "alt" => "bio technology",
                        "level" => "Advance",
                        "length" => 8
                    ],
                      [
                        "title" => "Finance & Accounting",
                        "description" => "Managing financial transactions and planning growth.",
                        "image" => "images/Finance&Accounting.jpg",
                        "alt" => "finance and accounting",
                        "level" => "Beginner",
                        "length" => 4
                    ]
                   ];

                    $beginnerCourses = array_filter(
                        $courses,
                        fn($course) => $course["level"] === "Beginner"
                    );

                    $courseSummaries = array_map(
                        fn($course) =>
                            $course["title"] . " (" . $course["length"] . " weeks)",
                        $courses
                    );

                    $totalWeeks = array_reduce(
                        $courses,
                        fn($total, $course) =>
                            $total + $course["length"],
                        0
                    );
        ?>

        <h1>Courses</h1>
        <section id="courses" class="courses">
            <div class="course-grid">
                <?php foreach ($courses as $course): ?>
                    <article class="course-card">

                        <h2><?= $course["title"] ?></h2>
                        <p><?= $course["description"] ?></p>
                        <img src="<?= $course["image"] ?>"alt="<?= $course["alt"] ?>">

                    </article>
                <?php endforeach; ?>
            </div>

            <aside>
                <h2>Beginner Courses</h2>

                <?php foreach($beginnerCourses as $course): ?>
                <p><?= $course["title"] ?></p>
                <?php endforeach; ?>
                <h2>Course At A Glance</h2>
                <ul>
                    <?php foreach($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                    <p>Total study time: <?= $totalWeeks ?> weeks</p>
                </aside>

        </section>

            <section class="free_courses">
                
                <h1>Free Courses</h1>
                <h2>Computer Science</h2>

                <video controls>
                    <source src="videos/VideoProject_1.mp4">
                    <source src="videos/VideoProject_1.ogg">
                </video>

                <h2>Science In Marketing</h2>

                <figure>
                    <img src="images/science_marketing.webp"alt="Science In Marketing">
                </figure>

                <figcaption>
                    Science In Marketing
                </figcaption>

                <audio controls>
                    <source src="audio/The_Science_of_Marketing.mp3">
                    <source src="audio/The_Science_of_Marketing.ogg">
                </audio>

            </section>


    </main>

    <footer class="fotter">

        <div id="contact">
            <h3>Study KTM, Kathmandu</h3>
            <p class="footer-mail">
                <a href="mailto:studyKTM@gmail.com">studyKTM@gmail.com</a>
            </p>
        </div>

        <div id="about_us">
            <h3>About Us</h3>
            <p>
                Study KTM is an online learning platform from Kathmandu, Nepal.
                We offer both free and paid courses.
            </p>
        </div>

    </footer>

</body>

</html>