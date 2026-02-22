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
   <div class="nav-search">
        <div class="nav-search-gategory">
            <p>All</p>
            <img src="./dropdown_icon.png" height="12" alt="">
        </div>
        <input type="text" class="nav-search-input" id="searchBox" placeholder="Search Amazon">
        <button onclick="searchProduct()">🔍</button>
    </div>
    <div class="nav-language">
        <img src="./us_flag.png" width="25px" alt="">
        <p>EN</p>
        <img src="./dropdown_icon.png" width="8px" alt="">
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

    <div class="nav-text">
        <p>Return</p>
        <h1>& Orders</h1>
    </div>
    <a href="cart.php" class="nav-cart">
        <img src="./cart_icon.png" width="35px" alt="">
        <h4>Cart <span id="cart-count">0</span></h4>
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