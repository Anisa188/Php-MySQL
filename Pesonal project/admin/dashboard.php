
<?php
require_once "config.php";

$pageTitle = "Dashboard";

$totalBooks = $conn->query(
    "SELECT COUNT(*) FROM books"
)->fetchColumn();

$totalCategories = $conn->query(
    "SELECT COUNT(DISTINCT category) FROM books"
)->fetchColumn();

$stmt = $conn->query(
    "SELECT * FROM books ORDER BY id DESC"
);

$books = $stmt->fetchAll();

include "includes/header.php";
?>

<section class="page">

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

    </div>

    <div class="dashboard-table">

        <div class="table-heading">
            <h2>Manage Books</h2>

            <a href="add.php" class="btn">
                + Add New Book
            </a>
        </div>

        <div class="table-responsive">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($books as $book): ?>

                    <tr>
                        <td><?= (int)$book['id'] ?></td>

                        <td>
                            <?php if ($book['image']): ?>
                                <img class="table-image"
                                     src="uploads/<?= rawurlencode(basename($book['image'])) ?>"
                                     alt="Book cover">
                            <?php else: ?>
                                <span>📚</span>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($book['title']) ?></td>

                        <td><?= htmlspecialchars($book['author']) ?></td>

                        <td><?= htmlspecialchars($book['category']) ?></td>

                        <td>€<?= number_format((float)$book['price'], 2) ?></td>

                        <td><?= (int)$book['quantity'] ?></td>

                        <td>
                            <div class="actions">

                                <a href="edit.php?id=<?= (int)$book['id'] ?>"
                                   class="edit-btn">
                                    Edit
                                </a>

                                <form action="delete.php"
                                      method="POST"
                                      onsubmit="return confirm('A dëshironi ta fshini këtë libër?')">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$book['id'] ?>">

                                    <button type="submit"
                                            class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (!$books): ?>
                    <tr>
                        <td colspan="8">Nuk ka libra në databazë.</td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

</section>

<?php include "includes/footer.php"; ?>
