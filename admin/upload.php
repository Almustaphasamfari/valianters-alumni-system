<?php

require_once __DIR__ . '/../auth/auth.php';
require_once __DIR__ . '/../config/db.php';

if (isset($_POST['upload'])) {

  $fullname = trim($_POST['fullname']);
  $nickname = trim($_POST['nickname']);
  $phone    = formatPhonenumber($_POST['phone']);

  // Upload directory
  $uploadDir = __DIR__ . '/../assets/images/students/';

  // Ensure folder exists
  if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
  }

  // Validate image
  $allowedExt = ['jpg', 'jpeg', 'png'];
  $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

  if (!in_array($ext, $allowedExt)) {
    die('Invalid image type. Only JPG and PNG allowed.');
  }

  // Generate safe filename
  $photoName = uniqid('student_', true) . '.' . $ext;
  $target    = $uploadDir . $photoName;

  // Move uploaded file
  if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {

    // Insert into database
    $sql = "INSERT INTO students (fullname, nickname, phone, photo)
                VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $fullname, $nickname, $phone, $photoName);

    if (mysqli_stmt_execute($stmt)) {
      $success = "Student added successfully!";
    } else {
      // Rollback image upload
      unlink($target);
      $error = "Database error: " . mysqli_error($conn);
    }
  } else {
    $error = "Image upload failed.";
  }
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Upload | Valianters</title>

  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  <script src="../assets/js/admin.js" defer></script>
</head>

<body>

  <div class="admin-header">
    <div class="admin-info">
      <span class="admin-name"><?= htmlspecialchars($_SESSION['admin']); ?></span>
      <span class="admin-role">(<?= htmlspecialchars($_SESSION['role']); ?>)</span>
    </div>
  </div>

  <nav class="admin-nav">
    <a href="./index.php">Home</a>
    <a href="./upload.php">Upload Student</a>
    <a href="#">Edit Student</a>
    <a href="#">Delete Student</a>
    <a href="../logout.php" class="logout">Logout</a>
  </nav>

  <div class="gen-container">
    <div class="admin-container">
      <h1>Admin Upload Panel</h1>
      <p>Add new student to photo album</p>

      <?php if (!empty($success)): ?>
        <p class="success"><?= $success; ?></p>
      <?php endif; ?>

      <?php if (!empty($error)): ?>
        <p class="error"><?= $error; ?></p>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <label>Full Name</label>
        <input type="text" name="fullname" required />

        <label>Nick Name</label>
        <input type="text" name="nickname" />

        <label>Phone Number</label>
        <input type="tel" name="phone" placeholder="+2348012345678" required />

        <label>Photo</label>
        <input type="file" name="photo" accept="image/*" required />

        <button type="submit" name="upload">Upload Student</button>
      </form>
    </div>
  </div>

</body>

</html>