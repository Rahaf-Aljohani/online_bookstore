<?php
// Establish database connection
$conn = new mysqli('localhost', 'root', '', 'bookstoredb');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';

// Process form submission to update book details
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $book_id     = (int) $_POST['book_id'];
    $title       = trim($_POST['title']);
    $author      = trim($_POST['author']);
    $genre       = $_POST['genre'];
    $description = trim($_POST['description']);
    $price       = $_POST['price'];
    $image       = trim($_POST['image']);

    // Update the book record
    $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, genre = ?, description = ?, price = ?, image = ? WHERE book_id = ?");
    $stmt->bind_param("ssssdsi", $title, $author, $genre, $description, $price, $image, $book_id);

    if ($stmt->execute()) {
        // If the update is successful, redirect to the catalog page
        $stmt->close();
        $conn->close();
        header("Location: catalog.php");
        exit();
    }
    $message = "Error updating book: " . $stmt->error;
    $stmt->close();
}

// Which book to show (from the link, or from the form after a failed update)
if (isset($_GET['book_id'])) {
    $book_id = (int) $_GET['book_id'];
} elseif (isset($_POST['book_id'])) {
    $book_id = (int) $_POST['book_id'];
} else {
    $book_id = 0;
}

// Retrieve the current details for this book
$book = null;
if ($book_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();
    }
    $stmt->close();
}
$conn->close();

$genres = ['Fiction', 'Dystopian', 'Classic', 'Mystery', 'Fantasy', 'Other'];

// Shortcut for safely printing values inside HTML
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $book ? e($book['title']) : 'Book not found'; ?> - Online Bookstore</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    .details-layout {
      max-width: 1000px;
      margin: 0 auto;
      padding: 0 24px 72px;
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      gap: 40px;
    }
    .details-cover {
      flex: 0 1 280px;
      margin: 0 auto;
    }
    .details-cover img {
      width: 100%;
      aspect-ratio: 2 / 3;
      object-fit: cover;
      border: 1px solid var(--border-strong);
      border-radius: 4px;
    }
    .details-cover .price {
      margin: 16px 0 0;
      text-align: center;
      font-family: var(--serif);
      font-size: 30px;
      color: var(--gold);
    }
    .form-card {
      flex: 1 1 420px;
      min-width: 0;
      padding: 32px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 6px;
    }
    .form-card h2 {
      margin: 0 0 24px;
      font-size: 26px;
    }
    .form-row {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
    }
    .form-row .form-group { flex: 1 1 180px; }
    .form-group select option { background: var(--surface); }
    .form-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-top: 8px;
    }
    .back-link {
      font-size: 14px;
      font-weight: 500;
      text-decoration: none;
    }
    .error-box {
      margin: 0 0 20px;
      padding: 12px 16px;
      border: 1px solid var(--danger);
      border-radius: 4px;
      color: var(--danger);
      font-size: 14px;
    }
  </style>
</head>
<body>
  <header>
    <div class="header-inner">
      <a class="brand" href="index.html">Online <span>Bookstore</span></a>
      <nav aria-label="Main">
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="catalog.php" class="active">Catalog</a></li>
          <li><a href="about_us.php">About Us</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
  <?php if (!$book): ?>
    <section class="page-head">
      <h1>Book not found</h1>
      <div class="ornament" aria-hidden="true"><span></span></div>
      <p>This book doesn't exist or may have been deleted.</p>
      <a href="catalog.php" class="modern-button">Back to catalog</a>
    </section>
  <?php else: ?>
    <section class="page-head">
      <h1><?php echo e($book['title']); ?></h1>
      <div class="ornament" aria-hidden="true"><span></span></div>
      <p>by <?php echo e($book['author']); ?></p>
    </section>

    <div class="details-layout">
      <div class="details-cover">
        <img src="<?php echo e($book['image']); ?>" alt="Cover of <?php echo e($book['title']); ?>">
        <p class="price">$<?php echo e($book['price']); ?></p>
      </div>

      <div class="form-card">
        <h2>Edit Book Details</h2>

        <?php if ($message !== ''): ?>
          <p class="error-box" role="alert"><?php echo e($message); ?></p>
        <?php endif; ?>

        <form action="view_book.php?book_id=<?php echo $book_id; ?>" method="POST">
          <input type="hidden" name="book_id" value="<?php echo (int) $book['book_id']; ?>">

          <div class="form-group">
            <label for="title">Book Name</label>
            <input type="text" id="title" name="title" value="<?php echo e($book['title']); ?>" required>
          </div>

          <div class="form-group">
            <label for="author">Author</label>
            <input type="text" id="author" name="author" value="<?php echo e($book['author']); ?>" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="genre">Category (Genre)</label>
              <select id="genre" name="genre" required>
                <option value="">Select Genre</option>
                <?php foreach ($genres as $g): ?>
                  <option value="<?php echo $g; ?>" <?php if ($book['genre'] === $g) echo 'selected'; ?>><?php echo $g; ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label for="price">Price ($)</label>
              <input type="number" step="0.01" min="0" id="price" name="price" value="<?php echo e($book['price']); ?>" required>
            </div>
          </div>

          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" required><?php echo e($book['description']); ?></textarea>
          </div>

          <div class="form-group">
            <label for="image">Image Path</label>
            <input type="text" id="image" name="image" value="<?php echo e($book['image']); ?>" required>
          </div>

          <div class="form-actions">
            <a href="catalog.php" class="back-link">← Back to catalog</a>
            <button type="submit" class="modern-button">Update Book</button>
          </div>
        </form>
      </div>
    </div>
  <?php endif; ?>
  </main>

  <footer>
    <div class="footer-inner">
      <span class="brand">Online <span>Bookstore</span></span>
      <p>&copy; 2025 Online Bookstore. All Rights Reserved.</p>
    </div>
  </footer>
</body>
</html>