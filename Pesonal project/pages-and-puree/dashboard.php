
<?php
require_once "config.php";

$pageTitle = "Dashboard";

// Total books
$totalBooks = $conn->query(
    "SELECT COUNT(*) FROM books"
)->fetchColumn();

// Total categories
$totalCategories = $conn->query(
    "SELECT COUNT(DISTINCT category) FROM books"
)->fetchColumn();

// Latest books
$stmt = $conn->query(
    "SELECT * FROM books ORDER BY id DESC LIMIT 5"
);
$books = $stmt->fetchAll();

include "includes/header.php";
?>

<div class="dashboard">

    <div class="dashboard-header">
        <div>
            <p class="eyebrow">ADMIN PANEL</p>
            <h1>Dashboard</h1>
            <p>Welcome to Pages & Puree administration.</p>
        </div>

        <a href="index.php" class="btn">Back to Website ↗</a>
    </div>

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <span>📚</span>
            <h3>Total Books</h3>
            <h2><?= $totalBooks ?></h2>
        </div>

        <div class="dashboard-card">
            <span>📂</span>
            <h3>Total Categories</h3>
            <h2><?= $totalCategories ?></h2>
        </div>

        <div class="dashboard-card">
            <span>✨</span>
            <h3>Latest Books</h3>
            <h2><?= count($books) ?></h2>
        </div>

    </div>

    <div class="dashboard-actions">
        <h2>Library Management</h2>

        <div class="action-grid">

            <a href="admin/books.php" class="action-card">
                📚
                <h3>Manage Books</h3>
                <p>Add, edit or delete books.</p>
            </a>

            <a href="books.php" class="action-card">
                📖
                <h3>View Books</h3>
                <p>Explore the library collection.</p>
            </a>

            <a href="index.php" class="action-card">
                🏠
                <h3>Homepage</h3>
                <p>Return to the main website.</p>
            </a>

        </div>
    </div>

    <div class="dashboard-table">
        <h2>Latest Books</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Price</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= (int)$book['id'] ?></td>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= htmlspecialchars($book['category']) ?></td>
                    <td>€<?= number_format((float)$book['price'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "includes/footer.php"; ?>
