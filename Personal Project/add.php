
<?php

include "config.php";

if(isset($_POST['submit'])) {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO bookstore_db
    (title, author, category, price, quantity)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $title,
        $author,
        $category,
        $price,
        $quantity
    ]);

    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Book</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Pages & Puree</div>
</header>

<section class="page">

    <form class="form-box" method="POST">

        <h1>Add New Book</h1>

        <input type="text" name="title"
        placeholder="Book Title" required>

        <input type="text" name="author"
        placeholder="Author" required>

        <input type="text" name="category"
        placeholder="Category" required>

        <input type="number" step="0.01" name="price"
        placeholder="Price" min="0" required>

        <input type="number" name="quantity"
        placeholder="Quantity" min="0" required>

        <button type="submit" name="submit">
            Add Book
        </button>

    </form>

</section>

</body>
</html>
