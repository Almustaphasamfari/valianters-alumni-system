<?php
$conn = new mysqli("localhost", "root", "", "gsss_album");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

function formatPhonenumber($num)
{
  $num = trim($num);

  if (substr($num, 0, 1) === "0") {
    return "+234" . substr($num, 1);
  }

  if (substr($num, 0, 4) === "+234") {
    return $num;
  }

  return "+234" . $num;
}
