<?php
session_start();
include "./config/db.php";

$error = "";

if (isset($_POST["login"])) {
  $username = $_POST["username"];
  $password = $_POST["password"];

  $sql = "SELECT * FROM admins WHERE username = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $username);
  $stmt->execute();

  $result = $stmt->get_result();
  $admin = $result->fetch_assoc();

  if ($admin && password_verify($password, $admin["password"])) {
    $_SESSION["admin"] = $admin["username"];
    $_SESSION["role"] = $admin["role"];
    //chech the role and redirect accordingly
    if ($_SESSION['role'] === 'admin') {
      header("Location: ./admin/index.php");
      exit();
    } else {
      header("Location: ./super_admin/manage_admins.php");
      exit();
    }
  } else {
    $error = "Invalid login details";
  }
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>GSSS Dutsin-ma. | 2021 candy | Valianters</title>

  <!-- Styles -->
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="./assets/css/admin.css">

  <!-- Basic meta for social previews -->
  <meta name="description" content="Webpage photo album of 2021 set (GSSS DTM).">
</head>

<body>
  <div class="gen-container">
    <div class="admin-container">
      <h2>Admin Login</h2>
      <p>NOTE: <b>This is for admin only if you are not an Admin please <a href="./index.php">GO BACK</a></b></p>

      <form method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="Username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
      </form>

      <p style="color:red"><?= $error ?></p>
    </div>
  </div>

</body>

</html>