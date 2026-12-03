<?php include 'config.php'; check_login(); if(!is_admin()){ header("Location: dashboard.php"); exit(); }

$msg = "";

// 1. ADD NEW USER
if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['add_user'])){
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email); $check->execute(); $check->store_result();
    if($check->num_rows > 0){
        $msg = "<p style='color:red; text-align:center;'>This email is already registered!</p>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users(fullname, email, password, role) VALUES(?,?,?,?)");
        $stmt->bind_param("ssss", $fullname, $email, $hash, $role);
        $stmt->execute();
        $msg = "<p style='color:green; text-align:center;'>User <b>$fullname</b> added successfully as <b>$role</b>!</p>";
    }
}

// 2. RESET FORGOTTEN PASSWORD - Admin Only
if(isset($_GET['reset'])){
    $uid = intval($_GET['reset']);
    // Don't let admin reset himself by accident from list - allow it, but warn
    $new = password_hash("123456", PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $new, $uid);
    $stmt->execute();
    $msg = "<p style='color:green; text-align:center; font-weight:bold;'>✅ Password reset to <span style='background:#ffffcc; padding:2px 8px;'>123456</span> - Tell user to login and change it.</p>";
}

// 3. DELETE USER
if(isset($_GET['delete'])){
    $uid = intval($_GET['delete']);
    if($uid != $_SESSION['user_id']){ // Can't delete yourself
        $conn->query("DELETE FROM users WHERE id=$uid");
        $msg = "<p style='color:green; text-align:center;'>User deleted.</p>";
    } else {
        $msg = "<p style='color:red; text-align:center;'>You cannot delete yourself!</p>";
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html><html><head><title>Manage Users</title><link rel="stylesheet" href="style.css">
<style>
.reset-btn{background:#ff9800; color:white; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:13px;}
.reset-btn:hover{background:#e68900;}
.del-btn{background:#f44336; color:white; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:13px;}
.badge{padding:4px 10px; border-radius:12px; font-size:12px; font-weight:bold;}
.badge-admin{background:#e3f2fd; color:#1565c0;}
.badge-staff{background:#e8f5e9; color:#2e7d32;}
</style></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><p>Kariakoo Branch</p>
<a href="dashboard.php">📊 Dashboard</a><a href="products.php">📱 Products</a><a href="sales.php">💰 Sales</a><a href="customers.php">👥 Customers</a>
<a href="reports.php">📈 Profit Report</a><a href="repairs.php">🔧 Repairs</a>
<a href="users.php" class="active">👤 Manage Users</a><a href="logout.php">🚪 Logout</a></div>
<div class="main">
<h1>Manage Users</h1><p>Welcome, <?php echo $_SESSION['fullname']; ?> (<?php echo $_SESSION['role']; ?>) - Admin Only</p><br>
<?php echo $msg; ?>

<div class="form-box"><h3>Add New User</h3><br>
<form method="POST">
<label>Full Name</label><input type="text" name="fullname" placeholder="e.g. Neema John" required>
<label>Email</label><input type="email" name="email" placeholder="e.g. neema@gmail.com" required>
<label>Password</label><input type="password" name="password" placeholder="Create password" required>
<label>Role</label>
<select name="role" style="width:100%; padding:12px; margin-bottom:12px; border:1px solid #ddd; border-radius:8px;">
<option value="staff">Staff - Can sell, cannot see Profit</option>
<option value="admin">Admin - Can see everything</option>
</select>
<button class="btn btn-green" name="add_user">Add User</button>
</form></div><br>

<div style="background:#fff3e0; padding:15px; border-radius:10px; border-left:4px solid #ff9800;">
<b>🔑 Forgotten Password?</b> If a staff forgets password, click <b>Reset</b> next to their name. Their password becomes <b>123456</b>. Tell them to login with 123456.
</div><br>

<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr>
<?php while($u=$users->fetch_assoc()){
    $badge = $u['role']=='admin' ? 'badge-admin' : 'badge-staff';
    echo "<tr>
    <td>#{$u['id']}</td>
    <td>{$u['fullname']}</td>
    <td>{$u['email']}</td>
    <td><span class='badge $badge'>{$u['role']}</span></td>
    <td>
        <a class='reset-btn' href='users.php?reset={$u['id']}' onclick=\"return confirm('Reset password for {$u['fullname']} to 123456?')\">🔑 Reset</a>
        <a class='del-btn' href='users.php?delete={$u['id']}' onclick=\"return confirm('Delete {$u['fullname']}?')\">🗑 Delete</a>
    </td>
    </tr>";
} ?>
</table>
</div></body></html>