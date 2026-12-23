
<?php
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die('Invalid Resource ID');
}

// Find resource
$stmt = $pdo->prepare(
    'SELECT * FROM Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    die('Resource not found');
}

// Delete after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $delete = $pdo->prepare(
        'DELETE FROM Resource WHERE ResourceID = :id'
    );

    $delete->execute(['id' => $id]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Resource</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>Delete Resource</h2>
</header>

<main>
<section class="section">

    <h2>Confirm Deletion</h2>

    <p>
        Are you sure you want to delete:
        <strong>
            <?= htmlspecialchars($resource['Title']) ?>
        </strong>?
    </p>

    <form method="post">
        <button type="submit">Yes, Delete</button>
        <a href="index.php">Cancel</a>
    </form>

</section>
</main>

</body>
</html>
