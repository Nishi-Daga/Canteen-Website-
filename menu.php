<?php
// Start the session to manage the cart
session_start();

// You can write PHP code here in future for database connection.
// For now, this file only displays the menu.
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu - Canteen System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            max-width: 1200px;
            margin: 0 auto 20px;
        }

        .view-cart-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }
        .view-cart-btn:hover {
            background: #0056b3;
        }

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .item-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        .item-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .item-card h3 {
            margin: 5px 0;
            color: #333;
        }

        .item-card p {
            font-size: 1.2em;
            color: #28a745;
            font-weight: bold;
            margin-bottom: 10px;
        }

        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 5px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
            font-weight: bold;
        }

        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<div class="header-bar">
    <h1>Canteen Menu</h1>
    <a href="cart.php" class="view-cart-btn">View Cart</a>
</div>

<div class="menu-container">

    <?php
    // Static items — you can later pull these from database
    $items = [
        ["Tea", 10, "tea.jpg"],
        ["Coffee", 20, "coffee.jpg"],
        ["Pizza", 80, "pizza.jpg"],
        ["Burger", 50, "burger.jpg"],
        ["Pasta", 60, "pasta.jpg"],
        ["Poha", 25, "poha.jpg"],
        ["Momos", 40, "momos.jpg"],
        ["Maggie", 30, "maggie.jpg"],
        ["Noodles", 50, "noodles.jpg"],
        ["Bread Pakoda", 20, "bread-pakoda.jpg"],
        ["French Fries", 40, "fries.jpg"],
        ["Manchurian", 60, "Manchurian.jpg"],
        ["Fried Rice", 60, "fried-rice.jpg"]
    ];

    // Display items using loop
    foreach ($items as $item) {
        $name = htmlspecialchars($item[0]);
        $price = htmlspecialchars($item[1]);
        $image = htmlspecialchars($item[2]);

        echo '
        <div class="item-card">
            <!-- Form to handle adding item to cart. It posts to cart.php -->
            <form action="cart.php" method="POST">
                <img src="images/' . $image . '" alt="' . $name . '">
                <h3>' . $name . '</h3>
                <p>₹' . $price . '</p>

                <!-- Hidden inputs to pass item details -->
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="item_name" value="' . $name . '">
                <input type="hidden" name="item_price" value="' . $price . '">

                <button type="submit">Add to Cart</button>
            </form>
        </div>
        ';
    }
    ?>

</div>

</body>
</html>