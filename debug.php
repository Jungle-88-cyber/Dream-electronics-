<?php include 'config.php';
$r = $conn->query("SELECT * FROM customers LIMIT 1");
$row = $r->fetch_assoc();
echo "<h2>Your REAL customers columns:</h2>";
echo "<pre>";
print_r(array_keys($row));
print_r($row);
echo "</pre>";
?>