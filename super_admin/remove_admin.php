<?php
include "../auth/super_auth.php";
include "../config/db.php";

$id = $_GET["id"];
$data = $conn->query("SELECT photo FROM students WHERE id=$id")->fetch_assoc();

unlink("../images/students/" . $data["photo"]);

$conn->query("DELETE FROM students WHERE id=$id");

header("Location: index.php");
