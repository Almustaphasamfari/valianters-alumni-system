<?php
include "../auth/auth.php";
include "../config/db.php";

$id = intval($_GET['id']);

//get the photo
$sql = "SELECT photo from students WHERE id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if ($data) {
    $photoPath = __DIR__ . '/../assets/images/students/' . $data['photo'];

    if (file_exists($photoPath)) {
        unlink($photoPath);
    }

    mysqli_query($conn, "DELETE FROM students WHERE id = $id");
}

header("Location: ./index.php");
exit;
