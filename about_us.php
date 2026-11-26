<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Online Bookstore</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    .about-layout {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 24px 72px;
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      gap: 40px;
    }
    .about-content {
      flex: 2 1 480px;
      min-width: 0;
      font-size: 17px;
      line-height: 1.8;
      color: var(--muted);
    }
    .about-content p { margin: 0 0 20px; }
    .about-content p:first-child {
      font-size: 19px;
      color: var(--text);
    }
    .contact-info {
      flex: 1 1 300px;
      padding: 28px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 6px;
    }
    .contact-info h2 {
      margin: 0 0 20px;
      font-size: 26px;
    }
    .contact-info dl { margin: 0; }
    .contact-info div + div {
      margin-top: 16px;
      padding-top: 16px;
      border-top: 1px solid var(--border);
    }
    .contact-info dt {
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--gold);
    }
    .contact-info dd {
      margin: 4px 0 0;
      font-size: 15px;
      color: var(--text);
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
          <li><a href="catalog.php">Catalog</a></li>
          <li><a href="about_us.php" class="active" aria-current="page">About Us</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-head">
      <h1>About Online Bookstore</h1>
      <div class="ornament" aria-hidden="true"><span></span></div>
      <p>Our Journey, Vision, and Commitment to Readers</p>
    </section>

    <section class="about-layout">
      <div class="about-content">
        <p>
          Welcome to Online Bookstore—your trusted online destination for exploring captivating stories and timeless literature.
          Founded in 2025 by a group of passionate book enthusiasts, Online Bookstore began as a small local bookstore and has grown
          into an expansive digital platform designed to connect readers with the world of literature.
        </p>
        <p>
          Our vision is to create a community where every reader can discover a book that resonates with their soul.
          From classic novels to contemporary bestsellers, our curated collection is selected with care to ensure quality,
          diversity, and inspiration. We believe in the transformative power of stories to enlighten, empower, and entertain.
        </p>
        <p>
          At Online Bookstore, we are committed to excellence in customer service, innovation, and fostering a love for reading.
          Whether you are an avid bibliophile or a casual reader, our mission is to make your literary journey enjoyable and rewarding.
        </p>
        <p>
          Our team works tirelessly behind the scenes to provide personalized recommendations, manage a vast inventory of titles,
          and ensure that every book reaches you in pristine condition. We are proud to be a part of your reading adventures
          and invite you to join us in celebrating the magic of storytelling.
        </p>
      </div>

      <aside class="contact-info" aria-labelledby="contact-title">
        <h2 id="contact-title">Contact Us</h2>
        <dl>
          <div>
            <dt>Email</dt>
            <dd><a href="mailto:support@onlinebookstore.com">support@onlinebookstore.com</a></dd>
          </div>
          <div>
            <dt>Phone</dt>
            <dd>+1 (555) 123-4567</dd>
          </div>
          <div>
            <dt>Address</dt>
            <dd>123 Book Street, Novel City, Fictionland, 98765</dd>
          </div>
          <div>
            <dt>Working Hours</dt>
            <dd>Monday – Friday, 9:00 AM – 6:00 PM</dd>
          </div>
        </dl>
      </aside>
    </section>
  </main>

  <footer>
    <div class="footer-inner">
      <span class="brand">Online <span>Bookstore</span></span>
      <p>&copy; 2025 Online Bookstore. All Rights Reserved.</p>
    </div>
  </footer>
</body>
</html>