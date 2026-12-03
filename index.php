<?php include 'config.php';
if(isset($_SESSION['user_id'])){ header("Location: dashboard.php"); exit(); }
$error = "";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $email = $_POST['email']; $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email); $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id']=$user['id']; $_SESSION['fullname']=$user['fullname']; $_SESSION['role']=$user['role'];
        header("Location: dashboard.php"); exit();
    } else { $error = "Invalid email or password!"; }
}
?>
<!DOCTYPE html><html><head><title>Dream Electronics - Login</title><link rel="stylesheet" href="style.css">
<style>
body{margin:0; font-family:Arial; display:flex; min-height:100vh;}
.left{flex:1; background:linear-gradient(135deg,#0f2027,#203a43,#2c5364); color:white; padding:50px; display:flex; flex-direction:column; justify-content:center;}
.left h1{font-size:42px; margin:0; color:#ffd700;}
.left h2{font-size:22px; font-weight:normal; margin:10px 0 30px;}
.marketing{margin-top:20px;}
.marketing div{background:rgba(255,255,255,0.12); padding:15px 18px; border-radius:12px; margin-bottom:12px; font-size:16px;}
.marketing span{font-size:22px; margin-right:8px;}
.right{flex:1; display:flex; align-items:center; justify-content:center; background:#f5f7fa;}
.login-box{width:90%; max-width:380px; background:white; padding:35px; border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,0.1);}
.login-box h2{margin:0 0 5px; font-size:26px;}
.login-box p{color:#777; margin:0 0 20px;}
.login-box input{width:100%; padding:13px; margin-bottom:12px; border:1px solid #ddd; border-radius:10px; box-sizing:border-box; font-size:15px;}
.login-box button{width:100%; padding:13px; background:#00a651; color:white; border:none; border-radius:10px; font-size:16px; font-weight:bold; cursor:pointer;}
.login-box button:hover{background:#008f46;}
@media(max-width:800px){ body{flex-direction:column;} .left{padding:30px;} }
</style></head><body>
<div class="left">
<h1>💡 DREAM ELECTRONICS</h1>
<h2>Kariakoo Branch -  Dar es Salaam</h2>
<p style="font-size:18px; opacity:0.9;">Your Trusted Shop for Original Phones & Accessories in Tanzania</p>
<div class="marketing">
<div><span>📱</span> <b>100% Original Products</b><br><small>Samsung, iPhone, Tecno, Infinix - With Warranty</small></div>
<div><span>💰</span> <b>Best Prices in Kariakoo</b><br><small>Cash, M-Pesa, Card & Bank Transfer Accepted</small></div>
<div><span>🔧</span> <b>Free Repair Check-up</b><br><small>Expert Technicians - Same Day Service</small></div>
<div><span>🚚</span> <b>Fast Delivery Across TZ</b><br><small>Order Today, Receive Tomorrow</small></div>
</div>
<p style="margin-top:25px; font-size:13px; opacity:0.7;">⭐⭐⭐⭐⭐ Trusted by 500+ Happy Customers in TANZANIA</p>
</div>

<div class="right"><div class="login-box">
<h2>Welcome Back! 👋</h2><p>Login to manage your shop</p>
<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
<input type="email" name="email" placeholder="Email Address" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login →</button>
</form>
<p style="text-align:center; margin-top:18px;">New here? <a href="register.php" style="color:#00a651; font-weight:bold; text-decoration:none;">Create an Account</a></p>
</div></div>
</body></html>