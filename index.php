<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>GSSS Dutsin-ma. | 2021 candy | Valianters</title>

  <!-- Styles -->
  <link rel="stylesheet" href="./assets/css/style.css">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Basic meta for social previews -->
  <meta name="description" content="Webpage photo album of 2021 set (GSSS DTM).">
</head>

<body>
  <div class="static-header">
    <img class="logo" src="./assets/images/Logo.png" alt="logo" />
    <h1>Government Science Secondary School Dutsin-ma</h1>
    <h2>2021 candy (Valianters)</h2>
    <h3>photo Album</h3>

    <input type="search" name="search-input" id="search-input" value="" />
    <input type="button" name="search-btn" id="search-btn" value="search" />
    <a href="./login.php" class="login-btn">Login</a>
  </div>

  <?php include "config/db.php"; ?>

  <div class="cards-container" id="cards-container">
    <?php
    $result = $conn->query("SELECT * FROM students ORDER BY fullname");

    while ($s = $result->fetch_assoc()):
      $fullname = htmlspecialchars($s['fullname']);
      $nickname = htmlspecialchars($s['nickname']);
      $phone    = htmlspecialchars($s['phone']);
      $photo    = htmlspecialchars($s['photo']);
    ?>
      <div class="card"
        data-name="<?= strtolower($fullname); ?>"
        data-nick="<?= strtolower($nickname); ?>">

        <div class="img-holder">
          <img src="./assets/images/students/<?= $photo; ?>" alt="<?= $fullname; ?>" class="student-img" onclick="openPreview(this.src)">
        </div>

        <h2 class="fullname"><?= $fullname; ?></h2>
        <h3 class="nick-name"><?= $nickname; ?></h3>

        <a class="btn call" href="tel:<?= $phone; ?>">Call</a>
        <a class="btn whatsapp"
          href="https://wa.me/<?= str_replace('+', '', $phone); ?>"
          target="_blank">
          WhatsApp
        </a>
      </div>
    <?php endwhile; ?>
  </div>

  <div id="imagePreview" class="image-preview">
    <span class="close-btn" onclick="closePreview()">&times;</span>
    <img id="previewing">
  </div>
  <script src="./assets/js/script.js"></script>
  <script>
    function openPreview(src) {
      const preview = document.getElementById('imagePreview');
      const img = document.getElementById('previewing');

      img.src = src;
      preview.style.display = 'flex';
    }

    function closePreview() {
      document.getElementById('imagePreview').style.display = 'none';
    }
  </script>

  <footer>
    <div class="footer-container">
      <p><strong>Design & Sponsored by SAMFARI DOUBLE COMPLEX ICT solutions&copy all right reserved</strong></p>

      <div class="footer-icons">
        <a href="https://wa.me/2349034063630" target="_blank" aria-label="WhatsApp">
          <i class="fab fa-whatsapp"></i>
        </a>

        <a href="mailto:almustaphasamfari@email.com" aria-label="Email">
          <i class="fas fa-envelope"></i>
        </a>

        <a href="https://facebook.com/share/1Fy6t8zrdy/" target="_blank" aria-label="Facebook">
          <i class="fab fa-facebook-f"></i>
        </a>

        <a href="#" target="_blank" aria-label="Twitter">
          <i class="fab fa-x-twitter"></i>
        </a>

        <a href="https://github.com/almustaphasamfari" target="_blank" aria-label="GitHub">
          <i class="fab fa-github"></i>
        </a>
      </div>
    </div>
  </footer>
</body>

</html>