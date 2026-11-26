<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Bookstore - Catalog</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <header>
    <div class="header-inner">
      <a class="brand" href="index.html">Online <span>Bookstore</span></a>
      <nav aria-label="Main">
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="catalog.php" class="active" aria-current="page">Catalog</a></li>
          <li><a href="about_us.php">About Us</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-head">
      <h1>Our Collection</h1>
      <div class="ornament" aria-hidden="true"><span></span></div>
      <p>Timeless classics, modern masterpieces, and everything in between.</p>
      <div class="toolbar">
        <label class="search">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#A8A190" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-4-4"></path></svg>
          <span class="visually-hidden">Search books</span>
          <input type="search" id="bookSearch" placeholder="Search by title or author">
        </label>
        <a href="add_book.php" class="modern-button button-outline">Add New Book</a>
      </div>
    </section>

    <section class="book-list" id="bookList" aria-label="Books">
      <?php
      $conn = new mysqli('localhost', 'root', '', 'bookstoredb');
      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }

      $sql = "SELECT * FROM books";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              // Escape values so quotes or symbols in the data can't break the HTML
              $id     = (int) $row['book_id'];
              $image  = htmlspecialchars($row['image'], ENT_QUOTES);
              $title  = htmlspecialchars($row['title'], ENT_QUOTES);
              $author = htmlspecialchars($row['author'], ENT_QUOTES);
              $price  = htmlspecialchars($row['price'], ENT_QUOTES);
              $search = htmlspecialchars(strtolower($row['title'] . ' ' . $row['author']), ENT_QUOTES);

              echo "<article class='book' data-search='$search'>";
              echo "<img src='$image' alt='Cover of $title'>";
              echo "<h3>$title</h3>";
              echo "<p>by $author</p>";
              echo "<p class='price'>\$$price</p>";
              echo "<div class='book-actions'>";
              echo "<a href='view_book.php?book_id=$id' class='view-details-button'>View Details</a>";
              echo "<button type='button' class='delete-button' onclick='openModal($id)'>Delete</button>";
              echo "</div>";
              echo "</article>";
          }
      } else {
          echo "<p class='empty'>No books available.</p>";
      }
      $conn->close();
      ?>
      <p class="empty" id="noResults" hidden>No books match your search.</p>
    </section>
  </main>

  <footer>
    <div class="footer-inner">
      <span class="brand">Online <span>Bookstore</span></span>
      <p>&copy; 2025 Online Bookstore. All Rights Reserved.</p>
    </div>
  </footer>

  <!-- Hidden form for deletion (submitted when user confirms) -->
  <form id="deleteForm" action="delete_book.php" method="POST" style="display:none;">
    <input type="hidden" name="book_id" id="deleteBookId">
  </form>

  <!-- Confirmation Modal -->
  <div class="modal-overlay" id="confirmModal">
    <div class="modal-content">
      <h3>Are you sure?</h3>
      <p>Do you really want to delete this book?</p>
      <div class="modal-buttons">
        <button type="button" class="delete-button" onclick="confirmDelete()">Yes, Delete</button>
        <button type="button" class="cancel-button" onclick="closeModal()">Cancel</button>
      </div>
    </div>
  </div>

  <script src="js/catalog.js"></script>
  <script>
    // Search: show only the books whose title or author matches what the user types
    (function () {
      var input = document.getElementById('bookSearch');
      var books = document.querySelectorAll('#bookList .book');
      var noResults = document.getElementById('noResults');
      if (!input) return;

      input.addEventListener('input', function () {
        var query = input.value.trim().toLowerCase();
        var shown = 0;
        books.forEach(function (book) {
          var match = book.dataset.search.indexOf(query) !== -1;
          book.hidden = !match;
          if (match) shown++;
        });
        noResults.hidden = shown !== 0 || books.length === 0;
      });
    })();
  </script>
</body>
</html>