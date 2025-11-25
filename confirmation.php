<?php
session_start();

// Check if order details exist in the session
if (!isset($_SESSION['order_details'])) {
    // If no order details, redirect them back to the menu or cart
    header('Location: menu.php'); 
    exit;
}

$orderDetails = $_SESSION['order_details'];

// Clear the order details from session after displaying
unset($_SESSION['order_details']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmed - Canteen System</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .confirmation-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 700px; text-align: center; }
        h1 { color: #28a745; margin-bottom: 10px; }
        h2 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 30px; }
        .success-icon { font-size: 5em; color: #28a745; margin-bottom: 20px; }
        
        .detail-box { text-align: left; background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .detail-box p { margin: 5px 0; }
        .detail-box strong { color: #007bff; }
        .total-final { font-size: 1.5em; color: #dc3545; font-weight: bold; margin: 20px 0; }
        
        .item-list { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .item-list th, .item-list td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .item-list th { background-color: #e9ecef; }

        .menu-btn { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold; transition: background 0.3s; margin-top: 20px; }
        .menu-btn:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="confirmation-container">
    <div class="success-icon">🎉</div>
    <h1>Order Successfully Placed!</h1>
    <p>Your order is being prepared. Please head to the counter for pickup.</p>
    
    <div class="detail-box">
        <p>Your Order ID: *<?php echo htmlspecialchars($orderDetails['order_id']); ?>*</p>
        <p>Order Placed By: *<?php echo htmlspecialchars($orderDetails['student_id']); ?>*</p>
        <p>Payment Method: *<?php echo htmlspecialchars($orderDetails['payment_method']); ?>*</p>
    </div>

    <h2>Order Breakdown</h2>
    <table class="item-list">
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Price (₹)</th>
                <th>Subtotal (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderDetails['items'] as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                    <td><?php echo htmlspecialchars(number_format($item['price'], 2)); ?></td>
                    <td><?php echo htmlspecialchars(number_format($item['price'] * $item['quantity'], 2)); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="total-final">
        Grand Total: *₹<?php echo htmlspecialchars(number_format($orderDetails['total'], 2)); ?>*
    </div>
    
    <p>Special Notes: <?php echo htmlspecialchars($orderDetails['pickup_note']); ?></p>

    <a href="menu.php" class="menu-btn">Back to Menu</a>
</div>

</body>
</html>