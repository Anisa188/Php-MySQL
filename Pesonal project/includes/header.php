
<?php
$pageTitle = $pageTitle ?? "Pages & Puree";
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | Pages & Puree</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">
        Pages <span>&</span> Puree
        <small>LIBRARIA JUAJ</small>
    </a>

    <button class="menu-toggle" id="menuToggle">☰</button>

    <nav id="navigation">
        <a href="index.php">Kryefaqja</a>
        <a href="books.php">Librat</a>
        <a href="about.php">Rreth nesh</a>
        <a href="contact.php">Kontakti</a>
    </nav>

    <a href="books.php" class="header-btn">Eksploro librat ↗</a>
</header>

<main>
