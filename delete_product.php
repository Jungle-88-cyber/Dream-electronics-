<?php include 'config.php'; check_login();
$id=$_GET['id']; $conn->query("DELETE FROM products WHERE id=$id");
header("Location: products.php"); exit();
?>