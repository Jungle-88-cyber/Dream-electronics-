<?php include 'config.php'; check_login();
if(isset($_POST['add_sale'])){
  $pid = (int)$_POST['product_id'];
  $qty = (int)$_POST['quantity'];
  $pay = $conn->real_escape_string($_POST['payment_method']);
  $pphone = $conn->real_escape_string($_POST['pay_phone'] ?? '');
  $pcode = $conn->real_escape_string($_POST['pay_code'] ?? '');
  $p = $conn->query("SELECT * FROM products WHERE id=$pid")->fetch_assoc();
  if(!$p){ die("Product not found. <a href='sales.php'>Rudi</a>"); }
  $price = $p['price'] ?? $p['product_price'] ?? $p['selling_price'] ?? $p['sale_price'] ?? 0;
  $total = $price * $qty;

  // 1. Jaribu na pay_phone / pay_code
  $ok = $conn->query("INSERT INTO sales (product_id, quantity, total_amount, payment_method, pay_phone, pay_code, sale_date) VALUES ('$pid','$qty','$total','$pay','$pphone','$pcode', NOW())");
  // 2. Kama columns hazipo, jaribu bila hizo
  if(!$ok){
    $ok = $conn->query("INSERT INTO sales (product_id, quantity, total_amount, payment_method) VALUES ('$pid','$qty','$total','$pay')");
  }
  // 3. Kama bado imekataa, onyesha error halisi
  if(!$ok){
    die("<h2 style='font-family:Arial;text-align:center;margin-top:100px;'>DB Error: ".$conn->error."<br><br><a href='sales.php'>Rudi Sales</a></h2>");
  }
  $new_id = $conn->insert_id;
  $conn->query("UPDATE products SET stock = stock - $qty WHERE id=$pid");
  header("Location: receipt.php?id=$new_id");
  exit;
}
$products = $conn->query("SELECT * FROM products WHERE stock > 0");
$sales = $conn->query("SELECT * FROM sales ORDER BY id DESC");
?>
<!DOCTYPE html><html><head><title>Sales</title><link rel="stylesheet" href="style.css">
<script>
function checkPay(){
  var pay = document.getElementById('pay').value;
  var box = document.getElementById('mobile-box');
  var title = document.getElementById('mobile-title');
  var btn = document.getElementById('stk-btn');
  var codeInput = document.getElementById('code-input');
  var mobile = ['M-Pesa','Mixx by Yas','Airtel Money','HaloPesa'];
  if(mobile.includes(pay)){
    box.style.display='block';
    if(pay=='M-Pesa'){ box.style.background='#ffe8e8'; box.style.borderColor='#E40000'; title.innerHTML='📱 M-PESA - Vodacom'; title.style.color='#E40000'; btn.style.background='#E40000'; btn.innerHTML='Send M-Pesa Push'; codeInput.placeholder='Enter M-Pesa Code e.g. QK7X...'; }
    if(pay=='Mixx by Yas'){ box.style.background='#fff8e1'; box.style.borderColor='#FFCC00'; title.innerHTML='💛 MIXX BY YAS - Yas'; title.style.color='#0033A0'; btn.style.background='#0033A0'; btn.innerHTML='Send Mixx Push'; codeInput.placeholder='Enter Mixx Code'; }
    if(pay=='Airtel Money'){ box.style.background='#ffebee'; box.style.borderColor='#E40000'; title.innerHTML='📱 AIRTEL MONEY - Airtel'; title.style.color='#E40000'; btn.style.background='#E40000'; btn.innerHTML='Send Airtel Push'; codeInput.placeholder='Enter Airtel Money Code'; }
    if(pay=='HaloPesa'){ box.style.background='#fff3e0'; box.style.borderColor='#FF6D00'; title.innerHTML='🧡 HALOPESA - Halotel'; title.style.color='#FF6D00'; btn.style.background='#FF6D00'; btn.innerHTML='Send HaloPesa Push'; codeInput.placeholder='Enter HaloPesa Code'; }
  } else { box.style.display='none'; }
}
function simulateStk(){
  var pay = document.getElementById('pay').value;
  var phone = document.getElementById('mphone').value;
  if(phone.length < 10){ alert('Weka namba sahihi e.g. 0650905116'); return; }
  var prefix = 'CODE';
  if(pay=='M-Pesa') prefix = 'QK';
  if(pay=='Mixx by Yas') prefix = 'MX';
  if(pay=='Airtel Money') prefix = 'AM';
  if(pay=='HaloPesa') prefix = 'HP';
  var demoCode = prefix + Math.floor(100000 + Math.random()*900000);
  document.getElementById('code-input').value = demoCode;
  alert(pay.toUpperCase() + ' PUSH IMETUMWA!\n\nKwenye simu ' + phone + ' itaonekana:\nLipa kwa DREAM ELECTRONICS\nWeka PIN yako kuthibitisha.\n\nDEMO CODE: ' + demoCode + '\nCode imejazwa kiotomatiki kwenye box la chini. Bonyeza Complete Sale.');
}
</script>
</head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><a href="dashboard.php">📊 Dashboard</a><a href="products.php">📱 Products</a><a href="sales.php" class="active">💰 Sales</a><a href="customers.php">👥 Customers</a><a href="repairs.php">🔧 Repairs</a><a href="logout.php">🚪 Logout</a></div>
<div class="main"><h1>💰 Sales</h1>
<form method="POST" style="background:white; padding:20px; border-radius:12px; margin:15px 0;">
<h3>+ New Sale</h3>
<select name="product_id" required><option value="">-- Select Product --</option>
<?php while($p=$products->fetch_assoc()){ $pname = $p['product_name'] ?? $p['name'] ?? $p['title'] ?? 'Product'; $pprice = $p['price'] ?? $p['product_price'] ?? $p['selling_price'] ?? $p['sale_price'] ?? 0; echo "<option value='".$p['id']."'>".$pname." - TSh ".number_format($pprice)." (Stock: ".$p['stock'].")</option>"; } ?>
</select>
<input type="number" name="quantity" placeholder="Quantity" value="1" min="1" required>
<select name="payment_method" id="pay" onchange="checkPay()" required>
<option value="Cash">Cash</option>
<option value="M-Pesa">M-Pesa</option>
<option value="Mixx by Yas">Mixx by Yas</option>
<option value="Airtel Money">Airtel Money</option>
<option value="HaloPesa">HaloPesa</option>
</select>
<div id="mobile-box" style="display:none; border:2px solid #ccc; padding:15px; border-radius:10px; margin:10px 0;">
<b id="mobile-title">📱 MOBILE MONEY</b><br><br>
<input type="text" id="mphone" name="pay_phone" placeholder="Customer Phone No. e.g. 0650905116">
<button type="button" id="stk-btn" onclick="simulateStk()" style="width:auto;">Send Push</button><br><br>
<input type="text" id="code-input" name="pay_code" placeholder="Enter Transaction Code (kutoka SMS)">
<small style="color:#666;">Mteja akishalipa, andika Code aliyoipata kwenye SMS hapa.</small>
</div>
<button type="submit" name="add_sale">Complete Sale & Print Receipt</button>
</form>
<table><tr><th>ID</th><th>Product</th><th>Qty</th><th>Total</th><th>Payment</th><th>Phone / Code</th><th>Receipt</th></tr>
<?php while($s=$sales->fetch_assoc()){
$pr = $conn->query("SELECT * FROM products WHERE id=".$s['product_id'])->fetch_assoc();
$pname = $pr['product_name'] ?? $pr['name'] ?? $pr['title'] ?? 'Product';
$phoneCode = '-';
if(!empty($s['pay_phone'])){ $phoneCode = $s['pay_phone']." / ".($s['pay_code'] ?? '-'); }
echo "<tr><td>#".$s['id']."</td><td>".$pname."</td><td>".$s['quantity']."</td><td>TSh ".number_format($s['total_amount'])."</td><td>".$s['payment_method']."</td><td>".$phoneCode."</td><td><a href='receipt.php?id=".$s['id']."' target='_blank'>🧾 Receipt</a></td></tr>";
} ?>
</table></div></body></html>