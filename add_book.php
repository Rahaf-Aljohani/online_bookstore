<?php
$error = "";

// If the form is submitted, process the data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $title       = trim($_POST['title']);
    $author      = trim($_POST['author']);
    $genre       = $_POST['genre'];
    $description = trim($_POST['description']);
    $price       = $_POST['price'];
    $image       = trim($_POST['image']);  // e.g., "images/book1.jpg"

    // Create database connection
    $conn = new mysqli("localhost", "root", "", "bookstoredb");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare the INSERT statement
    $stmt = $conn->prepare("INSERT INTO books (title, author, genre, description, price, image)
                            VALUES (?, ?, ?, ?, ?, ?)");
    // Bind parameters (s = string, d = double/float)
    $stmt->bind_param("ssssds", $title, $author, $genre, $description, $price, $image);

    // Execute and check for success
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        // Redirect to the catalog page
        header("Location: catalog.php");
        exit();
    } else {
        // Shown inside the form instead of above the page
        $error = "Error: " . $stmt->error;
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Book - Online Bookstore</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    .form-card {
      max-width: 560px;
      margin: 0 auto 72px;
      padding: 32px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 6px;
    }
    .form-row {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
    }
    .form-row .form-group { flex: 1 1 200px; }
    .form-group select option { background: var(--surface); }
    .note {
      margin-top: 6px;
      font-size: 13px;
      color: var(--muted);
    }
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
      margin-bottom: 20px;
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
    <section class="page-head">
      <h1>Add New Book</h1>
      <div class="ornament" aria-hidden="true"><span></span></div>
      <p>Fill in the details below to add a book to the collection.</p>
    </section>

    <div class="form-card">
      <?php if ($error !== ""): ?>
        <p class="error-box" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></p>
      <?php endif; ?>

      <form action="add_book.php" method="POST">
        <div class="form-group">
          <label for="title">Book Name</label>
          <input type="text" id="title" name="title" required>
        </div>

        <div class="form-group">
          <label for="author">Author</label>
          <input type="text" id="author" name="author" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="genre">Category (Genre)</label>
            <select id="genre" name="genre" required>
              <option value="">Select Genre</option>
              <option value="Fiction">Fiction</option>
              <option value="Dystopian">Dystopian</option>
              <option value="Classic">Classic</option>
              <option value="Mystery">Mystery</option>
              <option value="Fantasy">Fantasy</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="form-group">
            <label for="price">Price ($)</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required>
          </div>
        </div>

        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description" required></textarea>
        </div>

        <div class="form-group">
          <label for="image">Image Path</label>
          <input type="text" id="image" name="image" placeholder="e.g. images/book1.jpg" aria-describedby="image-note">
          <p class="note" id="image-note">Enter the path to the image file.</p>
        </div>

        <div class="form-actions">
          <a href="catalog.php" class="back-link">← Back to catalog</a>
          <button type="submit" class="modern-button">Add Book</button>
        </div>
      </form>
    </div>
  </main>

  <footer>
    <div class="footer-inner">
      <span class="brand">Online <span>Bookstore</span></span>
      <p>&copy; 2025 Online Bookstore. All Rights Reserved.</p>
    </div>
  </footer>
</body>
</html>