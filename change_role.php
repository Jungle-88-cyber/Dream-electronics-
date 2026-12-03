<?php include 'config.php'; check_login(); check_admin();
$id = $_GET['id']; $role = $_GET['role'];
if($id != $_SESSION['user_id']){
    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si", $role, $id); $stmt->execute();
}
header("Location: users.php"); exit();
?>