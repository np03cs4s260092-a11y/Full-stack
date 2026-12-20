<?php
// week 4 workshop - edit resource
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

// getting resource id
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

// checking id
if ($id === false || $id < 1) {
    header("Location: index.php");
    exit;
}

// getting existing resource
$sql = "SELECT * FROM Resource WHERE ResourceID = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

// checking resource
if (!$resource) {
    exit("Resource not found.");
}

// starting values
$title = $resource['Title'];
$resourceType = $resource['ResourceType'];
$courseId = (int) $resource['CourseID'];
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

    // checking the new image (only if the user chose one)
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

    // moving the new image, only if there are no errors
    $imageName = null;
    $imagePath = null;

    if (!$errors && $realType != null) {

        $imageName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$realType];
        $imagePath = __DIR__ . '/uploads/' . $imageName;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = "The image could not be saved.";
            $imageName = null;
            $imagePath = null;
        }
    }

    // updating resource
    if (!$errors) {

        try {
            // COALESCE keeps the old image when no new image was chosen
            $sql = "UPDATE Resource
                    SET CourseID = :course,
                        Title = :title,
                        ResourceType = :type,
                        ThumbnailFile = COALESCE(:image, ThumbnailFile)
                    WHERE ResourceID = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'course' => $courseId,
                'title' => $title,
                'type' => $resourceType,
                'image' => $imageName,
                'id' => $id
            ]);

            // update worked, so now we can remove the old image
            if ($imageName != null && !empty($resource['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header("Location: index.php#resources");
            exit;

        } catch (PDOException $e) {
            // database failed, so remove the new image we just saved
            if ($imagePath != null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = "The resource could not be saved. Please try again.";
        }
    }
}

// getting courses for dropdown
$sql = "SELECT CourseID, Title FROM Course ORDER BY Title";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Resource - NeXora</title>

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

        <h2>Edit Resource</h2>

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

            <?php if (!empty($resource['ThumbnailFile'])): ?>
                <p>
                    Current image:
                    <br>
                    <img
                        src="uploads/<?= rawurlencode($resource['ThumbnailFile']) ?>"
                        alt="<?= htmlspecialchars($resource['Title']) ?>"
                        width="150"
                    >
                </p>
            <?php endif; ?>

            <p>
                <label for="file">New image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <br>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept="image/jpeg,image/png,image/webp"
                >
            </p>

            <button type="submit">Save Changes</button>

        </form>

    </section>

</main>

</div>

</body>
</html>
