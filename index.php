<?php
// week 4 workshop
require_once 'connect.php';
require_once 'functions.php';

// my website details
$siteName = "NeXora";
$tagline = "Learn Beyond Limits";
$studentName = "Alence Neupane";
$studentId = "np03cs4s260092";

// getting the courses from database
$sql = "SELECT CourseID, Title, Description, Level, Length
        FROM Course ORDER BY CourseID";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$featuredCourses = $stmt->fetchAll();

// getting beginner courses
$sql = "SELECT CourseID, Title, Description, Level, Length
        FROM Course WHERE Level = :level";

$stmt = $pdo->prepare($sql);
$stmt->execute(['level' => 'Beginner']);
$beginnerCourses = $stmt->fetchAll();

// values from the search form and the page links
$search = trim($_GET['search'] ?? '');
$courseFilter = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page = (int) ($_GET['page'] ?? 1);

if ($page < 1) {
    $page = 1;
}

$perPage = 6;

// building the WHERE part step by step
$conditions = [];
$values = [];

if ($search != '') {
    $conditions[] = "(r.Title LIKE :search OR c.Title LIKE :course_search)";
    $values['search'] = '%' . $search . '%';
    $values['course_search'] = '%' . $search . '%';
}

if ($courseFilter !== false && $courseFilter > 0) {
    $conditions[] = "r.CourseID = :course";
    $values['course'] = $courseFilter;
}

$where = '';

if ($conditions) {
    $where = " WHERE " . implode(" AND ", $conditions);
}

$from = " FROM Resource r
          INNER JOIN Course c ON r.CourseID = c.CourseID";

// counting how many resources match (same FROM and WHERE as below)
$sql = "SELECT COUNT(*)" . $from . $where;
$stmt = $pdo->prepare($sql);
$stmt->execute($values);
$totalRecords = (int) $stmt->fetchColumn();

// working out the pages
$totalPages = (int) ceil($totalRecords / $perPage);

if ($totalPages < 1) {
    $totalPages = 1;
}

// if the page number is too big, go to the last page
if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

// getting only the resources for this page
$sql = "SELECT r.ResourceID, r.Title, r.ResourceType, r.ThumbnailFile,
        c.Title AS CourseName"
        . $from . $where .
        " ORDER BY r.ResourceID DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($values as $name => $value) {
    $stmt->bindValue(':' . $name, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$resources = $stmt->fetchAll();

// calculating total study time
$totalWeeks = 0;

foreach ($featuredCourses as $course) {
    $totalWeeks += (int) ($course['Length'] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($siteName) ?></title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1><?= htmlspecialchars($siteName) ?></h1>
    <p><?= htmlspecialchars($tagline) ?></p>
</header>

<nav>
    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#plan">Study Plan</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="add.php">Add Resource</a></li>
    </ul>
</nav>

<div class="wrapper">

<main>

    <section id="home">
        <h2>About Us</h2>

        <p>
            <?= htmlspecialchars($siteName) ?> provides simple
            tutorials and resources to make learning easier.
        </p>
    </section>

    <section id="courses">
        <h2>Courses</h2>

        <div class="course-area">

            <?php if (!$featuredCourses): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($featuredCourses as $course): ?>

                <article class="course-box">

                    <h3>
                        <?= htmlspecialchars($course['Title'] ?? '') ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course['Description'] ?? '') ?>
                    </p>

                    <p class="info">
                        <span class="level">
                            <?= htmlspecialchars($course['Level'] ?? '') ?>
                        </span>

                        |
                        <?= formatDuration((int) ($course['Length'] ?? 0)) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>
    </section>

    <section id="beginner">
        <h2>Beginner Courses</h2>

        <div class="course-area">

            <?php if (!$beginnerCourses): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="course-box">

                    <h3>
                        <?= htmlspecialchars($course['Title'] ?? '') ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course['Description'] ?? '') ?>
                    </p>

                    <p class="info">
                        <span class="level">
                            <?= htmlspecialchars($course['Level'] ?? '') ?>
                        </span>

                        |
                        <?= formatDuration((int) ($course['Length'] ?? 0)) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>
    </section>

    <section id="resources">
        <h2>Learning Resources</h2>

        <form method="get" action="index.php#resources">

            <label for="search">Search Resources</label>

            <input
                type="text"
                id="search"
                name="search"
                value="<?= htmlspecialchars($search) ?>"
                placeholder="Search resources"
            >

            <select name="course">

                <option value="">All courses</option>

                <?php foreach ($featuredCourses as $c): ?>

                    <option
                        value="<?= (int) $c['CourseID'] ?>"
                        <?= (int) $c['CourseID'] === $courseFilter ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($c['Title']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Search</button>

            <a href="index.php#resources">Clear</a>

        </form>

        <p>
            <a href="add.php">Add New Resource</a>
        </p>

        <div class="course-area">

            <?php if (!$resources): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($resources as $resource): ?>

                <article class="course-box">

                    <?php if (!empty($resource['ThumbnailFile'])): ?>
                        <img
                            src="uploads/<?= rawurlencode($resource['ThumbnailFile']) ?>"
                            alt="<?= htmlspecialchars($resource['Title'] ?? '') ?>"
                        >
                    <?php endif; ?>

                    <h3>
                        <?= htmlspecialchars($resource['Title'] ?? '') ?>
                    </h3>

                    <p>
                        Course:
                        <?= htmlspecialchars($resource['CourseName'] ?? '') ?>
                    </p>

                    <p>
                        Type:
                        <?= htmlspecialchars($resource['ResourceType'] ?? '') ?>
                    </p>

                    <p>
                        <a href="edit.php?id=<?= (int) $resource['ResourceID'] ?>">
                            Edit
                        </a>

                        |

                        <a href="delete.php?id=<?= (int) $resource['ResourceID'] ?>">
                            Delete
                        </a>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

        <?php if ($totalPages > 1): ?>

            <p class="pages">

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php
                    // keeping the search and course in every page link
                    $linkData = ['page' => $i];

                    if ($search != '') {
                        $linkData['search'] = $search;
                    }

                    if ($courseFilter !== false && $courseFilter > 0) {
                        $linkData['course'] = $courseFilter;
                    }
                    ?>

                    <?php if ($i == $page): ?>
                        <strong>[<?= $i ?>]</strong>
                    <?php else: ?>
                        <a href="index.php?<?= htmlspecialchars(http_build_query($linkData)) ?>#resources">
                            <?= $i ?>
                        </a>
                    <?php endif; ?>

                <?php endfor; ?>

            </p>

        <?php endif; ?>

    </section>

    <section id="glance">
        <h2>Course at a glance</h2>

        <ul>

            <?php foreach ($featuredCourses as $course): ?>

                <li>
                    <?= htmlspecialchars($course['Title'] ?? '') ?>
                    -
                    <?= htmlspecialchars($course['Level'] ?? '') ?>
                </li>

            <?php endforeach; ?>

        </ul>

        <p class="total">
            Total study time:
            <?= formatDuration($totalWeeks) ?>
        </p>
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
        <li>This is my Week 4 Workshop.</li>

        <li>
            Created By
            <?= htmlspecialchars($studentName) ?>
            (<?= htmlspecialchars($studentId) ?>).
        </li>
    </ul>
</aside>

</div>

<footer id="contact">

    <div class="foot-col">
        <h3><?= htmlspecialchars($siteName) ?></h3>
        <p><?= htmlspecialchars($tagline) ?></p>
    </div>

    <div class="foot-col">
        <h3>Contact</h3>
        <p>AlenceNeupane@NeXora.com</p>
    </div>

    <div class="foot-col">
        <h3>Links</h3>
        <p><a href="#home">Home</a></p>
    </div>

    <p class="foot-copy">
        @2026 --
        <?= htmlspecialchars($studentName) ?> --
        <?= htmlspecialchars($studentId) ?> --
    </p>

</footer>

</body>
</html>
