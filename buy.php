<?php
// buy.php

// Get product info from URL
$product = $_GET['product'] ?? '';
$unit_price = $_GET['price'] ?? 0;

if (!$product || !$unit_price) {
    echo "Invalid product selected.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buy <?php echo htmlspecialchars($product); ?></title>
<style>
body { font-family: Arial, sans-serif; background:#f2f2f2; padding:20px; }
.container { max-width:500px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#333; margin-bottom:20px; }
label { display:block; margin:10px 0 5px; }
input, select { width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; }
button { margin-top:15px; background:#28a745; color:white; border:none; padding:10px; width:100%; border-radius:4px; font-size:16px; cursor:pointer; }
button:hover { background:#218838; }
.back-btn { background:#555; margin-top:10px; }
.back-btn:hover { background:#333; }
#qr-container { display:none; text-align:center; margin-top:15px; }
#qr-container img { width:200px; height:200px; }
</style>
</head>
<body>
<div class="container">
<h2>Buy "<?php echo htmlspecialchars($product); ?>"</h2>
<p><strong>Unit Price:</strong> $<?php echo number_format($unit_price, 2); ?></p>

<form action="place_order.php" method="post">
    <input type="hidden" name="item_ordered" value="<?php echo htmlspecialchars($product); ?>">
    <input type="hidden" name="unit_price" value="<?php echo $unit_price; ?>">

    <label for="quantity">Quantity:</label>
    <input type="number" id="quantity" name="quantity" min="1" value="1" required>

    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="phone">Phone:</label>
    <input type="tel" id="phone" name="phone" required pattern="[0-9+\-\s]{7,}">

    <label for="address">Address:</label>
    <input type="text" id="address" name="address" required>

    <label for="payment_type">Payment Type:</label>
    <select id="payment_type" name="payment_type" required onchange="showQRCode()">
        <option value="">-- Select Payment Method --</option>
        <option value="Cash">Cash on Delivery</option>
        <option value="Online">Online Payment</option>
    </select>

    <div id="qr-container">
        <p>Scan QR to Pay:</p>
        <img src="..\6 + 7 project\img\aba.jpg" alt="QR Code">
    </div>

    <button type="submit">Place Order</button>
</form>

<!-- Back button -->
<button class="back-btn" onclick="history.back()">← Back</button>
</div>

<script>
function showQRCode() {
    const paymentType = document.getElementById('payment_type').value;
    const qrContainer = document.getElementById('qr-container');

    if (paymentType === 'Online') {
        qrContainer.style.display = 'block';
    } else {
        qrContainer.style.display = 'none';
    }
}
</script>
</body>
</html>
