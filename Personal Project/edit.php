
<?php

include "config.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM bookstore_db WHERE id = ?");
$stmt->execute([$id]);

$book = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$book) {
    die("Book not found!");
}

if(isset($_POST['update'])) {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $sql = "UPDATE bookstore_db SET
    title = ?,
    author = ?,
    category = ?,
    price = ?,
    quantity = ?
    WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $title,
        $author,
        $category,
        $price,
        $quantity,
        $id
    ]);

    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Pages & Puree</div>
</header>

<section class="page">

    <form class="form-box" method="POST">

        <h1>Edit Book</h1>

        <input type="text" name="title"
        value="<?= htmlspecialchars($book['title']) ?>" required>

        <input type="text" name="author"
        value="<?= htmlspecialchars($book['author']) ?>" required>

        <input type="text" name="category"
        value="<?= htmlspecialchars($book['category']) ?>" required>

        <input type="number" step="0.01" name="price"
        value="<?= htmlspecialchars($book['price']) ?>" min="0" required>

        <input type="number" name="quantity"
        value="<?= htmlspecialchars($book['quantity']) ?>" min="0" required>

        <button type="submit" name="update">
            Update Book
        </button>

    </form>

</section>

</body>
</html>
