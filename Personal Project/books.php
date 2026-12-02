
<?php
include "config.php";

$stmt = $conn->query("SELECT * FROM bookstore_db ORDER BY id DESC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Our Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">📖 Pages & Puree<small>BOOKSTORE</small></div>

    <nav>
        <a href="index.php">Home</a>
        <a href="books.php">Books</a>
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="bestsellers">

    <div class="heading">
        <h2>Our Book Collection</h2>
        <p>Discover your next favorite book.</p>
    </div>

    <div class="book-container">

        <?php foreach($books as $book): ?>

        <div class="book">

            <div class="book-cover">
                <span>PAGES & PUREE</span>
                <h3><?= htmlspecialchars($book['title']) ?></h3>
            </div>

            <h4><?= htmlspecialchars($book['title']) ?></h4>

            <p>Author: <?= htmlspecialchars($book['author']) ?></p>

            <p>Category: <?= htmlspecialchars($book['category']) ?></p>

            <strong>$<?= number_format((float)$book['price'], 2) ?></strong>

            <small>Quantity: <?= (int)$book['quantity'] ?></small>

        </div>

        <?php endforeach; ?>

    </div>

</section>

<footer>
    <h3>Pages & Puree</h3>
</footer>

</body>
</html>
