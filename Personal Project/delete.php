
<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["id"])
    && ctype_digit($_POST["id"])) {

    $id = (int) $_POST["id"];

    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: books.php");
exit;
?>
