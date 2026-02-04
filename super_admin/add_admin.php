<?php
include "../auth/super_auth.php";
include "../config/db.php";

if (isset($_POST["save"])) {
  $username = $_POST["username"];
  $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
  $role = $_POST["role"];

  $sql = "INSERT INTO admins (username, password, role)
                VALUES (?,?,?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sss", $username, $password, $role);
  $stmt->execute();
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
      <h1>Add Admin</h1>
      <p>create new admin of the system.</p>
      <form method="POST">
        <label>Username</label>
        <input name="username" placeholder="Username" required>

        <label>Password</label>
        <input name="password" placeholder="Password" required>

        <label>Role</label>
        <select name="role" style="margin-bottom: 10px;">
          <option value="admin">Admin</option>
          <option value="super">Super Admin</option>
        </select>
        <button name="save">Create</button>
      </form>
    </div>
  </div>