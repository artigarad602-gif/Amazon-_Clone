<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
    <!-- ADD THIS LINE -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <h3>United Kingdom</h3>
            </div>
        </div>
       
        <!-- Enhanced Search Section -->
        <div class="nav-search">
            <div class="nav-search-gategory">
                <p>All</p>
                <img src="./dropdown_icon.png" height="12" alt="">
            </div>
            <input type="text" class="nav-search-input" id="searchBox" placeholder="Search Amazon">
            <button onclick="searchProduct()">🔍</button>
            <!--<div class="search-results" id="search-results"></div> -->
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

        <!-- Admin Dashboard Link -->
        <?php if (isset($_SESSION['admin_id'])): ?>
            <div class="nav-text">
                <p>Admin</p>
                <h1><a href="admin_dashboard.php">Dashboard</a></h1>
            </div>
        <?php endif; ?>

        <div class="nav-text">
            <p>Return</p>
            <h1>& Orders</h1>
        </div>
        <a href="cart.php" class="nav-cart">
            <img src="./cart_icon.png" width="35px" alt="">
            <h4>Cart</h4>
        </a>
    </nav>

    <!-- Responsive Sidebar -->
    <div class="sidebar-overlay" id="sidebar-overlay"></div>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>Hello, 
                <?php 
                if (isset($_SESSION['user_name'])) {
                    echo htmlspecialchars($_SESSION['user_name']);
                } else {
                    echo "Guest";
                }
                ?>
            </h3>
            <button class="sidebar-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fas fa-shopping-cart"></i> Your Orders</a></li>
            <li><a href="#"><i class="fas fa-heart"></i> Your Wish List</a></li>
            <li><a href="#"><i class="fas fa-user"></i> Your Account</a></li>
            <li><a href="#"><i class="fas fa-mobile-alt"></i> Electronics</a></li>
            <li><a href="#"><i class="fas fa-book"></i> Books</a></li>
            <li><a href="#"><i class="fas fa-tshirt"></i> Fashion</a></li>
            <li><a href="#"><i class="fas fa-utensils"></i> Home & Kitchen</a></li>
            <li><a href="#"><i class="fas fa-laptop"></i> Computers</a></li>
            <li><a href="#"><i class="fas fa-tools"></i> DIY & Tools</a></li>
            <?php if (isset($_SESSION['admin_id'])): ?>
                <li><a href="admin_dashboard.php"><i class="fas fa-cog"></i> Admin Dashboard</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Your existing navigation bottom and content remains the same -->
    <div class="nav-bottom">
    <div class="nav-all" id="nav-all">
        <img src="./menu_icon.png" width="25px" alt="">
        <p>All</p>
    </div>
     <p><a href="deals.php" style="color: white; text-decoration: none;">Today's Deals</a></p>
    <p><a href="customer_service.php" style="color: white; text-decoration: none;">Customer Service</a></p>
    <p><a href="registry.php" style="color: white; text-decoration: none;">Registry</a></p>
    <p><a href="gift_cards.php" style="color: white; text-decoration: none;">Gift Cards</a></p>
    <p><a href="sell.php" style="color: white; text-decoration: none;">Sell</a></p>
</div>

    <!-- Your existing page content -->
    <div class="header-slider">
        <a href="#" class="control_prev">&#129144</a>
        <a href="#" class="control_next">&#129146</a>
        <ul>
            <img src="./header1.jpg" class="header-img" alt=""> 
            <img src="./header2.jpg" class="header-img" alt=""> 
            <img src="./header3.jpg" class="header-img" alt=""> 
            <img src="./header4.jpg" class="header-img" alt=""> 
            <img src="./header5.jpg" class="header-img" alt=""> 
            <img src="./header6.jpg" class="header-img" alt=""> 
        </ul>
    </div>

   <div class="box-row header-box">
        <div class="box-col">
            <h3>Free International Returns</h3>
            <img src="./box1-1.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Lunar New Year</h3>
            <img src="./box1-2.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Toy Under $25</h3>
            <img src="./box1-3.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Deals in PCs</h3>
            <img src="./box1-4.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        </div>
        <div class="box-row ">
        <div class="box-col">
            <h3>Grooming Products</h3>
            <img src="./box2-1.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Latest Devices</h3>
            <img src="./box2-2.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Pets Food</h3>
            <img src="./box2-3.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Fashion Mart</h3>
            <img src="./box2-4.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
     </div>

        <div class="products-slider">
            <h2> Best Sellers In Sports & Outdoors</h2>
            <div class="products">
                <a href="product.php">
                <img src="./product_img.jpg" alt="">
            </a>
                <img src="./product1-1.jpg" alt="">
                <img src="./product1-2.jpg" alt="">
                <img src="./product1-3.jpg" alt="">
                <img src="./product1-4.jpg" alt="">
                <img src="./product1-5.jpg" alt="">
                <img src="./product1-6.jpg" alt="">
                <img src="./product1-7.jpg" alt="">
                <img src="./product1-8.jpg" alt="">
                <img src="./product1-9.jpg" alt="">
                <img src="./product1-10.jpg" alt="">
            </div>
        </div>

        <div class="box-row ">
        <div class="box-col">
            <h3>Stationery</h3>
            <img src="./box3-1.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Laptop For Study</h3>
            <img src="./box3-2.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Office Chairs</h3>
            <img src="./box3-3.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Gaming Monitor</h3>
            <img src="./box3-4.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
     </div>

 <div class="products-slider-with-price">
    <h2>Deals Under $25</h2>
    <div class="products">
        <div class="product-card">
            <div class="product-img-container">
          
    <img src="./product2-1.jpg" alt="">

            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="1">
                <input type="hidden" name="product_name" value="Product 1">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-1.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-2.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="2">
                <input type="hidden" name="product_name" value="Product 2">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-2.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-3.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="3">
                <input type="hidden" name="product_name" value="Product 3">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-3.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-4.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="4">
                <input type="hidden" name="product_name" value="Product 4">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-4.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-5.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="5">
                <input type="hidden" name="product_name" value="Product 5">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-5.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-6.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="6">
                <input type="hidden" name="product_name" value="Product 6">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-6.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-7.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="7">
                <input type="hidden" name="product_name" value="Product 7">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-7.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-8.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="8">
                <input type="hidden" name="product_name" value="Product 8">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-8.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-9.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="9">
                <input type="hidden" name="product_name" value="Product 9">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-9.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-10.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="10">
                <input type="hidden" name="product_name" value="Product 10">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-10.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
        <div class="product-card">
            <div class="product-img-container">
                <img src="./product2-11.jpg" alt="">
            </div>
            <div class="product-offer">
                <p>27% off</p> <span>Deal</span>
            </div>
            <p class="product-price">$<span>14.49</span>List Price:$19.95</p>
            <h4>This product is the best for you</h4>
            <!-- ADD TO CART FORM -->
            <form action="add_to_cart.php" method="POST" class="add-to-cart-form" onsubmit="addToCart(event)">
                <input type="hidden" name="product_id" value="11">
                <input type="hidden" name="product_name" value="Product 11">
                <input type="hidden" name="product_price" value="14.49">
                <input type="hidden" name="product_image" value="./product2-11.jpg">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
    </div>
</div>
    <div class="products-slider">
            <h2> Best Sellers In Sports & Outdoors</h2>
            <div class="products">
                <img src="./product1-1.jpg" alt="">
                <img src="./product1-2.jpg" alt="">
                <img src="./product1-3.jpg" alt="">
                <img src="./product1-4.jpg" alt="">
                <img src="./product1-5.jpg" alt="">
                <img src="./product1-6.jpg" alt="">
                <img src="./product1-7.jpg" alt="">
                <img src="./product1-8.jpg" alt="">
                <img src="./product1-9.jpg" alt="">
                <img src="./product1-10.jpg" alt="">
            </div>
        </div>
        <div class="box-row ">
        <div class="box-col">
            <h3>Stationery</h3>
            <img src="./box2-1.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Laptop For Study</h3>
            <img src="./box2-2.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Office Chairs</h3>
            <img src="./box2-3.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
        <div class="box-col">
            <h3>Gaming Monitor</h3>
            <img src="./box3-4.jpg" alt="">
            <a href="/">Shop More</a>
        </div>
     </div>
    <footer>
        <img src="./amazon_logo.png" width="100" alt="">
        <p>@ 1996-2024, Amazon.com, Inc. or its affiliates</p>
    </footer>

    <script src="script.js"></script>

      
    
            </body>
</html>