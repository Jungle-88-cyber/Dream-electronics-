<?php include 'config.php'; check_login();
$id = $_GET['id'] ?? 0;
$r = $conn->query("SELECT * FROM repairs WHERE id=$id")->fetch_assoc();
if(!$r){ echo "Repair not found"; exit; }
?>
<!DOCTYPE html><html><head><title>Repair Receipt #<?php echo $id; ?></title>
<style>
body{font-family:Arial; background:#eee; display:flex; justify-content:center; padding:20px;}
.receipt{background:white; width:400px; padding:25px; box-shadow:0 4px 15px rgba(0,0,0,0.2);}
h2{text-align:center; margin:0;} p{text-align:center; color:#666; font-size:13px; margin:5px 0;}
hr{border:1px dashed #ccc;}
.row{display:flex; justify-content:space-between; margin:8px 0;}
.row span:first-child{color:#555;}
.box{background:#fff3e0; border:1px solid #ff9800; padding:12px; border-radius:8px; margin:12px 0;}
.total{background:#e8f5e9; border:1px solid #00a651; padding:12px; display:flex; justify-content:space-between; font-weight:bold; font-size:18px; margin-top:15px;}
button{background:#ff9800; color:white; border:none; padding:12px 20px; border-radius:8px; font-weight:bold; cursor:pointer; width:100%; margin-top:15px;}
.status{padding:4px 12px; border-radius:20px; color:white; font-weight:bold; font-size:12px; background:#ff9800;}
@media print{ button, .no-print{display:none;} body{background:white; padding:0;} .receipt{box-shadow:none; width:100%;} }
</style></head><body>
<div class="receipt">
<h2>DREAM ELECTRONICS</h2>
<p>Kariakoo Branch - Dar es Salaam<br>Tel: 0650905116 / 0783694117<br>dream@gmail.com</p>
<hr>
<h3 style="text-align:center; margin:5px 0;">🔧 REPAIR RECEIPT</h3>
<p>Risiti ya Matengenezo</p>
<div class="row"><span>Receipt No:</span><b>#<?php echo $r['id']; ?></b></div>
<div class="row"><span>Date Received:</span><span><?php echo $r['created_at'] ?? $r['date'] ?? date('Y-m-d'); ?></span></div>
<div class="row"><span>Customer:</span><b><?php echo htmlspecialchars($r['customer_name'] ?? $r['customer'] ?? ''); ?></b></div>
<div class="row"><span>Phone:</span><span><?php echo htmlspecialchars($r['phone'] ?? ''); ?></span></div>
<div class="row"><span>Received By:</span><span><?php echo $_SESSION['fullname']; ?></span></div>
<div class="row"><span>Status:</span><span class="status"><?php echo $r['status'] ?? 'Pending'; ?></span></div>
<hr>
<div class="row"><span>Device:</span><b><?php echo htmlspecialchars($r['device'] ?? $r['device_name'] ?? ''); ?></b></div>
<div class="box">
<b>Problem / Tatizo:</b><br>
<?php echo nl2br(htmlspecialchars($r['problem'] ?? $r['description'] ?? $r['issue'] ?? '')); ?>
</div>
<hr>
<div class="row"><span>Repair Cost:</span><span>TSh <?php echo number_format($r['cost'] ?? 0); ?></span></div>
<div class="total"><span>TOTAL TO PAY:</span><span style="color:#00a651;">TSh <?php echo number_format($r['cost'] ?? 0); ?></span></div>
<p style="margin-top:20px;"><b>Masharti ya Matengenezo:</b><br>1. Mteja aje na risiti hii wakati wa kuchukua kifaa.<br>2. Kifaa kisipokuja kuchukuliwa ndani ya siku 30, hatutahusika na upotevu.<br>3. Dhamana ya siku 14 baada ya kutengenezwa.<br>*** Karibu Tena ***</p>
<p style="margin-top:15px;">Customer Signature: ____________________<br><br>Technician Signature: ____________________</p>
<button onclick="window.print()" class="no-print">🖨️ Print Repair Receipt</button>
<a href="repairs.php" class="no-print" style="display:block; text-align:center; margin-top:10px;">← Back to Repairs</a>
</div></body></html>