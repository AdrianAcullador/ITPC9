<?php
session_start();
include 'Database.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: Dashboard.php");
?>