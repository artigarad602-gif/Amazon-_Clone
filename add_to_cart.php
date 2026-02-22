<?php
session_start();
require_once 'db.php';
require_once 'auth.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please login to add items to cart';
    header("Location: product.php?id=" . $_POST['product_id']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $quantity = $_POST['quantity'] ?? 1;

    // Check if product already exists in cart
    $check_sql = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $pdo->prepare($check_sql);
    $stmt->execute([$user_id, $product_id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Update quantity
        $update_sql = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
        $stmt = $pdo->prepare($update_sql);
        $result = $stmt->execute([$quantity, $user_id, $product_id]);
    } else {
        // Insert new item
        $insert_sql = "INSERT INTO cart (user_id, product_id, product_name, product_price, product_image, quantity) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($insert_sql);
        $result = $stmt->execute([$user_id, $product_id, $product_name, $product_price, $product_image, $quantity]);
    }
    
    if ($result) {
        $_SESSION['success'] = 'Product added to cart successfully!';
    } else {
        $_SESSION['error'] = 'Error adding product to cart';
    }
    
    // Redirect back to product page
    header("Location: product.php?id=" . $product_id);
    exit;
}
?>