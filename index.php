<?php
require_once 'function.php';

$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Learn HTML, CSS and JavaScript to create websites.",
        "image" => "images/web.jpg",
        "alt" => "Web Development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Database Management",
        "description" => "Learn SQL and understand how databases work.",
        "image" => "images/data.jpg",
        "alt" => "Database Management",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Machine Learning",
        "description" => "Learn how computers learn from data.",
        "image" => "images/machine.jpg",
        "alt" => "Machine Learning",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Python Programming",
        "description" => "Learn Python programming from the basics.",
        "image" => "images/pythonn.jpg",
        "alt" => "Python Programming",
        "category" => [
            "Level" => "Advanced",
            "Length" => "4 weeks"
        ]
    ]

];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn with Fun</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Learn with Fun</h1>
        <p>Your platform for learning new skills</p>
    </header>

    <section id="featured">

        <h2>Featured Courses</h2>

        <div class="cards">

            <?php foreach ($featuredCourses as $course): ?>

                <article>
                    <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
                    <h3><?= $course['title'] ?></h3>
                    <p><?= $course['description'] ?></p>
                    <p>Level: <?= $course['category']['Level'] ?></p>
                    <p>Length: <?= $course['category']['Length'] ?></p>
                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <section id="beginner">

        <h2>Beginner Courses</h2>

        <div class="cards">

            <?php foreach ($beginnerCourses as $course): ?>

                <article>
                    <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
                    <h3><?= $course['title'] ?></h3>
                    <p><?= $course['description'] ?></p>
                    <p>Level: <?= $course['category']['Level'] ?></p>
                    <p>Length: <?= $course['category']['Length'] ?></p>
                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <section id="course-glance">

        <h2>Course at a Glance</h2>

        <ul>

            <?php foreach ($courseSummaries as $summary): ?>

                <li><?= $summary ?></li>

            <?php endforeach; ?>

        </ul>

    </section>

    <section id="total-time">

        <h2>Total Study Time</h2>

        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>

    </section>

    <footer>
        <p>&copy; 2026 Learn with Fun. All rights reserved.</p>
    </footer>

</body>

</html>
