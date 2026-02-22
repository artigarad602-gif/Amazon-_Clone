<?php
session_start();
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Page - Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="product.css">
</head>
<body>
    <?php
// Display success/error messages
if (isset($_SESSION['success'])) {
    echo '<div style="background: #d4edda; color: #155724; padding: 15px; text-align: center; border: 1px solid #c3e6cb; border-radius: 4px; margin: 10px;">';
    echo $_SESSION['success'];
    echo '</div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; text-align: center; border: 1px solid #f5c6cb; border-radius: 4px; margin: 10px;">';
    echo $_SESSION['error'];
    echo '</div>';
    unset($_SESSION['error']);
}
?>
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
            <div class="nav-search-gategory">
                <p>All</p>
                <img src="./dropdown_icon.png" height="12" alt="">
            </div>
            <input type="text" class="nav-search-input" placeholder="Search Amazon">
            <img src="./search_icon.png" class="nav-search-icon" alt="">
        </div>
        <div class="nav-language">
            <img src="./us_flag.png" width="25px" alt="">
            <p>EN</p>
            <img src="./dropdown_icon.png" width="8px" alt="">
        </div>
        
        <!-- Login-aware account section -->
        <div class="nav-text" id="account-section">
            <?php if (isset($_SESSION['user_id'])): ?>
                <p>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                <h1><a href="logout.php">Logout</a></h1>
            <?php else: ?>
                <p>Hello, Guest</p>
                <h1><a href="login.php">Sign in</a> | <a href="register.php">Register</a></h1>
            <?php endif; ?>
        </div>

       <a href="orders.php" class="nav-text" style="text-decoration: none; color: white;">
    <p>Return</p>
    <h1>& Orders</h1>
</a>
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

    <?php
    // Get product ID from URL
    $product_id = $_GET['id'] ?? 1;
    
    // Fetch product from database
    $stmt = $pdo->prepare("SELECT * FROM product WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        echo "<div class='error-message'>Product not found!</div>";
        exit;
    }
    ?>

    <p class="breadcrum">Video Games > PC > Accessories > Headset</p>

    <div class="product-display">
        <div class="product-d-image">
            <div class="product-icons">
                <img src="<?php echo $product['image']; ?>" alt="" width="60">
                <img src="<?php echo $product['image']; ?>" alt="" width="60">
                <img src="<?php echo $product['image']; ?>" alt="" width="60">
                <img src="<?php echo $product['image']; ?>" alt="" width="60">
                <img src="<?php echo $product['image']; ?>" alt="" width="60">
            </div>
            <div class="product-main-image">
                <img src="<?php echo $product['image']; ?>" alt="" width="400">
            </div>
        </div>

        <div class="product-d-details">
            <p class="product-title">
                <?php echo htmlspecialchars($product['name']); ?>
            </p>
            <p class="brand-store">Visit the <?php echo explode(' ', $product['name'])[0]; ?> Store</p>

            <div class="product-rating">
                <div>
                    <div>4.3 <img src="./rating_img.png" alt="" height="20px"></div> 
                    <p>104,185 ratings | Search this page</p>
                </div>
                <p><span>#1 Best Seller</span> in PC Game Headsets</p>
                <h5>10k+ bought in past month</h5>
                <hr>
            </div>

            <div class="product-d-price">
                <div>
                    <p>-35%</p>
                    <h1>$<span><?php echo $product['price']; ?></span></h1>
                </div>
                <h5>List Price: <span>$<?php echo number_format($product['price'] * 1.35, 2); ?></span></h5>
                <p>Get <b>Fast Free Shipping</b> with <span>Amazon Prime</span></p>
                <p><span>Free Returns</span></p>
                <p><span>Join Prime to buy this item $<?php echo number_format($product['price'] * 0.9, 2); ?></span></p>
                <p>Available at lower price from <span>other sellers</span></p>
            </div>

      

            <div class="product-info">
                <p><b>Brand</b></p> <p><?php echo explode(' ', $product['name'])[0]; ?></p>
                <p><b>Model Name</b></p> <p>G9000</p>
                <p><b>Color</b></p> <p>Blue</p>
                <p><b>Form Factor</b></p> <p>Over Ear</p>
                <p><b>Connectivity Technology</b></p> <p>Wired</p>
            </div>

            <hr>
            <div class="product-description">
                <h1>About this item</h1>
                <ul>
                    <li>Multi-Platform Compatible ...</li>
                    <li>Surrounding Stereo Subwoofer ...</li>
                    <li>Noise Isolating Microphone ...</li>
                    <li>Great Humanized Design ...</li>
                    <li>Effortlessly Volume Control ...</li>
                </ul>
            </div>
        </div>

        <div class="product-d-purchase">
            <div class="title">
                <h3>Buy new:</h3> <img src="./circle_icon.png" alt="" width="20px">
            </div>
            <h1 class="price">$<span><?php echo $product['price']; ?></span></h1>
            <div class="gap">
                <p>Get <b>Fast Free Shipping</b> with <span>Amazon Prime</span></p>
                <p><span>Free Returns</span></p>
            </div>
            <div class="gap">
                <p><span>FREE delivery</span><b>Saturday,</b></p>
                <p><b>January 27</b> on orders shipped by Amazon over $35</p>
            </div>
            <div class="gap">
                <p>Or fastest delivery <b>Tomorrow</b>, <b>January 23</b>. Order 
                within <span>10 hrs 56 mins</span></p>
            </div>

            <div class="delivery-location">
                <img src="location_icon_dark.png" alt="" width="20px">
                <p><span>Deliver to New York</span></p>
            </div>

            <h2 class="product-stock">In Stock</h2>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="product_name" value="<?php echo $product['name']; ?>">
                <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                <input type="hidden" name="product_image" value="<?php echo $product['image']; ?>">
                
                <select name="quantity" class="product-quantity">
                    <option value="1">Quantity: 1</option>
                    <option value="2">Quantity: 2</option>
                    <option value="3">Quantity: 3</option>
                </select>

                <button type="submit" class="btn">Add to Cart</button>
            </form>
            
           <!-- In product.php, replace the current Buy Now button with this -->
<form action="checkout.php" method="POST" class="buy-now-form">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
    <input type="hidden" name="quantity" value="1" id="buy-now-quantity">
    <button type="submit" class="btn product-buy">Buy Now</button>
</form>

            <div class="product-seller-info">
                <p>Ships From</p> <p><span>Amazon</span></p>
                <p>Sold by</p> <p><span><?php echo explode(' ', $product['name'])[0]; ?> Inc.</span></p>
                <p>Returns</p> <p><span>Eligible for Return, Refund or Replacement within 30 days</span></p>
                <p>Payment</p> <p><span>Secure Transaction</span></p>
            </div>

            <hr>
            <button class="product-add-list">Add To List</button>
        </div>
    </div>

    <footer class="product-footer">
        <img src="./amazon_logo.png" width="100" alt="">
        <p>@ 1996-2024, Amazon.com, Inc. or its affiliates</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>