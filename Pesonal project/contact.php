
<?php
$pageTitle = "Kontakti";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (
        $name !== '' &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $message !== ''
    ) {
        $success = true;
    }
}

include "includes/header.php";
?>

<link rel="stylesheet" href="style.css">
<section class="page">
    <div class="section-heading">
        <span>NA KONTAKTONI</span>
        <h2>Do të donim t'ju dëgjonim</h2>
        <p>Na shkruani për çdo pyetje apo sugjerim.</p>
    </div>

    <?php if ($success): ?>
        <p style="text-align:center;color:green;">
            Të dhënat u pranuan. Formulari ende nuk është lidhur me email ose databazë.
        </p>
    <?php endif; ?>

    <form method="POST" class="form-box">
        <label>Emri juaj</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mesazhi</label>
        <textarea name="message" rows="6" required></textarea>

        <button type="submit" class="btn">Dërgo mesazhin</button>
    </form>
</section>

<?php include "includes/footer.php"; ?>
