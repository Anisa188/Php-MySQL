
<?php
require_once "config.php";

$pageTitle = "Librat";

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM books WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (title LIKE ? OR author LIKE ? OR category LIKE ?)";
    $term = "%$search%";
    $params = [$term, $term, $term];
}

if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$categories = $conn->query(
    "SELECT DISTINCT category FROM books ORDER BY category"
)->fetchAll(PDO::FETCH_COLUMN);

include "includes/header.php";
?>

<section class="page">
    <div class="section-heading">
        <span>PAGES & PUREE</span>
        <h2>Koleksioni i librave</h2>
        <p>Gjej librin tënd të preferuar.</p>
    </div>

    <form method="GET" class="search-box">
        <input type="search" name="search"
            placeholder="Kërko libër ose autor..."
            value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Kërko</button>
    </form>

    <div style="text-align:center;margin-bottom:30px;">
        <a href="books.php" class="book-link">Të gjithë librat</a>

        <?php foreach ($categories as $cat): ?>
            <a class="book-link"
               style="margin:12px;"
               href="books.php?category=<?= urlencode($cat) ?>">
                <?= htmlspecialchars($cat) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($books): ?>
    <div class="book-grid">
        <?php foreach ($books as $book): ?>
        <article class="book-card">
            <div class="book-cover"
                 style="display:flex;align-items:center;justify-content:center;">
                <h3 style="text-align:center;padding:15px;color:#493326;">
                    <?= htmlspecialchars($book['title']) ?>
                </h3>
            </div>

            <div class="book-info">
                <h3><?= htmlspecialchars($book['title']) ?></h3>
                <p>Autori: <?= htmlspecialchars($book['author']) ?></p>
                <p><?= htmlspecialchars($book['category']) ?></p>

                <strong class="price">
                    €<?= number_format((float)$book['price'], 2) ?>
                </strong>

                <a class="book-link"
                   href="book-details.php?id=<?= (int)$book['id'] ?>">
                    Shiko detajet →
                </a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <p style="text-align:center;">Nuk u gjet asnjë libër.</p>
    <?php endif; ?>
</section>

<?php include "includes/footer.php"; ?>
