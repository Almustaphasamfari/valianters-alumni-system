<?php include "../auth/auth.php"; ?>
<?php include "../config/db.php";

if (isset($_SESSION['alert'])) {
?>
  <script>
    alert(<?= $_SESSION['alert']; ?>);
  </script>
<?php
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
    <a href="./index.php">Home</a>
    <a href="./upload.php">Upload Student</a>
    <a href="#">Edit Student</a>
    <a href="#">Delete Student</a>
    <a href="../logout.php" class="logout">Logout</a>
  </nav>

  <div class="gen-container">
    <div class="admin-container">
      <table class="students-table">
        <thead>
          <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $conn->query("SELECT * FROM students ORDER BY fullname");

          while ($row = $result->fetch_assoc()):
          ?>
            <tr>
              <td><img src="../assets/images/students/<?= $row['photo'] ?>" class="student-photo"></td>
              <td><?= htmlspecialchars($row['fullname']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td class="actions">
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Delete?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>

</html>