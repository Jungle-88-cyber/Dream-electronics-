<?php include 'config.php'; check_login();

function safe_val($conn, $sql){
    $r = $conn->query($sql);
    if(!$r) return 0;
    $row = $r->fetch_assoc();
    if(!$row) return 0;
    foreach($row as $v) return $v;
    return 0;
}

$total_products = safe_val($conn, "SELECT COUNT(*) FROM products");
$total_customers = safe_val($conn, "SELECT COUNT(*) FROM customers");
$total_sales = safe_val($conn, "SELECT COUNT(*) FROM sales");
$today_sales = safe_val($conn, "SELECT COALESCE(SUM(total_amount),0) FROM sales WHERE DATE(sale_date)=CURDATE()");
$low_stock = safe_val($conn, "SELECT COUNT(*) FROM products WHERE stock <= 5");
$pending_repairs = safe_val($conn, "SELECT COUNT(*) FROM repairs WHERE status='Pending'");
$recent = $conn->query("SELECT * FROM sales ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html><html><head><title>Dashboard - Dream Electronics</title><link rel="stylesheet" href="style.css">
<style>
.cards{display:flex; flex-wrap:wrap; gap:15px; margin:20px 0;}
.card{flex:1; min-width:160px; background:white; padding:20px; border-radius:14px; box-shadow:0 4px 12px rgba(0,0,0,0.08); text-align:center;}
.card h3{margin:0; font-size:28px; color:#00a651;}
.card p{margin:5px 0 0; color:#777; font-size:14px;}
.card.warn h3{color:#f44336;}
.welcome{background:linear-gradient(135deg,#0f2027,#2c5364); color:white; padding:25px; border-radius:14px;}
.welcome h1{margin:0;}
.welcome p{opacity:0.85; margin:8px 0 0;}
.quick{display:flex; flex-wrap:wrap; gap:10px; margin:15px 0;}
.quick a{background:#00a651; color:white; padding:11px 18px; border-radius:10px; text-decoration:none; font-weight:bold; font-size:14px;}
.quick a:nth-child(2){background:#2196F3;} .quick a:nth-child(3){background:#FF9800;} .quick a:nth-child(4){background:#9C27B0;}
</style></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><p>Kariakoo Branch</p>
<a href="dashboard.php" class="active">📊 Dashboard</a>
<a href="products.php">📱 Products</a>
<a href="sales.php">💰 Sales</a>
<a href="customers.php">👥 Customers</a>
<?php if(is_admin()) echo '<a href="reports.php">📈 Profit Report</a>'; ?>
<a href="repairs.php">🔧 Repairs</a>
<?php if(is_admin()) echo '<a href="users.php">👤 Manage Users</a>'; ?>
<a href="change_password.php">🔑 Change Password</a>
<a href="logout.php">🚪 Logout</a></div>

<div class="main">
<div class="welcome">
<h1>Welcome Back, <?php echo $_SESSION['fullname']; ?>! 👋</h1>
<p>You are logged in as <b><?php echo ucfirst($_SESSION['role']); ?></b> | Dream Electronics - Kariakoo Branch | Today: <?php echo date("d M Y"); ?></p>
</div>

<div class="cards">
<div class="card"><h3><?php echo $total_products; ?></h3><p>📱 Total Products</p></div>
<div class="card"><h3><?php echo $total_sales; ?></h3><p>💰 Total Sales</p></div>
<div class="card"><h3>TSh <?php echo number_format($today_sales); ?></h3><p>📅 Today's Sales</p></div>
<div class="card"><h3><?php echo $total_customers; ?></h3><p>👥 Customers</p></div>
<div class="card warn"><h3><?php echo $low_stock; ?></h3><p>⚠️ Low Stock (≤5)</p></div>
<div class="card warn"><h3><?php echo $pending_repairs; ?></h3><p>🔧 Pending Repairs</p></div>
</div>

<div class="quick">
<a href="sales.php">+ New Sale</a>
<a href="products.php">+ Add Product</a>
<a href="customers.php">+ Add Customer</a>
<a href="repairs.php">+ New Repair</a>
</div>

<h3>Recent Sales (Last 5)</h3><br>
<table><tr><th>ID</th><th>Product ID</th><th>Customer</th><th>Qty</th><th>Total</th><th>Payment</th><th>Date</th><th>Receipt</th></tr>
<?php if($recent && $recent->num_rows > 0){ while($r=$recent->fetch_assoc()){
echo "<tr>
<td>#{$r['id']}</td>
<td>#".($r['product_id'] ?? '-')."</td>
<td>".(!empty($r['customer_id']) ? "#".$r['customer_id'] : "Walk-in")."</td>
<td>".($r['quantity'] ?? '-')."</td>
<td>TSh ".number_format($r['total_amount'] ?? 0)."</td>
<td>".($r['payment_method'] ?? '-')."</td>
<td>".($r['sale_date'] ?? '')."</td>
<td><a href='receipt.php?id=".$r['id']."' target='_blank' style='background:#00a651; color:white; padding:6px 12px; border-radius:6px; text-decoration:none; font-weight:bold;'>🧾 Receipt</a></td>
</tr>";
}} else { echo "<tr><td colspan='8' style='text-align:center;'>No sales yet. Click + New Sale to start!</td></tr>"; } ?>
</table>

</div></body></html>