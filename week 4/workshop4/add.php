
<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = '';
$description = '';
$courseID = '';

$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Course ORDER BY CourseName'
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $courseID = $_POST['courseID'] ?? '';

    // Validate title
    if ($title === '' || mb_strlen($title) > 225) {
        $errors[] = 'Title is required (maximum 225 characters).';
    }

    // Validate description
    if (mb_strlen($description) > 500) {
        $errors[] = 'Description cannot exceed 500 characters.';
    }

    // Validate course
    if ($courseID !== '') {
        $courseID = filter_var($courseID, FILTER_VALIDATE_INT);

        if ($courseID === false || $courseID < 1) {
            $errors[] = 'Invalid course selected.';
        } else {
            $check = $pdo->prepare(
                'SELECT CourseID FROM Course WHERE CourseID = :id'
            );

            $check->execute(['id' => $courseID]);

            if (!$check->fetch()) {
                $errors[] = 'Selected course does not exist.';
            }
        }
    }

    // Secure image upload settings
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    // Check uploaded file
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Generate a safe filename and move image
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {

            $errors[] = 'The image could not be saved.';

            $imageFile = null;
            $imagePath = null;
        }
    }

    // Insert resource into database
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Resource
                (Title, Description, CourseID, Image)
                VALUES (:title, :description, :courseID, :image)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'courseID' => $courseID === '' ? null : $courseID,
                'image' => $imageFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove uploaded image if database insert fails
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Resource</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>Add New Resource</h2>
</header>

<main>

    <section class="section">

        <h2>Add Resource</h2>

        <?php if ($errors): ?>

            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>

        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <label for="title">Resource Title</label>

            <input
                type="text"
                id="title"
                name="title"
                maxlength="225"
                value="<?= htmlspecialchars($title) ?>"
                required
            >

            <br><br>

            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                maxlength="500"
            ><?= htmlspecialchars($description) ?></textarea>

            <br><br>

            <label for="courseID">Select Course</label>

            <select name="courseID" id="courseID">

                <option value="">No course selected</option>

                <?php foreach ($courses as $course): ?>

                    <option
                        value="<?= (int) $course['CourseID'] ?>"
                        <?= (string) $courseID ===
                            (string) $course['CourseID']
                            ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($course['CourseName']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <br><br>

            <label for="file">
                Upload Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <br><br>

            <button type="submit">Add Resource</button>

            <a href="index.php">Cancel</a>

        </form>

    </section>

</main>

</body>
</html>
