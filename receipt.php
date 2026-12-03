<?php include 'config.php'; check_login();
$id = (int)($_GET['id'] ?? 0);
$s = $conn->query("SELECT * FROM sales WHERE id=$id")->fetch_assoc();
if(!$s){ die("<h2 style='font-family:Arial;text-align:center;margin-top:100px;'>Receipt not found<br><a href='sales.php'>Rudi Sales</a></h2>"); }
$pr = $conn->query("SELECT * FROM products WHERE id=".$s['product_id'])->fetch_assoc();
$pname = $pr['product_name'] ?? $pr['name'] ?? $pr['title'] ?? 'Product';
$pay = $s['payment_method'] ?? 'Cash';
$phone = $s['pay_phone'] ?? '';
$code = $s['pay_code'] ?? '';
$date = $s['sale_date'] ?? date('Y-m-d H:i:s');
$qty = $s['quantity']; $total = $s['total_amount'];
$unit = $qty > 0 ? $total / $qty : 0;
?>
<!DOCTYPE html><html><head><title>Receipt #<?php echo $id; ?></title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<style>
body{font-family:Arial;background:#f0f0f0;margin:0;padding:20px}
.receipt{background:white;max-width:520px;margin:0 auto;padding:30px;border:1px solid #ddd}
.center{text-align:center} h1{margin:0;font-size:24px} h2{margin:5px 0 0;font-size:18px}
.sub{font-size:13px;color:#333} hr{border:none;border-top:1px dashed #999;margin:15px 0}
table{width:100%;border-collapse:collapse} th{border-bottom:2px solid #000;text-align:left;padding:8px 5px;font-size:13px}
td{padding:8px 5px;font-size:14px;border-bottom:1px solid #eee} .right{text-align:right}
.paid{background:#e8f5e9;padding:12px;border-radius:8px;text-align:center;color:#2e7d32;font-weight:bold;margin:12px 0;font-size:16px}
.btn{padding:12px 20px;border:none;border-radius:8px;cursor:pointer;font-size:14px;margin:5px}
.btn-green{background:#2e7d32;color:white} .btn-black{background:#111;color:white} .btn-blue{background:#0033A0;color:white}
.no-print{margin-top:20px;text-align:center}
</style>
</head><body>
<div class="receipt" id="receipt-area">
<div class="center"><h1>DREAM ELECTRONICS</h1><p class="sub">Kariakoo Branch - Dar es Salaam<br>Tel: 0650905116 | 0783594117 | dream@gmail.com</p><h2>SALES RECEIPT</h2><p style="margin:0;font-size:13px;">Risiti ya Mauzo</p></div><hr>
<table style="font-size:14px;"><tr><td><b>Receipt No:</b></td><td class="right"><b>#<?php echo $id; ?></b></td></tr><tr><td><b>Date:</b></td><td class="right"><?php echo $date; ?></td></tr><tr><td><b>Customer:</b></td><td class="right"><?php echo $phone ? $phone : 'Walk-in Customer'; ?></td></tr></table><hr>
<table><tr><th>ITEM / BIDHAA</th><th style="text-align:center;">QTY</th><th class="right">PRICE</th><th class="right">TOTAL</th></tr><tr><td><?php echo $pname; ?></td><td style="text-align:center;"><?php echo $qty; ?></td><td class="right"><?php echo number_format($unit); ?></td><td class="right"><?php echo number_format($total); ?></td></tr></table><hr>
<table style="font-size:15px;"><tr><td><b>TOTAL / JUMLA:</b></td><td class="right"><b>TSh <?php echo number_format($total); ?></b></td></tr><tr><td><b>Payment Method:</b></td><td class="right"><?php echo $pay; ?></td></tr></table>
<?php if(in_array($pay, ['M-Pesa','Mixx by Yas','Airtel Money','HaloPesa'])){ ?><div class="paid">✅ <?php echo strtoupper($pay); ?> PAID</div><table style="font-size:14px;"><tr><td><b>Phone:</b></td><td class="right"><?php echo $phone; ?></td></tr><tr><td><b>Transaction Code:</b></td><td class="right"><b><?php echo $code; ?></b></td></tr></table><?php } else { ?><div class="paid">✅ CASH PAID</div><?php } ?>
<hr><div class="center"><p style="font-size:13px;">Asante kwa kununua!<br>Warranty: 1 Year<br><br>................................<br>Signature / Sahihi</p></div>
</div>
<div class="no-print">
<button class="btn btn-green" onclick="downloadPDF()">⬇️ Download Receipt (PDF)</button>
<button class="btn btn-blue" onclick="downloadHTML()">⬇️ Download kama File (Bila Internet)</button>
<button class="btn btn-black" onclick="window.print()">🖨️ Print Receipt</button>
<br><br><a href="sales.php">← Back to Sales</a>
</div>
<script>
function downloadPDF(){
  if(typeof html2pdf === 'undefined'){
    alert('Internet inahitajika kwa PDF. Tumia button ya pili - Download kama File. Itadownload sasa.');
    downloadHTML(); return;
  }
  var element = document.getElementById('receipt-area');
  var opt = { margin: 10, filename: 'DREAM-Receipt-<?php echo $id; ?>.pdf', image: { type: 'jpeg', quality: 0.98 }, html2canvas: { scale: 2 }, jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } };
  html2pdf().set(opt).from(element).save().then(function(){ alert('Ime-download! Angalia kwenye Downloads folder: DREAM-Receipt-<?php echo $id; ?>.pdf'); });
}
function downloadHTML(){
  var content = document.getElementById('receipt-area').outerHTML;
  var full = "<html><head><title>Receipt #<?php echo $id; ?></title><style>body{font-family:Arial;padding:20px} table{width:100%;border-collapse:collapse} th{border-bottom:2px solid #000;text-align:left;padding:8px} td{padding:8px;border-bottom:1px solid #eee} .right{text-align:right} .center{text-align:center} .paid{background:#e8f5e9;padding:12px;text-align:center;color:#2e7d32;font-weight:bold}</style></head><body>" + content + "</body></html>";
  var blob = new Blob([full], {type:'text/html'});
  var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'DREAM-Receipt-<?php echo $id; ?>.html'; a.click();
  alert('Ime-download! Fungua faili kwenye Downloads - itaonekana kama risiti kabisa.');
}
</script>
</body></html>