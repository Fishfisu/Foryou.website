<?php
// edit_order.php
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
    die("Database connection failed: " . $e->getMessage());
}

$id = $_GET['id'] ?? null;

if(!$id) {
    die("Order ID is missing.");
}

// Fetch order
$stmt = $pdo->prepare("SELECT * FROM customer_order WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if(!$order) {
    die("Order not found.");
}

// Handle update
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $item_ordered = $_POST['item_ordered'];
    $total = $_POST['total'];
    $payment_type = $_POST['payment_type'];
    $payment_status = $_POST['payment_status'];

    $stmt = $pdo->prepare("UPDATE customer_order SET name=?, phone=?, address=?, item_ordered=?, total=?, payment_type=?, payment_status=? WHERE id=?");
    $stmt->execute([$name, $phone, $address, $item_ordered, $total, $payment_type, $payment_status, $id]);

    header("Location: order_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Order</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; background:#f2f2f2; }
.container { max-width: 500px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.1);}
input, select { width: 100%; padding: 8px; margin: 10px 0; }
button { padding: 10px 15px; background: #28a745; color:white; border:none; border-radius:5px; cursor:pointer;}
button:hover { background: #218838; }
.back { background: #333; margin-bottom:10px; display:inline-block;}
</style>
</head>
<body>
<a href="order_list.php" class="back">← Back to Orders</a>
<div class="container">
<h2>Edit Order #<?php echo $order['id']; ?></h2>
<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($order['name']); ?>" required>
    
    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($order['phone']); ?>" required>
    
    <label>Address:</label>
    <input type="text" name="address" value="<?php echo htmlspecialchars($order['address']); ?>" required>
    
    <label>Item Ordered:</label>
    <input type="text" name="item_ordered" value="<?php echo htmlspecialchars($order['item_ordered']); ?>" required>
    
    <label>Total ($):</label>
    <input type="number" step="0.01" name="total" value="<?php echo $order['total']; ?>" required>
    
    <label>Payment Type:</label>
    <select name="payment_type">
        <option value="Cash" <?php echo $order['payment_type']=='Cash'?'selected':''; ?>>Cash</option>
        <option value="Online" <?php echo $order['payment_type']=='Online'?'selected':''; ?>>Online</option>
    </select>

    <label>Payment Status:</label>
    <select name="payment_status">
        <option value="done" <?php echo $order['payment_status']=='done'?'selected':''; ?>>Done</option>
        <option value="not yet" <?php echo $order['payment_status']=='not yet'?'selected':''; ?>>Not Yet</option>
    </select>

    <button type="submit">Update Order</button>
</form>
</div>
</body>
</html>
