<?php
// week 4 workshop - add resource
require_once 'connect.php';
require_once 'functions.php';

// my website details
$siteName = "NeXora";

// image rules
$maxSize = 2 * 1024 * 1024; // 2 MB
$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];

// getting courses for the dropdown
$sql = "SELECT CourseID, Title FROM Course ORDER BY Title";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$courses = $stmt->fetchAll();

// starting values
$title = '';
$resourceType = '';
$courseId = false;
$errors = [];

// checking the form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title'] ?? '');
    $resourceType = trim($_POST['resource_type'] ?? '');

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    // checking title
    if ($title == '' || mb_strlen($title) > 100) {
        $errors[] = "Title is required and must be 100 characters or less.";
    }

    // checking resource type
    if ($resourceType == '' || mb_strlen($resourceType) > 50) {
        $errors[] = "Resource type is required and must be 50 characters or less.";
    }

    // checking course
    if ($courseId === false || $courseId < 1) {
        $errors[] = "Please select a valid course.";
    } else {

        $sql = "SELECT COUNT(*) FROM Course WHERE CourseID = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $courseId]);

        if (!$stmt->fetchColumn()) {
            $errors[] = "Please select an existing course.";
        }
    }

    // checking the image (only if the user chose one)
    $file = $_FILES['file'] ?? null;
    $realType = null;

    if ($file && $file['error'] != UPLOAD_ERR_NO_FILE) {

        if ($file['error'] == UPLOAD_ERR_INI_SIZE || $file['error'] == UPLOAD_ERR_FORM_SIZE) {
            $errors[] = "The image is too large. Maximum size is 2 MB.";
        } elseif ($file['error'] != UPLOAD_ERR_OK) {
            $errors[] = "The upload failed. Please try again.";
        } elseif ($file['size'] > $maxSize) {
            $errors[] = "The image is too large. Maximum size is 2 MB.";
        } else {
            // checking the real type of the file, not the name
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (isset($allowedTypes[$mime])) {
                $realType = $mime;
            } else {
                $errors[] = "Only JPG, PNG or WEBP images are allowed.";
            }
        }
    }

    // moving the image, only if there are no errors
    $imageName = null;
    $imagePath = null;

    if (!$errors && $realType != null) {

        // random name so nobody can guess it or overwrite another file
        $imageName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$realType];
        $imagePath = __DIR__ . '/uploads/' . $imageName;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = "The image could not be saved.";
            $imageName = null;
            $imagePath = null;
        }
    }

    // adding resource if everything is correct
    if (!$errors) {

        try {
            $sql = "INSERT INTO Resource (CourseID, Title, ResourceType, ThumbnailFile)
                    VALUES (:course, :title, :type, :image)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'course' => $courseId,
                'title' => $title,
                'type' => $resourceType,
                'image' => $imageName
            ]);

            header("Location: index.php#resources");
            exit;

        } catch (PDOException $e) {
            // database failed, so remove the image we just saved
            if ($imagePath != null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = "The resource could not be saved. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Resource - NeXora</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1><?= htmlspecialchars($siteName) ?></h1>
    <p>Learn Beyond Limits</p>
</header>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="index.php#resources">Resources</a></li>
    </ul>
</nav>

<div class="wrapper">

<main>

    <section>

        <h2>Add New Resource</h2>

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li><?= htmlspecialchars($error) ?></li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <p>
                <label for="title">Resource Title</label>
                <br>

                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="100"
                    value="<?= htmlspecialchars($title) ?>"
                >
            </p>

            <p>
                <label for="resource_type">Resource Type</label>
                <br>

                <input
                    type="text"
                    id="resource_type"
                    name="resource_type"
                    maxlength="50"
                    value="<?= htmlspecialchars($resourceType) ?>"
                >
            </p>

            <p>
                <label for="course_id">Course</label>
                <br>

                <select id="course_id" name="course_id">

                    <option value="">Choose a course</option>

                    <?php foreach ($courses as $c): ?>

                        <option
                            value="<?= (int) $c['CourseID'] ?>"
                            <?= (int) $c['CourseID'] === (int) $courseId ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($c['Title']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </p>

            <p>
                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <br>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept="image/jpeg,image/png,image/webp"
                >
            </p>

            <button type="submit">Add Resource</button>

        </form>

    </section>

</main>

</div>

</body>
</html>
