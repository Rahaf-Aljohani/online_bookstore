<?php
// Only accept deletions sent from the catalog's confirmation form
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['book_id'])) {
    header("Location: catalog.php");
    exit();
}

$book_id = (int) $_POST['book_id'];

// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'bookstoredb');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and execute the DELETE statement
$stmt = $conn->prepare("DELETE FROM books WHERE book_id = ?");
$stmt->bind_param("i", $book_id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    // Redirect back to the catalog after deletion
    header("Location: catalog.php");
    exit();
}

$error = $stmt->error;
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Failed - Online Bookstore</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <main class="page-head">
    <h1>Could not delete the book</h1>
    <div class="ornament" aria-hidden="true"><span></span></div>
    <p><?php echo htmlspecialchars($error, ENT_QUOTES); ?></p>
    <a href="catalog.php" class="modern-button">Back to catalog</a>
  </main>
</body>
</html>