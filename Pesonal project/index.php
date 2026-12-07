
<?php
require_once "config.php";

$pageTitle = "Kryefaqja";

$stmt = $conn->query("SELECT * FROM books ORDER BY id DESC LIMIT 8");
$books = $stmt->fetchAll();

include "includes/header.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
</body>
</html>
<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">MIRË SE VINI NË PAGES & PUREE</p>

        <h1>Çdo libër hap një botë të re.</h1>

        <p>
            Zbuloni histori të paharrueshme, autorë frymëzues
            dhe libra që do t'ju shoqërojnë në çdo udhëtim.
        </p>

        <a href="books.php" class="btn">Zbulo librat ↗</a>
    </div>
</section>

<section class="benefits">
    <div class="benefit">
        <span>📚</span>
        <h3>Koleksion i pasur</h3>
        <p>Libra për çdo shije.</p>
    </div>

    <div class="benefit">
        <span>✨</span>
        <h3>Histori të veçanta</h3>
        <p>Zbuloni botë të reja.</p>
    </div>

    <div class="benefit">
        <span>💎</span>
        <h3>Cilësi dhe kujdes</h3>
        <p>Përvojë e veçantë leximi.</p>
    </div>

    <div class="benefit">
        <span>❤️</span>
        <h3>Për çdo lexues</h3>
        <p>Një vend për dashamirësit e librave.</p>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <span>KATEGORITË</span>
        <h2>Zbulo botën tënde</h2>
        <p>Gjej kategorinë tënde të preferuar.</p>
    </div>

    <div class="category-grid">
        <a class="category-card" href="books.php?category=Romane">
            <div class="icon">📖</div>
            <h3>Romane</h3>
            <p>Histori të paharrueshme</p>
        </a>

        <a class="category-card" href="books.php?category=Psikologji">
            <div class="icon">🧠</div>
            <h3>Psikologji</h3>
            <p>Njih veten më mirë</p>
        </a>

        <a class="category-card" href="books.php?category=Thriller">
            <div class="icon">🕵️</div>
            <h3>Thriller</h3>
            <p>Emocion dhe mister</p>
        </a>

        <a class="category-card" href="books.php?category=Histori">
            <div class="icon">🌍</div>
            <h3>Histori</h3>
            <p>Udhëtime në kohë</p>
            <img src="https://www.google.com/imgres?q=udhetim%20ne%20kohe&imgurl=https%3A%2F%2Fcloudfront.bukinist.al%2F15519%2Fudhetim-ne-kohe-me-nje-hamster.jpg&imgrefurl=https%3A%2F%2Fbukinist.al%2Fen%2F7208-udhetim-ne-kohe-me-nje-hamster.html&docid=Ay58TEJxG88n3M&tbnid=geS7HapLejbrhM&vet=12ahUKEwirytzavcGYAxXZ_7sIHbfnIgEQnPAOegQIQBAA..i&w=759&h=1133&hcb=2&ved=2ahUKEwirytzavcGYAxXZ_7sIHbfnIgEQnPAOegQIQBAA" alt="">
        </a>
    </div>
</section>

<section class="section books-section">
    <div class="section-heading">
        <span>KOLEKSIONI</span>
        <h2>Librat tanë</h2>
        <p>Zbulo librat më të fundit në librarinë tonë.</p>
    </div>

    <div class="book-grid">
        <?php foreach ($books as $book): ?>
        <article class="book-card">
            <div class="book-cover"
                 style="display:flex;align-items:center;justify-content:center;">
                <h3 style="text-align:center;padding:15px;font-family:Georgia;color:#493326;">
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
                    Shiko librin →
                </a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <div style="text-align:center;margin-top:35px;">
        <a href="books.php" class="btn">Shiko të gjithë librat</a>
    </div>
</section>

<?php include "includes/footer.php"; ?>
