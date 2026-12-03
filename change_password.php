<?php include 'config.php'; check_login();
$msg = "";

if($_SERVER['REQUEST_METHOD']=="POST"){
    $current = $_POST['current'];
    $new = $_POST['new'];
    $confirm = $_POST['confirm'];

    // Get current user from DB
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param("i", $_SESSION['user_id']); $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if(!password_verify($current, $user['password'])){
        $msg = "<p style='color:red; text-align:center;'>❌ Current password is wrong!</p>";
    } elseif($new !== $confirm){
        $msg = "<p style='color:red; text-align:center;'>❌ New passwords do not match!</p>";
    } elseif(strlen($new) < 6){
        $msg = "<p style='color:red; text-align:center;'>❌ New password must be at least 6 characters!</p>";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $upd = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $upd->bind_param("si", $hash, $_SESSION['user_id']);
        $upd->execute();
        $msg = "<p style='color:green; text-align:center; font-weight:bold;'>✅ Password changed successfully! Use your new password next time you login.</p>";
    }
}
?>
<!DOCTYPE html><html><head><title>Change Password</title><link rel="stylesheet" href="style.css"></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><p>Kariakoo Branch</p>
<a href="dashboard.php">📊 Dashboard</a><a href="products.php">📱 Products</a><a href="sales.php">💰 Sales</a><a href="customers.php">👥 Customers</a>
<a href="reports.php">📈 Profit Report</a><a href="repairs.php">🔧 Repairs</a>
<?php if(is_admin()) echo '<a href="users.php">👤 Manage Users</a>'; ?>
<a href="change_password.php" class="active">🔑 Change Password</a><a href="logout.php">🚪 Logout</a></div>
<div class="main">
<h1>Change My Password</h1><p>Logged in as: <b><?php echo $_SESSION['fullname']; ?></b> (<?php echo $_SESSION['role']; ?>)</p><br>
<?php echo $msg; ?>

<div class="form-box" style="max-width:450px;"><h3>🔒 Update Password</h3><br>
<form method="POST">
<label>Current Password</label>
<input type="password" name="current" placeholder="Enter your current password (e.g. 123456 if Admin just reset it)" required>
<label>New Password</label>
<input type="password" name="new" placeholder="New password - min 6 characters" required>
<label>Confirm New Password</label>
<input type="password" name="confirm" placeholder="Type new password again" required>
<button class="btn btn-green" style="width:100%;">Change Password</button>
</form>
<p style="margin-top:15px; font-size:13px; color:#777; text-align:center;">Forgot current password? Contact Admin to reset it to <b>123456</b>, then come here to change it.</p>
</div>
</div></body></html>