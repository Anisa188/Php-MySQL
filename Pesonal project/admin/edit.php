
<?php
require_once "config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("ID e pavlefshme.");
}

$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    exit("Libri nuk u gjet.");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    $image = $book['image'];

    if (
        $title === '' ||
        $author === '' ||
        $category === '' ||
        !is_numeric($price) ||
        $price < 0 ||
        filter_var($quantity, FILTER_VALIDATE_INT) === false ||
        $quantity < 0
    ) {
        $error = "Të dhënat nuk janë të sakta.";
    } else {

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES['image'];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $file['error'] === UPLOAD_ERR_OK
                ? $finfo->file($file['tmp_name'])
                : '';

            $types = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (
                $file['error'] !== UPLOAD_ERR_OK ||
                $file['size'] > 5 * 1024 * 1024 ||
                !isset($types[$mime]) ||
                getimagesize($file['tmp_name']) === false
            ) {
                $error = "Fotografia nuk është e vlefshme.";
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

                    if ($book['image']) {
                        $old = $folder . basename($book['image']);

                        if (is_file($old)) {
                            unlink($old);
                        }
                    }
                } else {
                    $error = "Fotografia nuk u ruajt.";
                }
            }
        }

        if ($error === "") {

            $update = $conn->prepare(
                "UPDATE books SET
                title = ?,
                author = ?,
                category = ?,
                price = ?,
                quantity = ?,
                image = ?
                WHERE id = ?"
            );

            $update->execute([
                $title,
                $author,
                $category,
                $price,
                $quantity,
                $image,
                $id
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
        <h2>Ndrysho librin</h2>
        <p>Përditëso të dhënat e librit.</p>
    </div>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST"
          enctype="multipart/form-data"
          class="form-box">

        <label>Titulli</label>
        <input type="text" name="title"
               value="<?= htmlspecialchars($book['title']) ?>"
               required>

        <label>Autori</label>
        <input type="text" name="author"
               value="<?= htmlspecialchars($book['author']) ?>"
               required>

        <label>Kategoria</label>
        <input type="text" name="category"
               value="<?= htmlspecialchars($book['category']) ?>"
               required>

        <label>Çmimi</label>
        <input type="number" name="price"
               step="0.01" min="0"
               value="<?= htmlspecialchars($book['price']) ?>"
               required>

        <label>Sasia</label>
        <input type="number" name="quantity"
               min="0"
               value="<?= (int)$book['quantity'] ?>"
               required>

        <label>Fotografia aktuale</label>

        <?php if ($book['image']): ?>
            <img class="edit-preview"
                 src="uploads/<?= rawurlencode(basename($book['image'])) ?>"
                 alt="Fotografia e librit">
        <?php else: ?>
            <p>Nuk ka fotografi.</p>
        <?php endif; ?>

        <label>Ndrysho fotografinë</label>
        <input type="file"
               name="image"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit" class="btn">
            Ruaj ndryshimet
        </button>

        <a href="dashboard.php" class="book-link">
            Anulo
        </a>

    </form>

</section>

<?php include "includes/footer.php"; ?>
