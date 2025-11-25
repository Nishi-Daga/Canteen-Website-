<?php
// Start the session to manage the cart
session_start();

// --- 1. CART HANDLING LOGIC ---

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle incoming form submissions (Add to Cart from menu.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $itemName = trim($_POST['item_name']);
    $itemPrice = (float)$_POST['item_price'];

    if (!empty($itemName) && $itemPrice > 0) {
        // Check if the item already exists in the cart to increment quantity
        $found = false;
        foreach ($_SESSION['cart'] as $key => &$cartItem) {
            if ($cartItem['name'] === $itemName) {
                $cartItem['quantity'] += 1;
                $found = true;
                break;
            }
        }
        unset($cartItem); // Break the reference for safety

        // If not found, add a new item with quantity 1
        if (!$found) {
            $_SESSION['cart'][] = [
                'name' => $itemName,
                'price' => $itemPrice,
                'quantity' => 1
            ];
        }
    }
    // Redirect to prevent form resubmission on refresh (PRG pattern: Post-Redirect-Get)
    header('Location: cart.php');
    exit;
}

// Handle clearing the cart via a GET request
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    $_SESSION['cart'] = []; // Empty the cart array
    header('Location: cart.php'); // Redirect to self
    exit;
}

// --- 2. DISPLAY LOGIC SETUP ---

$cartItems = $_SESSION['cart'];
$totalPrice = 0;
foreach ($cartItems as $item) {
    $totalPrice += ($item['price'] * $item['quantity']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - Canteen System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .cart-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 800px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .cart-table th, .cart-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .cart-table th {
            background-color: #f8f8f8;
            color: #555;
            font-weight: bold;
        }

        .total-row td {
            font-weight: bold;
            background-color: #e9ecef;
            font-size: 1.2em;
            color: #28a745;
        }

        .empty-cart-message {
            text-align: center;
            padding: 50px;
            color: #6c757d;
            font-size: 1.1em;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .back-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }
        .back-btn:hover {
            background: #0056b3;
        }

        .clear-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }
        .clear-btn:hover {
            background: #c82333;
        }
        
        .proceed-btn {
            background: #28a745; /* Green color for checkout */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
            margin-left: auto; /* Push it to the right */
        }
        .proceed-btn:hover {
            background: #1e7e34;
        }
    </style>
</head>
<body>

<div class="cart-container">
    <h1>Your Orders </h1>

    <?php if (empty($cartItems)): ?>
        <div class="empty-cart-message">
            Your cart is currently empty.
        </div>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price (₹)</th>
                    <th>Quantity</th>
                    <th>Subtotal (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo htmlspecialchars(number_format($item['price'], 2)); ?></td>
                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td><?php echo htmlspecialchars(number_format($item['price'] * $item['quantity'], 2)); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="3" style="text-align: right;">Total Amount:</td>
                    <td>₹<?php echo htmlspecialchars(number_format($totalPrice, 2)); ?></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="actions">
        <a href="menu.php" class="back-btn">← Add Items </a>
        
        <div style="display: flex; gap: 10px;">
            <?php if (!empty($cartItems)): ?>
                <a href="cart.php?action=clear" class="clear-btn">Clear Cart</a>
                <a href="checkout.php" class="proceed-btn">Proceed to Checkout →</a>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>