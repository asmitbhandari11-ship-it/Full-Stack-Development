<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO MainTable (MainTitle) VALUES (:title)'
        );
        $stmt->execute(['title' => $title]);
        header('Location: index.php');
        exit;
    }
}
?>

