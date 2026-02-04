<?php
include "../auth/auth.php";
include "../config/db.php";
$id = $_GET["id"];

$data = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>GSSS Dutsin-ma. | 2021 candy | Valianters</title>

  <!-- Styles -->
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  <script src="script.js.js" type="text/javascript" charset="utf-8"></script>

  <!-- Basic meta for social previews -->
  <meta name="description" content="Webpage photo album of 2021 set (GSSS DTM).">
</head>

<body>
  <div class="admin-header">
    <div class="admin-info">
      <span class="admin-name">
        (<?= $_SESSION['admin']; ?>)
      </span>
      <span class="admin-role">
        (<?= $_SESSION['role']; ?>)
      </span>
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

    <form method="POST">
      <input type="text" name="fullname" value="<?= $data['fullname'] ?>" required>
      <input type="text" name="nickname" value="<?= $data['nickname'] ?>">
      <input type="tel" name="phone" value="<?= $data['phone'] ?>" required>
      <button name="update">Update</button>
    </form>

  </div>

  <?php
  if (isset($_POST["update"])) {
    $fullname = $_POST["fullname"];
    $nickname = $_POST["nickname"];
    $phone = $_POST["phone"];

    $conn->query("UPDATE students SET
    fullname='$fullname',
    nickname='$nickname',
    phone='$phone'
    WHERE id=$id
  ");

    header("Location: index.php");
  }
  ?>