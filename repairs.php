<?php include 'config.php'; check_login();

// ============ SMS FUNCTION ============
function sendSMS($phone, $message){
  // DEMO MODE: Ina-save kwenye sms_log.txt + inaonyesha popup
  // Kwa SMS KWELI: Badilisha function hii na Beem API (nimeweka hapo chini kama comment)
  $log = date('Y-m-d H:i:s')." | To: $phone | Msg: $message \n";
  @file_put_contents('sms_log.txt', $log, FILE_APPEND);
  return true;

  /* --- KWA SMS KWELI (Beem Africa) - Ondoa comment hapo juu, weka hii ---
  $api_key = 'WEKA_API_KEY_YAKO';
  $secret = 'WEKA_SECRET_YAKO';
  $ch = curl_init('https://apisms.beem.africa/v1/send');
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'source_addr' => 'DREAM ELEC',
    'encoding' => 0,
    'schedule_time' => '',
    'message' => $message,
    'recipients' => [['recipient_id'=>'1','dest_addr'=>'255'.substr($phone,1)]]
  ]));
  curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json','Authorization: Basic '.base64_encode($api_key.':'.$secret)]);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $res = curl_exec($ch); curl_close($ch);
  return $res;
  */
}

$sms_sent_msg = '';

// --- ADD NEW REPAIR ---
if(isset($_POST['add_repair'])){
  $cname = $conn->real_escape_string($_POST['customer_name']);
  $cphone = $conn->real_escape_string($_POST['customer_phone']);
  $device = $conn->real_escape_string($_POST['device']);
  $problem = $conn->real_escape_string($_POST['problem']);
  $cost = (int)$_POST['cost'];
  $status = 'Pending';
  $conn->query("INSERT INTO repairs (customer_name, customer_phone, device, problem, cost, status, created_at) VALUES ('$cname','$cphone','$device','$problem','$cost','$status', NOW())");
  // SMS ya kupokea simu
  $msg = "Habari $cname, tumepokea $device yako kwa matengenezo. Tatizo: $problem. Tutakujulisha ikisharekebishwa. DREAM ELECTRONICS Kariakoo.";
  sendSMS($cphone, $msg);
  $sms_sent_msg = "✅ Repair ime-save! SMS ya kupokea imetumwa kwa $cphone";
}

// --- UPDATE STATUS ---
if(isset($_POST['update_status'])){
  $rid = (int)$_POST['repair_id'];
  $new_status = $conn->real_escape_string($_POST['status']);
  $conn->query("UPDATE repairs SET status='$new_status' WHERE id=$rid");

  // Chukua data ya mteja kwa SMS
  $r = $conn->query("SELECT * FROM repairs WHERE id=$rid")->fetch_assoc();
  if($r){
    $cphone = $r['customer_phone'] ?? $r['phone'] ?? '';
    $cname = $r['customer_name'] ?? 'Mteja';
    $device = $r['device'] ?? $r['product_name'] ?? 'simu yako';
    $cost = $r['cost'] ?? $r['repair_cost'] ?? 0;

    if(!empty($cphone)){
      if($new_status == 'Ready' || $new_status == 'Completed' || $new_status == 'Ready for Pickup'){
        $msg = "Habari $cname, $device yako imerekebishwa! Njoo kuichukua DREAM ELECTRONICS Kariakoo. Gharama: TSh ".number_format($cost).". Asante!";
        sendSMS($cphone, $msg);
        $sms_sent_msg = "✅ Status -> $new_status | 📱 SMS imetumwa kwa $cphone : \"$msg\"";
      }
      if($new_status == 'In Progress'){
        $msg = "Habari $cname, $device yako tunaitengeneza sasa. Tutakujulisha ikisha. DREAM ELECTRONICS.";
        sendSMS($cphone, $msg);
        $sms_sent_msg = "✅ Status -> In Progress | 📱 SMS imetumwa kwa $cphone";
      }
    }
  }
}

$repairs = $conn->query("SELECT * FROM repairs ORDER BY id DESC");
?>
<!DOCTYPE html><html><head><title>Repairs</title><link rel="stylesheet" href="style.css">
<style>.sms-box{background:#e8f5e9;border:2px solid #2e7d32;padding:12px;border-radius:10px;margin:10px 0;font-size:14px}.badge{padding:3px 8px;border-radius:20px;font-size:12px;font-weight:bold}.Pending{background:#fff3cd}.InProgress{background:#cce5ff}.Ready{background:#d4edda}.Completed{background:#d4edda}</style>
</head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><a href="dashboard.php">📊 Dashboard</a><a href="products.php">📱 Products</a><a href="sales.php">💰 Sales</a><a href="customers.php">👥 Customers</a><a href="repairs.php" class="active">🔧 Repairs</a><a href="reports.php">📈 Profit Report</a><a href="logout.php">🚪 Logout</a></div>
<div class="main"><h1>🔧 Repairs + SMS Notification</h1>

<?php if($sms_sent_msg){ echo "<div class='sms-box'>$sms_sent_msg</div>"; } ?>

<form method="POST" style="background:white;padding:20px;border-radius:12px;margin:15px 0;">
<h3>+ New Repair</h3>
<input type="text" name="customer_name" placeholder="Customer Name e.g. Ephraem" required>
<input type="text" name="customer_phone" placeholder="Phone No. e.g. 0650905116" required>
<input type="text" name="device" placeholder="Device e.g. Infinix Hot 40" required>
<input type="text" name="problem" placeholder="Problem e.g. Screen imevunjika" required>
<input type="number" name="cost" placeholder="Repair Cost e.g. 50000" required>
<button type="submit" name="add_repair">Save Repair + Send SMS</button>
</form>

<table><tr><th>ID</th><th>Customer</th><th>Phone</th><th>Device</th><th>Problem</th><th>Cost</th><th>Status</th><th>Change Status</th></tr>
<?php while($r=$repairs->fetch_assoc()){
  $cname = $r['customer_name'] ?? '-';
  $cphone = $r['customer_phone'] ?? $r['phone'] ?? '-';
  $device = $r['device'] ?? $r['product_name'] ?? '-';
  $problem = $r['problem'] ?? $r['issue'] ?? '-';
  $cost = $r['cost'] ?? $r['repair_cost'] ?? 0;
  $status = $r['status'] ?? 'Pending';
  $cls = str_replace(' ','',$status);
  echo "<tr><td>#".$r['id']."</td><td>".$cname."</td><td>".$cphone."</td><td>".$device."</td><td>".$problem."</td><td>TSh ".number_format($cost)."</td><td><span class='badge $cls'>".$status."</span></td>";
  echo "<td><form method='POST' style='margin:0;display:flex;gap:5px;'><input type='hidden' name='repair_id' value='".$r['id']."'>";
  echo "<select name='status' style='margin:0;padding:5px;'><option value='Pending' ".($status=='Pending'?'selected':'').">Pending</option><option value='In Progress' ".($status=='In Progress'?'selected':'').">In Progress</option><option value='Ready' ".($status=='Ready'?'selected':'').">Ready</option><option value='Completed' ".($status=='Completed'?'selected':'').">Completed</option></select>";
  echo "<button type='submit' name='update_status' style='margin:0;padding:5px 10px;'>Update</button></form></td></tr>";
} ?>
</table>

<div style="background:white;padding:15px;border-radius:12px;margin-top:15px;">
<h3>📱 SMS Log (Demo Mode)</h3>
<p style="font-size:12px;color:#666;">SMS zote zilizotumwa zina-save hapa. Kwa SMS kweli, badilisha API key kwenye function ya sendSMS().</p>
<pre style="background:#f5f5f5;padding:10px;border-radius:8px;white-space:pre-wrap;font-size:12px;"><?php echo file_exists('sms_log.txt') ? htmlspecialchars(file_get_contents('sms_log.txt')) : 'Hakuna SMS bado. Ongeza Repair au badilisha Status kuwa Ready.'; ?></pre>
</div>

</div></body></html>