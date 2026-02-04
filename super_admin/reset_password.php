<?php
include "../auth/super_auth.php";
include "../config/db.php";

$id = $_GET["id"];

if (isset($_POST["reset"])) {
  $newPass = password_hash($_POST["password"], PASSWORD_DEFAULT);

  $conn->query("UPDATE admins SET password='$newPass' WHERE id=$id");
  header("Location: manage_admins.php");
}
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
  <script src="../assets/js/admin.js" type="text/javascript" charset="utf-8"></script>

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
    <h2>Manage Admins</h2>
    <a href="./manage_admins.php">Home</a>
    <a href="./add_admin.php">Add Admin</a>
    <a href="#">Remove Admin</a>
    <a href="../logout.php" class="logout">Logout</a>
  </nav>

  <div class="gen-container">

    <div class="admin-container">
      <h3>Reset Admin Password</h3>

      <form method="POST">
        <input type="password" name="password" placeholder="New Password" required>
        <button name="reset">Reset</button>
      </form>
    </div>
  </div>