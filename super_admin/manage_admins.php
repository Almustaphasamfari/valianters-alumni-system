<?php
include "../auth/super_auth.php";
include "../config/db.php";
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
      <table class="students-table">
        <thead>
          <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $conn->query("SELECT * FROM admins");

          while ($a = $result->fetch_assoc()):
          ?>
            <tr>
              <td><?= $a['username'] ?></td>
              <td><?= $a['role'] ?></td>
              <td class="actions">
                <?php if ($a['role'] !== 'super'): ?>
                  <a href="reset_password.php?id=<?= $a['id'] ?>" class="btn edit">Reset Password</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>

      </table>
    </div>
  </div>