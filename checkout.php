<?php
session_start();

// Check if cart is empty before proceeding
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$cartItems = $_SESSION['cart'];
$totalPrice = 0;
foreach ($cartItems as $item) {
    $totalPrice += ($item['price'] * $item['quantity']);
}

// Handle form submission for checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- SIMULATED ORDER PROCESSING ---
    
    // 1. Get user details from form (e.g., student ID, pickup time/note)
    $studentID = isset($_POST['student_id']) ? htmlspecialchars(trim($_POST['student_id'])) : 'N/A';
    $pickupNote = isset($_POST['pickup_note']) ? htmlspecialchars(trim($_POST['pickup_note'])) : 'No special note.';
    $paymentMethod = isset($_POST['payment_method']) ? htmlspecialchars($_POST['payment_method']) : 'Cash on Pickup';
    
    // 2. (In a real system, you would integrate a payment gateway here and save the order to a database.)
    
    // 3. Store final order details in session for confirmation page
    $_SESSION['order_details'] = [
        'items' => $cartItems,
        'total' => $totalPrice,
        'student_id' => $studentID,
        'pickup_note' => $pickupNote,
        'payment_method' => $paymentMethod,
        'order_id' => 'CAN' . time() // Simple, temporary order ID
    ];
    
    // 4. Clear the cart after placing the order
    $_SESSION['cart'] = [];
    
    // 5. Redirect to the confirmation page
    header('Location: confirmation.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Canteen System</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .checkout-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 600px; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        .order-summary { border: 1px solid #ddd; padding: 15px; border-radius: 5px; margin-bottom: 20px; background: #e9ecef; }
        .order-summary p { margin: 5px 0; }
        .total-amount { font-size: 1.5em; color: #dc3545; font-weight: bold; text-align: center; margin-top: 10px; }
        
        label { display: block; margin-top: 15px; font-weight: bold; color: #555; }
        input[type="text"], textarea, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        
        .submit-btn { background: #28a745; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-size: 1.1em; font-weight: bold; transition: background 0.3s; width: 100%; margin-top: 20px; }
        .submit-btn:hover { background: #1e7e34; }
    </style>
</head>
<body>

<div class="checkout-container">
    <h1>Final Checkout 💰</h1>

    <div class="order-summary">
        <h2>Order Summary</h2>
        <p>Items: *<?php echo count($cartItems); ?>* unique items</p>
        <div class="total-amount">
            Total Payable: *₹<?php echo htmlspecialchars(number_format($totalPrice, 2)); ?>*
        </div>
    </div>

    <form method="POST" action="checkout.php">
        
        <label for="student_id">Student Name / Contact Number:</label>
        <input type="text" id="student_id" name="student_id" required>

        <label for="payment_method">Payment Method:</label>
        <select id="payment_method" name="payment_method" required>
            <option value="Cash on Pickup">Cash on Pickup</option>
            <option value="UPI (Simulated)">UPI (Simulated)</option>
            <option value="Card (Simulated)">Card (Simulated)</option>
        </select>
        <p style="font-size: 0.9em; color: #888; margin-top: 5px;">*Note: Payment is simulated for this demonstration.</p>

        <label for="pickup_note">Special Note for Canteen Staff (e.g., allergies, quick pickup time):</label>
        <textarea id="pickup_note" name="pickup_note" rows="3"></textarea>

        <button type="submit" class="submit-btn">Place Order & Pay (or Cash on Pickup)</button>
    </form>
</div>

</body>
</html>