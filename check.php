<?php include 'config.php';
echo "<h2>Sales Table Columns:</h2>";
$r = $conn->query("SHOW COLUMNS FROM sales");
while($row=$r->fetch_assoc()){ echo $row['Field']." - ".$row['Type']."<br>"; }
echo "<hr><h2>Test Insert:</h2>";
$conn->query("INSERT INTO sales (product_id, quantity, total_amount, payment_method) VALUES (1,1,1000,'Cash')");
echo "Error: ".$conn->error."<br>Insert ID: ".$conn->insert_id;
?>