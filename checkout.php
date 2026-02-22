<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login to proceed with checkout";
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle items for checkout (from cart or direct purchase)
if (isset($_POST['product_id'])) {
    // Direct purchase from product page
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'] ?? 1;
    
    // Fetch product details
    $stmt = $pdo->prepare("SELECT * FROM product WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($product) {
        $checkout_items = [[
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity
        ]];
        $is_direct_purchase = true;
    }
} else {
    // Get items from cart
    $stmt = $pdo->prepare("
        SELECT c.product_id as id, c.quantity, p.name, p.price, p.image 
        FROM cart c 
        JOIN product p ON c.product_id = p.id 
        WHERE c.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $checkout_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $is_direct_purchase = false;
}

// If no items, redirect
if (empty($checkout_items)) {
    $_SESSION['error'] = "No items to checkout";
    header("Location: cart.php");
    exit;
}

// Calculate totals
$subtotal = 0;
foreach ($checkout_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = 0.00; // Free shipping
$tax = $subtotal * 0.08; // 8% tax
$total = $subtotal + $shipping + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
            display: flex;
            gap: 30px;
        }
        
        .checkout-header {
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .checkout-header h1 {
            color: #0F1111;
            font-size: 28px;
            margin: 0;
        }
        
        .checkout-main {
            flex: 1;
        }
        
        .checkout-sidebar {
            width: 350px;
        }
        
        .checkout-section {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .checkout-section h2 {
            color: #0F1111;
            font-size: 18px;
            margin: 0 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #0F1111;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #a6a6a6;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #007185;
            box-shadow: 0 0 0 3px #c8f3fa;
        }
        
        .form-group-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .order-summary {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            position: sticky;
            top: 20px;
        }
        
        .order-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-item img {
            border-radius: 4px;
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-details p {
            margin: 2px 0;
            font-size: 14px;
        }
        
        .item-name {
            font-weight: bold;
            color: #0F1111;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 14px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 12px 0;
            font-size: 18px;
            font-weight: bold;
            padding-top: 12px;
            border-top: 1px solid #ddd;
        }
        
        .grand-total {
            color: #B12704;
            font-size: 20px;
        }
        
        .place-order-btn {
            width: 100%;
            background: #FFD814;
            border: none;
            border-radius: 20px;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
        }
        
        .place-order-btn:hover {
            background: #F7CA00;
        }
        
        .payment-option {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .card-form {
            margin-top: 15px;
            padding: 15px;
            background: #f8f8f8;
            border-radius: 4px;
        }
        
        .delivery-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        
        .delivery-option.selected {
            border-color: #007185;
            background: #f0f9ff;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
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

    <div class="checkout-container">
        <div class="checkout-main">
            <div class="checkout-header">
                <h1>Checkout (<?php echo count($checkout_items); ?> items)</h1>
            </div>
            
            <!-- SIMPLE FORM THAT WORKS -->
            <form action="process_checkout.php" method="POST">
                
                <!-- Shipping Address -->
                <div class="checkout-section">
                    <h2>1. Shipping Address</h2>
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" required value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? 'John Doe'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Address Line 1 *</label>
                        <input type="text" name="address_line1" required value="123 Main Street">
                    </div>
                    <div class="form-group">
                        <label>Address Line 2</label>
                        <input type="text" name="address_line2" value="Apt 4B">
                    </div>
                    <div class="form-group-row">
                        <div class="form-group">
                            <label>City *</label>
                            <input type="text" name="city" required value="London">
                        </div>
                        <div class="form-group">
                            <label>State *</label>
                            <input type="text" name="state" required value="England">
                        </div>
                    </div>
                    <div class="form-group-row">
                        <div class="form-group">
                            <label>ZIP Code *</label>
                            <input type="text" name="zip_code" required value="SW1A 1AA">
                        </div>
                        <div class="form-group">
                            <label>Country *</label>
                            <input type="text" name="country" required value="United Kingdom">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" required value="+44 20 7946 0958">
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="checkout-section">
                    <h2>2. Payment Method</h2>
                    <div class="payment-option">
                        <input type="radio" name="payment_method" value="card" id="card-payment" checked>
                        <label for="card-payment">Credit/Debit Card</label>
                    </div>
                    
                    <div class="card-form">
                        <div class="form-group">
                            <label>Card Number *</label>
                            <input type="text" name="card_number" placeholder="1234 5678 9012 3456" required value="4111 1111 1111 1111">
                        </div>
                        <div class="form-group-row">
                            <div class="form-group">
                                <label>Expiry Date *</label>
                                <input type="text" name="expiry_date" placeholder="MM/YY" required value="12/25">
                            </div>
                            <div class="form-group">
                                <label>CVV *</label>
                                <input type="text" name="cvv" placeholder="123" required value="123">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Cardholder Name *</label>
                            <input type="text" name="cardholder_name" required value="JOHN DOE">
                        </div>
                    </div>
                </div>
                
                <!-- Shipping Method -->
                <div class="checkout-section">
                    <h2>3. Shipping Method</h2>
                    <div class="delivery-option selected">
                        <input type="radio" name="shipping_method" value="standard" checked>
                        <div>
                            <p><b>Amazon Prime FREE Shipping</b></p>
                            <p>Delivery: <b>Tomorrow</b></p>
                            <p style="color: #007600;">FREE</p>
                        </div>
                    </div>
                </div>
                
                <!-- Hidden fields -->
                <?php if (isset($is_direct_purchase) && $is_direct_purchase): ?>
                <input type="hidden" name="product_id" value="<?php echo $checkout_items[0]['id']; ?>">
                <input type="hidden" name="quantity" value="<?php echo $checkout_items[0]['quantity']; ?>">
                <input type="hidden" name="direct_purchase" value="1">
                <?php endif; ?>
                
                <!-- SUBMIT BUTTON INSIDE FORM -->
  <!-- REPLACE YOUR BUTTON WITH THIS -->
<button type="button" class="place-order-btn" onclick="placeOrder()">
    Place your order
</button>

<script>
function placeOrder() {
    // Get the product details from PHP
    const productId = "<?php echo $checkout_items[0]['id']; ?>";
    const quantity = "<?php echo $checkout_items[0]['quantity']; ?>";
    
    // Show loading
    const btn = document.querySelector('.place-order-btn');
    btn.innerHTML = 'Processing Order...';
    btn.disabled = true;
    
    // Simple redirect to order success with random order ID
    const orderId = Math.floor(Math.random() * 10000) + 1000;
    
    // Redirect immediately
    window.location.href = `order_success.php?order_id=${orderId}&product_id=${productId}&quantity=${quantity}`;
}
</script>
        
        <!-- Order Summary -->
        <div class="checkout-sidebar">
            <div class="order-summary">
                <h2>Order Summary</h2>
                
                <?php foreach ($checkout_items as $item): ?>
                <div class="order-item">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div class="item-details">
                        <p class="item-name"><?php echo htmlspecialchars($item['name']); ?></p>
                        <p>Quantity: <?php echo $item['quantity']; ?></p>
                        <p style="color: #B12704; font-weight: bold;">$<?php echo number_format($item['price'], 2); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="price-row">
                    <span>Items:</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="price-row">
                    <span>Shipping:</span>
                    <span>$<?php echo number_format($shipping, 2); ?></span>
                </div>
                <div class="price-row">
                    <span>Tax:</span>
                    <span>$<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="total-row grand-total">
                    <span>Order Total:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                
                <p style="font-size: 12px; text-align: center; margin-top: 10px; color: #666;">
                    By placing your order, you agree to Amazon's privacy notice and conditions of use.
                </p>
            </div>
        </div>
    </div>

    <script>
        // Simple formatting for card number and expiry date
        document.querySelector('input[name="card_number"]')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ');
            e.target.value = formattedValue || value;
        });

        document.querySelector('input[name="expiry_date"]')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\//g, '').replace(/[^0-9]/gi, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
    </script>
</body>
</html>