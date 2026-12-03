<?php include 'config.php'; check_login(); check_admin();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $fullname = $_POST['fullname']; $email = $_POST['email']; $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users(fullname,email,password,role) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss", $fullname, $email, $password, $role);
    if($stmt->execute()){ header("Location: users.php"); exit(); } else { $error = "Email already exists!"; }
}
?>
<!DOCTYPE html><html><head><title>Add User</title><link rel="stylesheet" href="style.css"></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><a href="dashboard.php">📊 Dashboard</a><a href="users.php" class="active">👤 Manage Users</a></div>
<div class="main"><h1>Add New User</h1><br><div class="form-box">
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
<label>Full Name</label><input name="fullname" placeholder="e.g Neema Worker" required>
<label>Email</label><input type="email" name="email" placeholder="neema@dream.com" required>
<label>Password</label><input type="password" name="password" placeholder="Choose password" required>
<label>Role</label><select name="role"><option value="staff">Staff - Normal User (Can Sell, Cannot See Profit)</option><option value="admin">Admin - Owner (Can See Everything)</option></select>
<button class="btn btn-green">Create User</button>
</form></div></div></body></html>