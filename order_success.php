<?php
session_start();
$order_id = $_GET['order_id'] ?? 'Unknown';
$product_id = $_GET['product_id'] ?? '';
$quantity = $_GET['quantity'] ?? '';

// If you want to save to database, you can do it here
if ($product_id && isset($_SESSION['user_id'])) {
    require_once 'db.php';
    
    try {
        $user_id = $_SESSION['user_id'];
        
        // Get product price
        $stmt = $pdo->prepare("SELECT price FROM product WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if ($product) {
            $total_price = $product['price'] * $quantity;
            
            // Save to orders table
            $order_stmt = $pdo->prepare("
                INSERT INTO orders (user_id, total_price, shipping_address, payment_method, status) 
                VALUES (?, ?, ?, ?, 'completed')
            ");
            
            $shipping_address = json_encode([
                'full_name' => 'Customer',
                'address' => 'Shipping address',
                'city' => 'City'
            ]);
            
            $order_stmt->execute([
                $user_id,
                $total_price,
                $shipping_address,
                'card'
            ]);
            
            $real_order_id = $pdo->lastInsertId();
            
            // Save to order_items table
            $item_stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES (?, ?, ?, ?)
            ");
            $item_stmt->execute([
                $real_order_id,
                $product_id,
                $quantity,
                $product['price']
            ]);
            
            // Use the real order ID instead of random one
            $order_id = $real_order_id;
        }
    } catch (Exception $e) {
        // If database fails, continue with random order ID
        error_log("Order save error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
            text-align: center;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success-icon {
            font-size: 80px;
            color: #007600;
            margin-bottom: 20px;
        }
        .btn {
            background: #FFD814;
            color: #0F1111;
            padding: 12px 24px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin: 10px;
        }
        .btn:hover {
            background: #F7CA00;
        }
    </style>
</head>
<body>
    <!-- Simple Navigation -->
    <nav style="background: #232f3e; padding: 10px 20px;">
        <a href="index.php">
            <img src="./amazon_logo.png" width="100" alt="Amazon">
        </a>
    </nav>

    <div class="success-container">
        <div class="success-icon">✓</div>
        <h1>Order Placed Successfully!</h1>
        <p>Thank you for your purchase. Your order has been confirmed.</p>
        <p><strong>Order ID:</strong> #<?php echo htmlspecialchars($order_id); ?></p>
        <p>You will receive an email confirmation shortly.</p>
        
        <div style="margin-top: 30px;">
            <a href="index.php" class="btn">Continue Shopping</a>
            <a href="orders.php" class="btn">View Your Orders</a>
        </div>
    </div>
</body>
</html>