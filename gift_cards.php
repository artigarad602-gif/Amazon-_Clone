<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gift Cards - Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Gift Cards Specific Styles */
        .giftcards-hero {
            background: linear-gradient(135deg, #232f3e, #131921);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .giftcards-hero h1 {
            font-size: 42px;
            margin-bottom: 16px;
            font-weight: 300;
        }

        .giftcards-hero p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 30px;
        }

        .hero-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .hero-action-btn {
            background: #ff9900;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 24px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .hero-action-btn.secondary {
            background: transparent;
            border: 2px solid #ff9900;
        }

        .hero-action-btn:hover {
            background: #e68900;
        }

        .hero-action-btn.secondary:hover {
            background: rgba(255, 153, 0, 0.1);
        }

        .giftcard-categories {
            background: white;
            padding: 50px 0;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .category-card {
            border: 1px solid #e7e7e7;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: #007185;
        }

        .category-image {
            height: 200px;
            background: linear-gradient(45deg, #f3f4f6, #e5e7eb);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            position: relative;
        }

        .category-image i {
            font-size: 64px;
        }

        .category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ff9900;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }

        .category-content {
            padding: 25px;
        }

        .category-content h3 {
            font-size: 20px;
            color: #0F1111;
            margin-bottom: 10px;
            font-weight: 400;
        }

        .category-content p {
            color: #565959;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .category-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .feature-tag {
            background: #f0f2f2;
            color: #565959;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .popular-giftcards {
            background: #f8f8f8;
            padding: 50px 0;
        }

        .giftcards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .giftcard-item {
            background: white;
            border: 1px solid #e7e7e7;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .giftcard-item:hover {
            border-color: #007185;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .giftcard-design {
            width: 200px;
            height: 120px;
            margin: 0 auto 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
            position: relative;
            overflow: hidden;
        }

        .design-1 { background: linear-gradient(135deg, #ff6b6b, #ffa726); }
        .design-2 { background: linear-gradient(135deg, #4ecdc4, #44a08d); }
        .design-3 { background: linear-gradient(135deg, #ff9a9e, #fad0c4); }
        .design-4 { background: linear-gradient(135deg, #a1c4fd, #c2e9fb); }
        .design-5 { background: linear-gradient(135deg, #ffecd2, #fcb69f); }
        .design-6 { background: linear-gradient(135deg, #84fab0, #8fd3f4); }

        .giftcard-logo {
            position: absolute;
            bottom: 10px;
            right: 10px;
            font-size: 12px;
            opacity: 0.8;
        }

        .giftcard-amount {
            font-size: 24px;
            color: #0F1111;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .giftcard-savings {
            color: #067d62;
            font-size: 14px;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .buy-giftcard-btn {
            background: #ff9900;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s ease;
            width: 100%;
        }

        .buy-giftcard-btn:hover {
            background: #e68900;
        }

        .how-to-use {
            background: white;
            padding: 50px 0;
        }

        .usage-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .usage-step {
            text-align: center;
            padding: 30px 20px;
        }

        .step-icon {
            width: 80px;
            height: 80px;
            background: #f0f2f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: #007185;
        }

        .usage-step h4 {
            font-size: 18px;
            color: #0F1111;
            margin-bottom: 10px;
            font-weight: 400;
        }

        .usage-step p {
            color: #565959;
            line-height: 1.5;
        }

        .giftcard-benefits {
            background: #f8f8f8;
            padding: 50px 0;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .benefit-card {
            background: white;
            border: 1px solid #e7e7e7;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
        }

        .benefit-icon {
            font-size: 32px;
            color: #007185;
            margin-bottom: 15px;
        }

        .benefit-card h4 {
            font-size: 18px;
            color: #0F1111;
            margin-bottom: 10px;
            font-weight: 400;
        }

        .benefit-card p {
            color: #565959;
            line-height: 1.5;
        }

        .balance-check {
            background: white;
            padding: 50px 0;
            text-align: center;
        }

        .balance-form {
            max-width: 400px;
            margin: 30px auto 0;
            display: flex;
            gap: 10px;
        }

        .balance-input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #d5d9d9;
            border-radius: 4px;
            font-size: 14px;
        }

        .balance-input:focus {
            outline: none;
            border-color: #007185;
            box-shadow: 0 0 0 3px rgba(0, 113, 133, 0.1);
        }

        .check-balance-btn {
            background: #232f3e;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .check-balance-btn:hover {
            background: #131921;
        }

        .corporate-gifting {
            background: linear-gradient(135deg, #232f3e, #131921);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .corporate-content {
            max-width: 600px;
            margin: 0 auto;
        }

        .corporate-btn {
            background: #ff9900;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 24px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 20px;
        }

        .corporate-btn:hover {
            background: #e68900;
        }

        .giftcard-faq {
            background: #f8f8f8;
            padding: 50px 0;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .faq-item {
            background: white;
            border: 1px solid #e7e7e7;
            border-radius: 8px;
            padding: 25px;
        }

        .faq-item h4 {
            font-size: 16px;
            color: #0F1111;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .faq-item p {
            color: #565959;
            line-height: 1.5;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .giftcards-hero h1 {
                font-size: 32px;
            }
            
            .hero-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .hero-action-btn {
                width: 250px;
            }
            
            .categories-grid,
            .giftcards-grid,
            .usage-steps,
            .benefits-grid,
            .faq-grid {
                grid-template-columns: 1fr;
            }
            
            .balance-form {
                flex-direction: column;
            }
        }
    </style>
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

    <!-- Navigation Bottom -->
    <div class="nav-bottom">
        <div class="nav-all" id="nav-all">
            <img src="./menu_icon.png" width="25px" alt="">
            <p>All</p>
        </div>
        <p><a href="deals.php" style="color: white; text-decoration: none;">Today's Deals</a></p>
        <p><a href="customer_service.php" style="color: white; text-decoration: none;">Customer Service</a></p>
        <p><a href="registry.php" style="color: white; text-decoration: none;">Registry</a></p>
        <p><a href="gift_cards.php" style="color: white; text-decoration: none;">Gift Cards</a></p>
        <p>Sell</p>
    </div>

    <!-- Gift Cards Hero Section -->
    <div class="giftcards-hero">
        <div class="deals-container">
            <h1>Amazon Gift Cards</h1>
            <p>The perfect gift for every occasion. Never expires and millions of items to choose from.</p>
            <div class="hero-actions">
                <button class="hero-action-btn" onclick="buyGiftCard()">
                    <i class="fas fa-gift"></i> Buy a Gift Card
                </button>
                <button class="hero-action-btn secondary" onclick="redeemGiftCard()">
                    <i class="fas fa-credit-card"></i> Redeem a Gift Card
                </button>
                <button class="hero-action-btn secondary" onclick="checkBalance()">
                    <i class="fas fa-wallet"></i> Check Balance
                </button>
            </div>
        </div>
    </div>

    <!-- Gift Card Categories -->
    <div class="giftcard-categories">
        <div class="deals-container">
            <h2 class="section-title">Choose Your Gift Card</h2>
            <div class="categories-grid">
                <div class="category-card" onclick="viewEGiftCards()">
                    <div class="category-image">
                        <i class="fas fa-envelope"></i>
                        <div class="category-badge">Popular</div>
                    </div>
                    <div class="category-content">
                        <h3>eGift Cards</h3>
                        <p>Send instantly via email. Perfect for last-minute gifts and remote celebrations.</p>
                        <div class="category-features">
                            <span class="feature-tag">Instant Delivery</span>
                            <span class="feature-tag">Email or SMS</span>
                            <span class="feature-tag">Custom Amount</span>
                        </div>
                    </div>
                </div>
                
                <div class="category-card" onclick="viewPhysicalCards()">
                    <div class="category-image">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="category-content">
                        <h3>Physical Gift Cards</h3>
                        <p>Beautiful designs shipped for free. Includes gift box and personalized message.</p>
                        <div class="category-features">
                            <span class="feature-tag">Free Shipping</span>
                            <span class="feature-tag">Gift Box</span>
                            <span class="feature-tag">Multiple Designs</span>
                        </div>
                    </div>
                </div>
                
                <div class="category-card" onclick="viewPrintAtHome()">
                    <div class="category-image">
                        <i class="fas fa-print"></i>
                    </div>
                    <div class="category-content">
                        <h3>Print-at-Home</h3>
                        <p>Print your gift card instantly. Great for in-person gift giving and celebrations.</p>
                        <div class="category-features">
                            <span class="feature-tag">Instant Access</span>
                            <span class="feature-tag">No Shipping</span>
                            <span class="feature-tag">Customizable</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Gift Cards -->
    <div class="popular-giftcards">
        <div class="deals-container">
            <h2 class="section-title">Popular Gift Card Amounts</h2>
            <div class="giftcards-grid">
                <div class="giftcard-item" onclick="buyGiftCardAmount(25)">
                    <div class="giftcard-design design-1">
                        $25
                        <div class="giftcard-logo">Amazon</div>
                    </div>
                    <div class="giftcard-amount">$25.00</div>
                    <div class="giftcard-savings">Perfect for small treats</div>
                    <button class="buy-giftcard-btn">Buy Now</button>
                </div>
                
                <div class="giftcard-item" onclick="buyGiftCardAmount(50)">
                    <div class="giftcard-design design-2">
                        $50
                        <div class="giftcard-logo">Amazon</div>
                    </div>
                    <div class="giftcard-amount">$50.00</div>
                    <div class="giftcard-savings">Most popular choice</div>
                    <button class="buy-giftcard-btn">Buy Now</button>
                </div>
                
                <div class="giftcard-item" onclick="buyGiftCardAmount(100)">
                    <div class="giftcard-design design-3">
                        $100
                        <div class="giftcard-logo">Amazon</div>
                    </div>
                    <div class="giftcard-amount">$100.00</div>
                    <div class="giftcard-savings">Great for birthdays</div>
                    <button class="buy-giftcard-btn">Buy Now</button>
                </div>
                
                <div class="giftcard-item" onclick="buyGiftCardAmount(200)">
                    <div class="giftcard-design design-4">
                        $200
                        <div class="giftcard-logo">Amazon</div>
                    </div>
                    <div class="giftcard-amount">$200.00</div>
                    <div class="giftcard-savings">Ideal for holidays</div>
                    <button class="buy-giftcard-btn">Buy Now</button>
                </div>
            </div>
        </div>
    </div>

    <!-- How to Use -->
    <div class="how-to-use">
        <div class="deals-container">
            <h2 class="section-title">How to Use Amazon Gift Cards</h2>
            <div class="usage-steps">
                <div class="usage-step">
                    <div class="step-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h4>Shop on Amazon</h4>
                    <p>Add items to your cart as you normally would</p>
                </div>
                
                <div class="usage-step">
                    <div class="step-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h4>Apply Gift Card</h4>
                    <p>During checkout, apply your gift card balance</p>
                </div>
                
                <div class="usage-step">
                    <div class="step-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h4>Complete Purchase</h4>
                    <p>Pay any remaining balance with your preferred payment method</p>
                </div>
                
                <div class="usage-step">
                    <div class="step-icon">
                        <i class="fas fa-redo"></i>
                    </div>
                    <h4>Use Remaining Balance</h4>
                    <p>Any remaining balance stays in your account for future purchases</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Balance Check -->
    <div class="balance-check">
        <div class="deals-container">
            <h2 class="section-title">Check Your Gift Card Balance</h2>
            <p>Enter your claim code to check your current balance</p>
            <div class="balance-form">
                <input type="text" class="balance-input" id="giftCardCode" placeholder="Enter gift card claim code">
                <button class="check-balance-btn" onclick="checkGiftCardBalance()">Check Balance</button>
            </div>
        </div>
    </div>

    <!-- Benefits -->
    <div class="giftcard-benefits">
        <div class="deals-container">
            <h2 class="section-title">Why Choose Amazon Gift Cards?</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-infinity"></i>
                    </div>
                    <h4>Never Expires</h4>
                    <p>Amazon Gift Cards never expire and have no fees</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h4>Millions of Items</h4>
                    <p>Redeemable across Amazon's vast selection of products</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Safe & Secure</h4>
                    <p>Protected by Amazon's security and fraud protection</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h4>Perfect for Any Occasion</h4>
                    <p>Birthdays, holidays, thank yous, or just because</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Corporate Gifting -->
    <div class="corporate-gifting">
        <div class="deals-container">
            <div class="corporate-content">
                <h2>Corporate Gift Cards</h2>
                <p>Reward employees, thank clients, or incentivize your team with bulk gift card purchases. Volume discounts available.</p>
                <button class="corporate-btn" onclick="learnCorporateGifting()">
                    Learn About Corporate Gifting
                </button>
            </div>
        </div>
    </div>

    <!-- FAQ -->
    <div class="giftcard-faq">
        <div class="deals-container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h4>Do Amazon Gift Cards expire?</h4>
                    <p>No, Amazon Gift Cards never expire and there are no fees associated with them.</p>
                </div>
                
                <div class="faq-item">
                    <h4>Can I use multiple gift cards?</h4>
                    <p>Yes, you can apply multiple gift cards to your account and use them for a single purchase.</p>
                </div>
                
                <div class="faq-item">
                    <h4>How do I redeem a gift card?</h4>
                    <p>Go to "Your Account" → "Gift Cards" and enter your claim code, or apply it during checkout.</p>
                </div>
                
                <div class="faq-item">
                    <h4>Can I return a gift card?</h4>
                    <p>Gift cards are non-refundable once purchased, except where required by law.</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <img src="./amazon_logo.png" width="100" alt="">
        <p>@ 1996-2024, Amazon.com, Inc. or its affiliates</p>
    </footer>

    <script src="script.js"></script>
    <script>
        // Gift Cards JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Gift Cards page loaded');
        });

        // Main actions
        function buyGiftCard() {
            alert('Starting Gift Card purchase...\nYou will be able to choose the type, design, and amount.');
        }

        function redeemGiftCard() {
            const code = prompt('Enter your gift card claim code:');
            if (code) {
                alert(`Redeeming gift card with code: ${code}\nThe balance will be added to your Amazon account.`);
            }
        }

        function checkBalance() {
            document.getElementById('giftCardCode').focus();
        }

        // Category actions
        function viewEGiftCards() {
            alert('Showing eGift Cards...\nInstant delivery via email with customizable designs and messages.');
        }

        function viewPhysicalCards() {
            alert('Showing Physical Gift Cards...\nBeautiful designs with free shipping and gift packaging.');
        }

        function viewPrintAtHome() {
            alert('Showing Print-at-Home Gift Cards...\nPrint instantly with customizable templates.');
        }

        // Buy specific amounts
        function buyGiftCardAmount(amount) {
            alert(`Buying $${amount} Gift Card...\nYou can choose the design and delivery method.`);
        }

        // Check balance function
        function checkGiftCardBalance() {
            const code = document.getElementById('giftCardCode').value.trim();
            if (!code) {
                alert('Please enter a gift card claim code.');
                return;
            }
            
            // Simulate balance check
            const balances = {
                'ABC123': '$50.00',
                'DEF456': '$25.00', 
                'GHI789': '$100.00',
                'JKL012': '$0.00'
            };
            
            const balance = balances[code] || '$0.00';
            alert(`Gift Card Balance: ${balance}\nClaim Code: ${code}`);
        }

        // Corporate gifting
        function learnCorporateGifting() {
            alert('Opening Corporate Gifting information...\nLearn about bulk purchases, volume discounts, and customization options for businesses.');
        }

        // Add to account
        function addGiftCardToAccount() {
            alert('Adding gift card to your account...\nThe balance will be available for all your Amazon purchases.');
        }
    </script>
</body>
</html>