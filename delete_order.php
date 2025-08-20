<?php
// delete_order.php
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

// Delete the order
$stmt = $pdo->prepare("DELETE FROM customer_order WHERE id=?");
$stmt->execute([$id]);

header("Location: order_list.php");
exit;
?>
