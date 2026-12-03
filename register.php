<?php include 'config.php';
if(isset($_SESSION['user_id'])){ header("Location: dashboard.php"); exit(); }
$error = ""; $success = "";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $fullname = trim($_POST['fullname']); $email = trim($_POST['email']); $password = $_POST['password']; $confirm = $_POST['confirm'];
    if($password !== $confirm){ $error = "Passwords do not match!"; }
    else {
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email); $check->execute(); $check->store_result();
        if($check->num_rows > 0){ $error = "This email is already registered! Please Login."; }
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "staff"; // New users start as staff, Admin can upgrade later
            $stmt = $conn->prepare("INSERT INTO users(fullname, email, password, role) VALUES(?,?,?,?)");
            $stmt->bind_param("ssss", $fullname, $email, $hash, $role);
            if($stmt->execute()){ $success = "Account created! You can now login."; }
            else { $error = "Something went wrong. Try again."; }
        }
    }
}
?>
<!DOCTYPE html><html><head><title>Dream Electronics - Register</title><link rel="stylesheet" href="style.css">
<style>
body{margin:0; font-family:Arial; display:flex; min-height:100vh;}
.left{flex:1; background:linear-gradient(135deg,#11998e,#38ef7d); color:white; padding:50px; display:flex; flex-direction:column; justify-content:center;}
.left h1{font-size:42px; margin:0;}
.left h2{font-size:22px; font-weight:normal; margin:10px 0 30px;}
.marketing div{background:rgba(255,255,255,0.18); padding:15px 18px; border-radius:12px; margin-bottom:12px; font-size:16px;}
.right{flex:1; display:flex; align-items:center; justify-content:center; background:#f5f7fa;}
.box{width:90%; max-width:380px; background:white; padding:35px; border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,0.1);}
.box h2{margin:0 0 5px; font-size:26px;}
.box p{color:#777; margin:0 0 20px;}
.box input{width:100%; padding:13px; margin-bottom:12px; border:1px solid #ddd; border-radius:10px; box-sizing:border-box; font-size:15px;}
.box button{width:100%; padding:13px; background:#00a651; color:white; border:none; border-radius:10px; font-size:16px; font-weight:bold; cursor:pointer;}
@media(max-width:800px){ body{flex-direction:column;} .left{padding:30px;} }
</style></head><body>
<div class="left">
<h1>✨ JOIN DREAM ELECTRONICS</h1>
<h2>Start Selling Smarter Today!</h2>
<div class="marketing">
<div>🚀 <b>Grow Your Business</b><br><small>Track Sales, Stock & Profit in One Place</small></div>
<div>📊 <b>Smart Dashboard</b><br><small>See Daily Sales & Best Sellers Instantly</small></div>
<div>👥 <b>Manage Customers</b><br><small>Keep All Your Customers & Repairs Organized</small></div>
<div>🔒 <b>Safe & Secure</b><br><small>Your Data is Protected with Secure Login</small></div>
</div>
<p style="margin-top:20px; font-size:14px;">Join 500+ shops already using Dream Electronics!</p>
</div>
<div class="right"><div class="box">
<h2>Create Account 🎉</h2><p>Join the Dream Team</p>
<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
<?php if($success) echo "<p style='color:green; font-weight:bold;'>$success <a href='index.php'>Login Now</a></p>"; ?>
<form method="POST">
<input type="text" name="fullname" placeholder="Full Name - e.g. Juma Mushi" required>
<input type="email" name="email" placeholder="Email Address" required>
<input type="password" name="password" placeholder="Password (min 6 characters)" required>
<input type="password" name="confirm" placeholder="Confirm Password" required>
<button>Create Account →</button>
</form>
<p style="text-align:center; margin-top:18px;">Already have an account? <a href="index.php" style="color:#00a651; font-weight:bold; text-decoration:none;">Login Here</a></p>
</div></div>
</body></html>