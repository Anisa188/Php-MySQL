
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config.php";

echo "Database connected successfully!";

$total = $conn->query("SELECT COUNT(*) FROM books")->fetchColumn();

echo "<h1>Welcome to Book Store</h1>";
echo "<h2>Total books: " . $total . "</h2>";
?>


<?php
require_once "config.php";

$total = $conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
?>
