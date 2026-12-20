<?php
// week 4 workshop - delete resource
require_once 'connect.php';
require_once 'functions.php';

// my website details
$siteName = "NeXora";

// getting resource id
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

// checking id
if ($id === false || $id < 1) {
    header("Location: index.php");
    exit;
}

// getting resource details (now with the image name too)
$sql = "SELECT ResourceID, Title, ThumbnailFile FROM Resource
        WHERE ResourceID = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

// checking resource
if (!$resource) {
    exit("Resource not found.");
}

// error message
$error = '';

// deleting resource
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $sql = "DELETE FROM Resource WHERE ResourceID = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        // record is gone, so delete its image file too
        if (!empty($resource['ThumbnailFile'])) {
            $imagePath = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        header("Location: index.php#resources");
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = "This resource could not be deleted.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource - NeXora</title>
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
            <h2>Delete Resource</h2>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <p>
                Are you sure you want to delete
                <strong><?= htmlspecialchars($resource['Title']) ?></strong>?
            </p>

            <form method="post">
                <button type="submit">Yes, Delete</button>
                <a href="index.php#resources">Cancel</a>
            </form>

        </section>
    </main>
</div>

</body>
</html>
