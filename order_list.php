<?php
// order_list.php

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
    die("Database connection failed: ".$e->getMessage());
}

// Fetch all orders
$stmt = $pdo->query("SELECT * FROM customer_order ORDER BY id DESC");
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Orders</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f2f2f2; }
h2 { text-align: center; margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; }
th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
th { background: #333; color: #fff; }
tr:hover { background: #f1f1f1; }
.btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; margin-right: 5px; color: #fff; }
.edit { background: #28a745; }
.delete { background: #dc3545; }
.back { background: #333; margin-bottom: 20px; display: inline-block; }
</style>
</head>
<body>

<a href="indext.php" class="btn back">← Back to Home</a>
<h2>Customer Orders</h2>

<?php if(count($orders) > 0): ?>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Item Ordered</th>
        <th>Total ($)</th>
        <th>Order Date</th>
        <th>Payment Type</th>
        <th>Payment Status</th>
        <th>Action</th>
    </tr>
    <?php foreach($orders as $order): ?>
    <tr>
        <td><?php echo $order['id']; ?></td>
        <td><?php echo htmlspecialchars($order['name']); ?></td>
        <td><?php echo htmlspecialchars($order['phone']); ?></td>
        <td><?php echo htmlspecialchars($order['address']); ?></td>
        <td><?php echo htmlspecialchars($order['item_ordered']); ?></td>
        <td><?php echo number_format($order['total'], 2); ?></td>
        <td><?php echo $order['order_date']; ?></td>
        <td><?php echo $order['payment_type']; ?></td>
        <td><?php echo $order['payment_status']; ?></td>
        <td>
            <a href="edit_order.php?id=<?php echo $order['id']; ?>" class="btn edit">Edit</a>
            <a href="delete_order.php?id=<?php echo $order['id']; ?>" class="btn delete" onclick="return confirm('Are you sure you want to delete this order?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
<p>No orders found.</p>
<?php endif; ?>

</body>
</html>


