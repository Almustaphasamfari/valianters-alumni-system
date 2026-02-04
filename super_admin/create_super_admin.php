<?php
include "../config/db.php";

$username = "superadmin";
$password = password_hash("super123", PASSWORD_DEFAULT);
$role = "super";

$conn->query("INSERT INTO admins (username, password, role)
              VALUES ('$username', '$password', '$role')");

echo "Super Admin created";