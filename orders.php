<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders
$stmt = $pdo->prepare("
    SELECT o.*, 
           COUNT(oi.id) as item_count,
           SUM(oi.quantity) as total_quantity
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    WHERE o.user_id = ? 
    GROUP BY o.id 
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Orders - Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .orders-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        
        .order-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .order-info h3 {
            margin: 0 0 5px 0;
            color: #0F1111;
        }
        
        .order-info p {
            margin: 2px 0;
            color: #565959;
            font-size: 14px;
        }
        
        .order-total {
            font-size: 18px;
            font-weight: bold;
            color: #B12704;
        }
        
        .order-items {
            margin-top: 15px;
        }
        
        .order-item {
            display: flex;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-details h4 {
            margin: 0 0 5px 0;
            color: #007185;
        }
        
        .item-price {
            color: #B12704;
            font-weight: bold;
        }
        
        .no-orders {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-processing {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-completed {
            background: #d1edff;
            color: #004085;
        }
        
        .status-shipped {
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>
    <!-- Include your navigation from product.php -->
   <nav>
    <a href="index.php">
        <img src="./amazon_logo.png" width="100" alt="">
    </a>
    <div class="nav-country">
        <img src="./location_icon.png" height="20" alt="">
        <div>
            <p>Deliver to</p>
            <h1>United Kingdom</h1>
        </div>
    </div>
    <div class="nav-search">
        <div class="nav-search-category">
            <p>All</p>
            <img src="./dropdown_icon.png" height="12" alt="">
        </div>
        <input type="text" class="nav-search-input" placeholder="Search Amazon">
        <img src="./search_icon.png" class="nav-search-icon" alt="">
    </div>
    
    <div class="nav-text" id="account-section">
        <?php if (isset($_SESSION['user_id'])): ?>
            <p>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
            <h1><a href="logout.php">Logout</a></h1>
        <?php else: ?>
            <p>Hello, Guest</p>
            <h1><a href="login.php">Sign in</a> | <a href="register.php">Register</a></h1>
        <?php endif; ?>
    </div>

    <!-- Make "Orders" clickable -->
    <a href="orders.php" style="text-decoration: none; color: white;">
        <div class="nav-text">
            <p>Return</p>
            <h1>& Orders</h1>
        </div>
    </a>

    <a href="cart.php" class="nav-cart">
        <img src="./cart_icon.png" width="35px" alt="">
        <h4>Cart</h4>
    </a>
</nav>
    <div class="orders-container">
        <h1>Your Orders</h1>
        
        <?php if (empty($orders)): ?>
            <div class="no-orders">
                <h2>You haven't placed any orders yet</h2>
                <p>Start shopping to see your orders here.</p>
                <a href="index.php" class="btn" style="display: inline-block; margin-top: 15px;">Start Shopping</a>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): 
                // Fetch order items for this order
                $items_stmt = $pdo->prepare("
                    SELECT oi.*, p.name, p.image 
                    FROM order_items oi 
                    JOIN product p ON oi.product_id = p.id 
                    WHERE oi.order_id = ?
                ");
                $items_stmt->execute([$order['id']]);
                $order_items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Decode shipping address
                $shipping_address = json_decode($order['shipping_address'], true);
            ?>
            
            <div class="order-card">
                <div class="order-header">
                    <div class="order-info">
                        <h3>Order #<?php echo $order['id']; ?></h3>
                        <p>Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                        <p>Total: <span class="order-total">$<?php echo number_format($order['total_price'], 2); ?></span></p>
                        <p>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </p>
                    </div>
                 <div class="order-shipping">
    <p><strong>Shipped to:</strong></p>
    <p><?php echo htmlspecialchars($shipping_address['full_name']); ?></p>
    <p><?php echo htmlspecialchars($shipping_address['address']); ?></p>
    <p><?php echo htmlspecialchars($shipping_address['city']); ?></p>
</div>
                </div>
                
                <div class="order-items">
                    <?php foreach ($order_items as $item): ?>
                    <div class="order-item">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="item-details">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                            <p class="item-price">$<?php echo number_format($item['price'], 2); ?> each</p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>