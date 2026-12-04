<?php
  // week 2 workshop
  require_once 'functions.php';

  // my details, I use them in the page below
  $siteName = "NeXora";
  $tagline = "Learn Beyond Limits";
  $studentName = "Alence Neupane";
  $studentId = "np03cs4s260092";

  // all my courses are in this one array
  $featuredCourses = [
    [
      "title" => "HTML Basics",
      "description" => "Learn the basics of HTML and how to create your first web page.",
      "image" => "images/html.png",
      "alt" => "HTML course",
      "category" => ["Level" => "Beginner", "Length" => 3],
      "link" => "https://www.w3schools.com/html/html_basic.asp"
    ],
    [
      "title" => "CSS Styling",
      "description" => "Learn how to style web pages using CSS, colors, fonts, and layouts.",
      "image" => "images/css.png",
      "alt" => "CSS course",
      "category" => ["Level" => "Beginner", "Length" => 4],
      "link" => "https://www.w3schools.com/html/html_css.asp"
    ],
    [
      "title" => "Study Tips",
      "description" => "Learn how to study in a better way.",
      "image" => "images/study.png",
      "alt" => "Study tips",
      "category" => ["Level" => "Beginner", "Length" => 1],
      "link" => "https://learningcenter.unc.edu/tips-and-tools/studying-101-study-smarter-not-harder/"
    ],
    [
      "title" => "Git and GitHub",
      "description" => "Save your code and push it to GitHub.",
      "image" => "images/git.png",
      "alt" => "Git and GitHub course",
      "category" => ["Level" => "Intermediate", "Length" => 2],
      "link" => "https://docs.github.com/en/get-started"
    ],
    [
      "title" => "PHP Arrays",
      "description" => "Store many items in an array and loop over them.",
      "image" => "images/php.png",
      "alt" => "PHP arrays course",
      "category" => ["Level" => "Intermediate", "Length" => 5],
      "link" => "https://www.w3schools.com/php/php_arrays.asp"
    ],
    [
      "title" => "Hosting with SCP",
      "description" => "Upload your website to a live server.",
      "image" => "images/hosting.png",
      "alt" => "Website hosting course",
      "category" => ["Level" => "Advanced", "Length" => 2],
      "link" => "https://fullstack.heraldcollege.edu.np/guide"
    ]
  ];

  // calling my functions
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $siteName ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1><?= $siteName ?></h1>
        <p><?= $tagline ?></p>
    </header>

    <nav>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#media">Media</a></li>
            <li><a href="#plan">Study Plan</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <div class="wrapper">

        <main>

            <section id="home">
                <h2>About Us</h2>
                <p><?= $siteName ?> provides simple tutorials and resources to make learning easier.</p>
            </section>

            <section id="courses">
                <h2>Courses</h2>
                <div class="course-area">
                    <?php foreach ($featuredCourses as $course): ?>
                    <article class="course-box">
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <p class="info">
                            <span class="level"><?= $course["category"]["Level"] ?></span>
                            | <?= formatDuration($course["category"]["Length"]) ?>
                        </p>
                        <a href="<?= $course["link"] ?>">Read more</a>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <div class="course-area">
                    <?php foreach ($beginnerCourses as $course): ?>
                    <article class="course-box">
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <p class="info">
                            <span class="level"><?= $course["category"]["Level"] ?></span>
                            | <?= formatDuration($course["category"]["Length"]) ?>
                        </p>
                        <a href="<?= $course["link"] ?>">Read more</a>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="glance">
                <h2>Course at a glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $line): ?>
                    <li><?= $line ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
            </section>

            <section id="media">
                <h2>Video and Audio</h2>

                <video controls>
                    <source src="video/intro.mp4" type="video/mp4">
                </video>

                <audio controls>
                    <source src="audio/lesson.mp3" type="audio/mpeg">
                </audio>
            </section>

            <section id="plan">
                <h2>Weekly Study Plan</h2>
                <p>Here is a simple plan that you can follow every week.</p>
                <table>
                    <tr>
                        <th>Day</th>
                        <th>What to study</th>
                        <th>Time</th>
                    </tr>
                    <tr>
                        <td>Monday</td>
                        <td>HTML tags</td>
                        <td>1 hour</td>
                    </tr>
                    <tr>
                        <td>Tuesday</td>
                        <td>CSS colors and spacing</td>
                        <td>1 hour</td>
                    </tr>
                    <tr>
                        <td>Wednesday</td>
                        <td>Flexbox Froggy</td>
                        <td>30 minutes</td>
                    </tr>
                    <tr>
                        <td>Thursday</td>
                        <td>Grid Garden</td>
                        <td>30 minutes</td>
                    </tr>
                    <tr>
                        <td>Friday</td>
                        <td>Revision</td>
                        <td>1 hour</td>
                    </tr>
                </table>
            </section>

        </main>

        <aside>
            <h2>Announcements</h2>
            <ul>
                <li>This is my Week 2 Workshop.</li>
                <li>Created By <?= $studentName ?> (<?= $studentId ?>).</li>
            </ul>
        </aside>

    </div>

    <footer id="contact">
        <div class="foot-col">
            <h3><?= $siteName ?></h3>
            <p><?= $tagline ?></p>
        </div>
        <div class="foot-col">
            <h3>Contact</h3>
            <p>AlenceNeupane@NeXora.com</p>
        </div>
        <div class="foot-col">
            <h3>Links</h3>
            <p><a href="#home">Home</a></p>
        </div>
        <p class="foot-copy">@2026 -- <?= $studentName ?> -- <?= $studentId ?> --</p>
    </footer>

</body>
</html>
