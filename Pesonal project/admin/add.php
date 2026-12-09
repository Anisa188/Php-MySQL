
<?php
require_once "config.php";

$pageTitle = "Shto libër";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    if (
        $title === '' ||
        $author === '' ||
        $category === '' ||
        !is_numeric($price) ||
        $price < 0 ||
        filter_var($quantity, FILTER_VALIDATE_INT) === false ||
        $quantity < 0
    ) {
        $error = "Plotësoni të gjitha fushat saktë.";
    } else {

        $image = null;

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES['image'];

            $mime = '';

            if ($file['error'] !== UPLOAD_ERR_OK ||
                $file['size'] > 5 * 1024 * 1024) {
                $error = "Fotografia duhet të jetë maksimumi 5MB.";
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                $types = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($types[$mime]) ||
                    getimagesize($file['tmp_name']) === false) {
                    $error = "Formati i fotografisë nuk lejohet.";
                } else {
                    $folder = __DIR__ . "/uploads/";

                    if (!is_dir($folder)) {
                        mkdir($folder, 0755, true);
                    }

                    $filename = bin2hex(random_bytes(16))
                        . "." . $types[$mime];

                    if (move_uploaded_file(
                        $file['tmp_name'],
                        $folder . $filename
                    )) {
                        $image = $filename;
                    } else {
                        $error = "Fotografia nuk u ngarkua.";
                    }
                }
            }
        }

        if ($error === "") {

            $stmt = $conn->prepare(
                "INSERT INTO books
                (title, author, category, price, quantity, image)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $title,
                $author,
                $category,
                $price,
                $quantity,
                $image
            ]);

            header("Location: dashboard.php");
            exit;
        }
    }
}

include "includes/header.php";
?>

<section class="page">

    <div class="section-heading">
        <span>ADMIN PANEL</span>
        <h2>Shto një libër të ri</h2>
        <p>Plotëso të dhënat e librit.</p>
    </div>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST"
          enctype="multipart/form-data"
          class="form-box">

        <label>Titulli i librit</label>
        <input type="text" name="title" required>

        <label>Autori</label>
        <input type="text" name="author" required>

        <label>Kategoria</label>
        <input type="text" name="category" required>

        <label>Çmimi (€)</label>
        <input type="number" name="price"
               step="0.01" min="0" required>

        <label>Sasia</label>
        <input type="number" name="quantity"
               min="0" required>

        <label>Fotografia e librit</label>
        <input type="file"
               name="image"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit" class="btn">
            Shto librin
        </button>

        <a href="dashboard.php" class="book-link">
            Kthehu në Dashboard
        </a>

    </form>

</section>

<?php include "includes/footer.php"; ?>
