
<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $conn->prepare("SELECT image FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if ($book) {

    $delete = $conn->prepare("DELETE FROM books WHERE id = ?");
    $delete->execute([$id]);

    if ($book['image']) {
        $path = __DIR__ . "/uploads/" . basename($book['image']);

        if (is_file($path)) {
            unlink($path);
        }
    }
}

header("Location: dashboard.php");
exit;
