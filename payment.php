<?php
session_start();
require_once 'db.php';
require_once 'auth.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get cart items for the user
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Redirect to cart if cart is empty
if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}

// Calculate total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['product_price'] * $item['quantity'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process payment here (this is where you'd integrate with payment gateway)
    
    // For demo purposes, we'll just create an order
    $order_total = $total;
    $payment_method = $_POST['created_at'];
    $card_number = substr($_POST['card_number'], -4); // Store only last 4 digits
    $expiry_date = $_POST['expiry_date'];
    $card_holder = $_POST['card_holder'];
    $cvv = $_POST['cvv']; // In real application, never store CVV
    
    // Create order
    $order_sql = "INSERT INTO orders (user_id, total_price,created_at,id) VALUES (?, ?, ?,?)";
    $stmt = $pdo->prepare($order_sql);
    $stmt->execute([$user_id, $order_total, $payment_method]);
    $order_id = $pdo->lastInsertId();
    
    // Move cart items to order items
    foreach ($cart_items as $item) {
        $order_item_sql = "INSERT INTO order_items (order_id, product_id,id,price, quantity) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($order_item_sql);
        $stmt->execute([$order_id, $item['product_id'], $item['product_name'], $item['product_price'], $item['quantity']]);
    }
    
    // Clear cart
    $clear_cart_sql = "DELETE FROM cart WHERE user_id = ?";
    $stmt = $pdo->prepare($clear_cart_sql);
    $stmt->execute([$user_id]);
    
    // Redirect to success page
    header("Location: order_success.php?order_id=" . $order_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="payment.css">
</head>
<body>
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
        
        <div class="nav-text" id="account-section">
            <?php if (isset($_SESSION['user_id'])): ?>
                <p>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                <h1><a href="logout.php">Logout</a></h1>
            <?php else: ?>
                <p>Hello, Guest</p>
                <h1><a href="login.php">Sign in</a> | <a href="register.php">Register</a></h1>
            <?php endif; ?>
        </div>

        <a href="cart.php" class="nav-cart">
            <img src="./cart_icon.png" width="35px" alt="">
            <h4>Cart</h4>
        </a>
    </nav>

    <div class="nav-bottom">
        <div>
            <img src="./menu_icon.png" width="25px" alt="">
            <p>All</p>
        </div>
        <p>Today's Deals</p>
        <p>Customer Service</p>
        <p>Registry</p>
        <p>Gift Cards</p>
        <p>Sell</p>
    </div>

    <div class="payment-container">
        <div class="payment-main">
            <h1>Checkout</h1>
            
            <div class="payment-section">
                <h2>1. Shipping Address</h2>
                <div class="address-box">
                    <p><strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></p>
                    <p>123 Main Street</p>
                    <p>London, UK 12345</p>
                    <p>United Kingdom</p>
                    <p>Phone: +44 1234 567890</p>
                    <a href="#" class="change-link">Change</a>
                </div>
            </div>

            <div class="payment-section">
                <h2>2. Payment Method</h2>
                <form method="POST" id="payment-form">
                    <div class="payment-methods">
                        <label class="payment-method">
                            <input type="radio" name="payment_method" value="credit_card" checked>
                            <span>Credit/Debit Card</span>
                        </label>
                        <label class="payment-method">
                            <input type="radio" name="payment_method" value="paypal">
                            <span>PayPal</span>
                        </label>
                        <label class="payment-method">
                            <input type="radio" name="payment_method" value="amazon_pay">
                            <span>Amazon Pay</span>
                        </label>
                    </div>

                    <div class="card-details" id="card-details">
                        <div class="form-group">
                            <label for="card_number">Card Number</label>
                            <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="card_holder">Name on Card</label>
                            <input type="text" id="card_holder" name="card_holder" placeholder="John Doe" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry_date">Expiry Date</label>
                                <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY" maxlength="5" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="payment-section">
                <h2>3. Review items and shipping</h2>
                <div class="order-summary">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <img src="<?php echo $item['product_image']; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" width="60">
                        <div class="item-details">
                            <p class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></p>
                            <p class="item-price">$<?php echo $item['product_price']; ?> x <?php echo $item['quantity']; ?></p>
                        </div>
                        <div class="item-total">
                            $<?php echo number_format($item['product_price'] * $item['quantity'], 2); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="payment-sidebar">
            <div class="order-summary-box">
                <button type="submit" form="payment-form" class="place-order-btn">Place your order</button>
                
                <div class="order-total">
                    <p>Order Total: <span>$<?php echo number_format($total, 2); ?></span></p>
                    <p class="shipping-note">By placing your order, you agree to Amazon's privacy notice and conditions of use.</p>
                </div>
                
                <hr>
                
                <h3>Order Summary</h3>
                <div class="order-breakdown">
                    <p>Items: <span>$<?php echo number_format($total, 2); ?></span></p>
                    <p>Shipping & handling: <span>$0.00</span></p>
                    <p>Total before tax: <span>$<?php echo number_format($total, 2); ?></span></p>
                    <p>Estimated tax: <span>$<?php echo number_format($total * 0.1, 2); ?></span></p>
                    <hr>
                    <p class="order-total">Order Total: <span>$<?php echo number_format($total * 1.1, 2); ?></span></p>
                </div>
            </div>
        </div>
    </div>

    <footer class="product-footer">
        <img src="./amazon_logo.png" width="100" alt="">
        <p>@ 1996-2024, Amazon.com, Inc. or its affiliates</p>
    </footer>

    <script src="payment.js"></script>
</body>
</html>