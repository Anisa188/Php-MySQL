
<?php
require_once "config.php";

$pageTitle = "Librat";

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM books WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (title LIKE ? OR author LIKE ?)";
    $term = "%$search%";
    $params[] = $term;
    $params[] = $term;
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

<style>

/* BOOKS PAGE */

.books-banner {
    min-height: 360px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 60px 20px;
    color: white;

    background:
        linear-gradient(
            rgba(40, 29, 22, .78),
            rgba(40, 29, 22, .78)
        ),
        url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1600')
        center/cover;
}

.books-banner span {
    color: #dfbd98;
    letter-spacing: 5px;
    font-size: 11px;
}

.books-banner h1 {
    font: 50px 'Playfair Display', serif;
    margin: 18px 0;
}

.books-banner p {
    color: #eee4da;
    font-size: 14px;
    line-height: 1.8;
}

/* BOOKS CONTAINER */

.books-container {
    padding: 80px 8%;
    background: #f8f5ef;
}

.books-heading {
    text-align: center;
    margin-bottom: 40px;
}

.books-heading span {
    color: #b58b5d;
    font-size: 11px;
    letter-spacing: 4px;
}

.books-heading h2 {
    font: 40px 'Playfair Display', serif;
    color: #493326;
    margin: 13px 0;
}

.books-heading p {
    color: #93877c;
    font-size: 14px;
}

/* SEARCH */

.books-search {
    max-width: 650px;
    margin: 0 auto 30px;
    display: flex;
    background: white;
    padding: 8px;
    border: 1px solid #eae2d8;
    border-radius: 5px;
}

.books-search input {
    flex: 1;
    min-width: 0;
    padding: 13px;
    border: none;
    outline: none;
    font-family: inherit;
    font-size: 13px;
}

.books-search button {
    background: #493326;
    color: white;
    padding: 13px 22px;
    border: none;
    cursor: pointer;
    border-radius: 4px;
    transition: .3s;
}

.books-search button:hover {
    background: #b58b5d;
}

/* CATEGORY FILTER */

.books-categories {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 35px;
}

.books-categories a {
    background: white;
    color: #493326;
    padding: 11px 18px;
    border: 1px solid #eee5dc;
    border-radius: 4px;
    font-size: 12px;
    transition: .3s;
}

.books-categories a:hover,
.books-categories a.active {
    background: #493326;
    color: white;
}

/* COUNT */

.books-result {
    color: #93877c;
    font-size: 13px;
    margin-bottom: 22px;
}

/* BOOK CARDS */

.books-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
}

.books-card {
    background: white;
    padding: 13px;
    border-radius: 7px;
    border: 1px solid #eee5dc;
    transition: .3s;
}

.books-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 15px 35px #00000012;
}

.books-cover {
    height: 270px;
    width: 100%;
    background: #e8ded1;
    border-radius: 4px;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
}

.books-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .4s;
}

.books-card:hover .books-cover img {
    transform: scale(1.05);
}

.books-cover h3 {
    padding: 15px;
    text-align: center;
    color: #493326;
    font: 20px 'Playfair Display', serif;
}

.books-info {
    padding: 16px 5px;
}

.books-info h3 {
    color: #493326;
    font: 19px 'Playfair Display', serif;
    margin-bottom: 10px;
}

.books-info p {
    color: #93877c;
    font-size: 12px;
    margin-bottom: 8px;
}

.books-price {
    display: block;
    color: #b58b5d;
    font-size: 19px;
    margin: 14px 0;
}

.books-stock {
    color: #63815b !important;
    font-weight: bold;
}

.books-out {
    color: #bd5146 !important;
    font-weight: bold;
}

.books-link {
    display: inline-block;
    color: #493326;
    font-size: 12px;
    font-weight: bold;
    margin-top: 8px;
}

.books-link:hover {
    color: #b58b5d;
}

/* EMPTY RESULT */

.books-empty {
    text-align: center;
    background: white;
    padding: 60px 20px;
    border-radius: 7px;
}

.books-empty span {
    font-size: 45px;
}

.books-empty h2 {
    color: #493326;
    font: 28px 'Playfair Display', serif;
    margin: 15px 0;
}

.books-empty p {
    color: #93877c;
    font-size: 13px;
    margin-bottom: 22px;
}

.books-empty a {
    display: inline-block;
    background: #493326;
    color: white;
    padding: 13px 22px;
    border-radius: 4px;
}

/* RESPONSIVE */

@media(max-width: 1000px) {
    .books-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media(max-width: 750px) {
    .books-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 13px;
    }

    .books-container {
        padding: 55px 5%;
    }

    .books-banner h1 {
        font-size: 37px;
    }

    .books-cover {
        height: 210px;
    }

    .books-heading h2 {
        font-size: 32px;
    }
}

@media(max-width: 400px) {
    .books-grid {
        grid-template-columns: 1fr;
    }

    .books-cover {
        height: 280px;
    }
}

</style>

<!-- BANNER -->

<section class="books-banner">

    <div>
        <span>PAGES & PUREE</span>

        <h1>Bota e librave</h1>

        <p>
            Çdo faqe fsheh një histori.
            Gjej librin që do të të frymëzojë.
        </p>
    </div>

</section>

<!-- BOOKS -->

<section class="books-container">

    <div class="books-heading">

        <span>KOLEKSIONI YNË</span>

        <h2>Zbulo librin tënd</h2>

        <p>
            Eksploro koleksionin tonë dhe gjej historinë tënde të preferuar.
        </p>

    </div>

    <!-- SEARCH -->

    <form method="GET" class="books-search">

        <input
            type="search"
            name="search"
            placeholder="Kërko sipas titullit ose autorit..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <?php if ($category !== ''): ?>
            <input
                type="hidden"
                name="category"
                value="<?= htmlspecialchars($category) ?>"
            >
        <?php endif; ?>

        <button type="submit">Kërko</button>

    </form>

    <!-- CATEGORIES -->

    <div class="books-categories">

        <a
            href="books.php"
            class="<?= $category === '' ? 'active' : '' ?>"
        >
            Të gjithë librat
        </a>

        <?php foreach ($categories as $cat): ?>

            <a
                href="books.php?category=<?= urlencode($cat) ?>"
                class="<?= $category === $cat ? 'active' : '' ?>"
            >
                <?= htmlspecialchars($cat) ?>
            </a>

        <?php endforeach; ?>

    </div>

    <p class="books-result">
        U gjetën <?= count($books) ?> libra
    </p>

    <!-- BOOK GRID -->

    <?php if ($books): ?>

        <div class="books-grid">

            <?php foreach ($books as $book): ?>

                <article class="books-card">

                    <div class="books-cover">

                        <?php if (!empty($book['image'])): ?>

                            <img
                                src="uploads/<?= rawurlencode(basename($book['image'])) ?>"
                                alt="<?= htmlspecialchars($book['title']) ?>"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <h3>
                                <?= htmlspecialchars($book['title']) ?>
                            </h3>

                        <?php endif; ?>

                    </div>

                    <div class="books-info">

                        <h3>
                            <?= htmlspecialchars($book['title']) ?>
                        </h3>

                        <p>
                            Autori:
                            <?= htmlspecialchars($book['author']) ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($book['category']) ?>
                        </p>

                        <strong class="books-price">
                            €<?= number_format((float)$book['price'], 2) ?>
                        </strong>

                        <?php if ((int)$book['quantity'] > 0): ?>

                            <p class="books-stock">
                                ✓ Në stok
                            </p>

                        <?php else: ?>

                            <p class="books-out">
                                Jashtë stokut
                            </p>

                        <?php endif; ?>

                        <a
                            href="book-details.php?id=<?= (int)$book['id'] ?>"
                            class="books-link"
                        >
                            Shiko detajet →
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="books-empty">

            <span>📚</span>

            <h2>Nuk u gjet asnjë libër</h2>

            <p>Provo të kërkosh me një emër ose kategori tjetër.</p>

            <a href="books.php">
                Shiko të gjithë librat
            </a>

        </div>

    <?php endif; ?>

</section>

<?php include "includes/footer.php"; ?>

<div class="books-cover">

    <?php
    $image = $book['image'] ?? '';

    if (
        $image !== '' &&
        file_exists(__DIR__ . '/uploads/' . basename($image))
    ):
    ?>

        <img
            src="uploads/<?= htmlspecialchars(basename($image)) ?>"
            alt="<?= htmlspecialchars($book['title']) ?>"
        >

    <?php else: ?>

        <div class="no-cover">
            📚
            <p><?= htmlspecialchars($book['title']) ?></p>
        </div>

    <?php endif; ?>

</div>
