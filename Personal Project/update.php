<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare(
        "UPDATE books SET title=?, author=?, category=?, price=?, quantity=?
         WHERE id=?"
    );

    $stmt->execute([$title, $author, $category, $price, $quantity, $id]);

    header("Location: dashboard.php");
    exit;
}
?>