<?php
// place_order.php

// Database connection
$host = 'localhost';
$db   = 'final1';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
    exit;
}

// Get POST data
$name          = $_POST['name'] ?? '';
$phone         = $_POST['phone'] ?? '';
$address       = $_POST['address'] ?? '';
$item_ordered  = $_POST['item_ordered'] ?? '';
$payment_type  = $_POST['payment_type'] ?? '';

// Convert to numbers
$unit_price    = isset($_POST['unit_price']) ? (float)$_POST['unit_price'] : 0;
$quantity      = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
$total         = $unit_price * $quantity;

$order_date = date('Y-m-d H:i:s');
$payment_status = ($payment_type === 'Online') ? 'not yet' : 'done';

// Insert order into database
$stmt = $pdo->prepare("INSERT INTO customer_order 
(name, address, phone, item_ordered, total, order_date, payment_type, payment_status, action)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$name, $address, $phone, $item_ordered, $total, $order_date, $payment_type, $payment_status, '']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Confirmation</title>
<style>
body { font-family: Arial, sans-serif; background:#f2f2f2; padding:20px; }
.container { max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#28a745; margin-bottom:20px; }
p { font-size:16px; margin:8px 0; }
.back-btn { display:block; width:100%; text-align:center; margin-top:20px; padding:10px; background:#333; color:white; border:none; border-radius:5px; font-size:16px; cursor:pointer;}
.back-btn:hover { background:#555; }
</style>
</head>
<body>
<div class="container">
<h2>Order Placed Successfully!</h2>

<p><strong>Product:</strong> <?php echo htmlspecialchars($item_ordered); ?></p>
<p><strong>Quantity:</strong> <?php echo $quantity; ?></p>
<p><strong>Unit Price:</strong> $<?php echo number_format($unit_price, 2); ?></p>
<p><strong>Total:</strong> $<?php echo number_format($total,2); ?></p>
<p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
<p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
<p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
<p><strong>Ordered at:</strong> <?php echo $order_date; ?></p>
<p><strong>Payment Type:</strong> <?php echo $payment_type; ?></p>
<p><strong>Payment Status:</strong> <?php echo $payment_status; ?></p>

<button class="back-btn" onclick="history.back()">← Back</button>
</div>
</body>
</html>
