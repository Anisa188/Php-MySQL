
<?php
require_once "config.php";

$totalBooks = $conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalQuantity = $conn->query("SELECT COALESCE(SUM(quantity),0) FROM books")->fetchColumn();
$totalCategories = $conn->query("SELECT COUNT(DISTINCT category) FROM books")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>Pages & Puree.</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="books.php">Books</a>
        <a href="about.php">About</a>
        <a href="dashboard.php">Dashboard</a>
    </div>
</nav>

<div class="container">
    <p class="small-title">ADMINISTRATION</p>
    <h1>Dashboard</h1>
    <p>Manage your bookstore collection.</p>

    <div class="dashboard-grid">
        <div class="stat-card">
            <p>Total Books</p>
            <h2><?= $totalBooks ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Quantity</p>
            <h2><?= $totalQuantity ?></h2>
        </div>

        <div class="stat-card">
            <p>Categories</p>
            <h2><?= $totalCategories ?></h2>
        </div>
    </div>

    <a href="add.php" class="btn">+ Add New Book</a>
    <a href="books.php" class="btn secondary">Manage Books</a>
</div>

<footer>© 2026 Pages & Puree.</footer>

</body>
</html>
