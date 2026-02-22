<?php
// remove_from_cart.php
session_start();
require_once 'auth.php';
require_once 'db.php';
require_login();

if (isset($_GET['id'])) {
    $cart_id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $user_id]);
}

header('Location: cart.php');
exit;
?>