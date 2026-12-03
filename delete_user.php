<?php include 'config.php'; check_login(); check_admin();
$id = $_GET['id'];
if($id != $_SESSION['user_id']){ $conn->query("DELETE FROM users WHERE id=$id"); }
header("Location: users.php"); exit();
?>