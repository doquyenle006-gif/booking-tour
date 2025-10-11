<?php
session_start();
if (!isset($_SESSION['admin'])) $_SESSION['admin'] = true; // tạm thời test
include("../../config/database.php");

$id = $_GET['id'] ?? 0;
$conn->query("DELETE FROM tour WHERE MaTour=$id");
header("Location: ../tour/tours.php");
exit;
