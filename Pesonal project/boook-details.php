
<?php if (!empty($book['image'])): ?>
    <img
        class="details-image"
        src="uploads/<?= rawurlencode(basename($book['image'])) ?>"
        alt="<?= htmlspecialchars($book['title']) ?>"
    >
<?php endif; ?>

<?php
require_once "config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(404);
    exit("Libri nuk u gjet.");
}

$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    http_response_code(404);
    exit("Libri nuk u gjet.");
}

$pageTitle = $book['title'];
include "includes/header.php";
?>

<section class="page">
    <div class="form-box">
        <p class="eyebrow">PAGES & PUREE</p>

        <h1><?= htmlspecialchars($book['title']) ?></h1>

        <p>Autori: <?= htmlspecialchars($book['author']) ?></p>
        <p>Kategoria: <?= htmlspecialchars($book['category']) ?></p>

        <h2 class="price">
            €<?= number_format((float)$book['price'], 2) ?>
        </h2>

        <p>
            <?= (int)$book['quantity'] > 0
                ? 'Në stok'
                : 'Jashtë stokut' ?>
        </p>

        <a href="books.php" class="btn">← Kthehu te librat</a>
    </div>
</section>

<?php include "includes/footer.php"; ?>
