<?php
session_start();

if (!isset($_SESSION["admin"]) || $_SESSION["role"] !== "super") {
  die("Access denied");
}