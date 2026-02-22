<?php
session_start();
require_once 'db.php';

echo "<h1>ORDER PROCESSING PAGE</h1>";

// Check if we received form data
if (!empty($_POST)) {
    echo "<p style='color: green;'>✅ FORM DATA RECEIVED!</p>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Get user ID
    $user_id = $_SESSION['user_id'] ?? 0;
    
    if ($user_id) {
        try {
            // Create order in database
            $stmt = $pdo->prepare("
                INSERT INTO orders (user_id, total_price, shipping_address, payment_method, status) 
                VALUES (?, ?, ?, ?, 'processing')
            ");
            
            $total_price = 100.00; // You can calculate this properly
            $shipping_address = json_encode([
                'full_name' => $_POST['full_name'],
                'address' => $_POST['address_line1'],
                'city' => $_POST['city']
            ]);
            
            $stmt->execute([
                $user_id,
                $total_price,
                $shipping_address,
                $_POST['payment_method']
            ]);
            
            $order_id = $pdo->lastInsertId();
            
            echo "<p style='color: green; font-size: 24px;'>🎉 ORDER #$order_id CREATED SUCCESSFULLY!</p>";
            
            // Redirect to success page after 2 seconds
            header("Refresh: 2; url=order_success.php?order_id=" . $order_id);
            
        } catch (Exception $e) {
            echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color: red;'>User not logged in</p>";
    }
} else {
    echo "<p style='color: red;'>❌ NO FORM DATA RECEIVED</p>";
    echo "<p>The form is not submitting properly.</p>";
}

echo '<br><a href="checkout.php" style="padding: 10px; background: #FFD814; text-decoration: none;">Back to Checkout</a>';
?>