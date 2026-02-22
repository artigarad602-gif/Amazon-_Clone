<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Service - Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Customer Service Specific Styles */
        .cs-hero {
            background: linear-gradient(135deg, #232f3e, #131921);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .cs-hero h1 {
            font-size: 42px;
            margin-bottom: 16px;
            font-weight: 300;
        }

        .cs-hero p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-help {
            max-width: 600px;
            margin: 30px auto 0;
            position: relative;
        }

        .search-help input {
            width: 100%;
            padding: 16px 50px 16px 20px;
            border: none;
            border-radius: 24px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .search-help input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-help button {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: #ff9900;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: white;
            cursor: pointer;
        }

        .quick-help {
            background: white;
            padding: 50px 0;
        }

        .help-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .help-card {
            background: #f8f8f8;
            border: 1px solid #e7e7e7;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .help-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: #007185;
        }

        .help-icon {
            font-size: 48px;
            color: #007185;
            margin-bottom: 20px;
        }

        .help-card h3 {
            font-size: 20px;
            color: #0F1111;
            margin-bottom: 12px;
            font-weight: 400;
        }

        .help-card p {
            color: #565959;
            line-height: 1.5;
        }

        .contact-options {
            background: #f8f8f8;
            padding: 50px 0;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .contact-card {
            background: white;
            border: 1px solid #e7e7e7;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
        }

        .contact-icon {
            font-size: 32px;
            color: #007185;
            margin-bottom: 15px;
        }

        .contact-card h4 {
            font-size: 18px;
            color: #0F1111;
            margin-bottom: 10px;
            font-weight: 400;
        }

        .contact-card p {
            color: #565959;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .contact-btn {
            background: #ff9900;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .contact-btn:hover {
            background: #e68900;
        }

        .popular-topics {
            background: white;
            padding: 50px 0;
        }

        .topics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .topic-card {
            border: 1px solid #e7e7e7;
            border-radius: 8px;
            padding: 25px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .topic-card:hover {
            border-color: #007185;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .topic-card h4 {
            font-size: 16px;
            color: #007185;
            margin-bottom: 10px;
            font-weight: 400;
        }

        .topic-card p {
            color: #565959;
            font-size: 14px;
            line-height: 1.4;
        }

        .help-section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 24px;
            color: #0F1111;
            margin-bottom: 20px;
            font-weight: 400;
            border-bottom: 2px solid #ff9900;
            padding-bottom: 10px;
        }

        .faq-item {
            border-bottom: 1px solid #e7e7e7;
            padding: 20px 0;
        }

        .faq-question {
            font-size: 16px;
            color: #0F1111;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 500;
        }

        .faq-answer {
            color: #565959;
            margin-top: 10px;
            line-height: 1.5;
            display: none;
        }

        .faq-item.active .faq-answer {
            display: block;
        }

        .self-service {
            background: #f8f8f8;
            padding: 50px 0;
        }

        @media (max-width: 768px) {
            .cs-hero h1 {
                font-size: 32px;
            }
            
            .cs-hero p {
                font-size: 16px;
            }
            
            .help-grid,
            .contact-grid,
            .topics-grid {
                grid-template-columns: 1fr;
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
        <p>Registry</p>
        <p>Gift Cards</p>
        <p>Sell</p>
    </div>

    <!-- Customer Service Hero Section -->
    <div class="cs-hero">
        <div class="deals-container">
            <h1>Hello, how can we help you?</h1>
            <p>Get quick answers to your questions, manage your account, track orders, and more.</p>
            
            <div class="search-help">
                <input type="text" placeholder="Search help topics...">
                <button><i class="fas fa-search"></i></button>
            </div>
        </div>
    </div>

    <!-- Quick Help Section -->
    <div class="quick-help">
        <div class="deals-container">
            <h2 class="section-title">Quick Help</h2>
            <div class="help-grid">
                <div class="help-card" onclick="showHelp('track-order')">
                    <div class="help-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3>Track Your Package</h3>
                    <p>Check the status of your recent orders and track packages</p>
                </div>
                
                <div class="help-card" onclick="showHelp('returns')">
                    <div class="help-icon">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                    <h3>Returns & Refunds</h3>
                    <p>Return or exchange items and check refund status</p>
                </div>
                
                <div class="help-card" onclick="showHelp('account')">
                    <div class="help-icon">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <h3>Manage Account</h3>
                    <p>Update payment methods, addresses, and login settings</p>
                </div>
                
                <div class="help-card" onclick="showHelp('digital')">
                    <div class="help-icon">
                        <i class="fas fa-tablet-alt"></i>
                    </div>
                    <h3>Digital Services</h3>
                    <p>Get help with Prime Video, Kindle, Music, and Apps</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Options -->
    <div class="contact-options">
        <div class="deals-container">
            <h2 class="section-title">Contact Us</h2>
            <div class="contact-grid">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h4>Phone Support</h4>
                    <p>24/7 customer service</p>
                    <button class="contact-btn" onclick="contactPhone()">Call Now</button>
                </div>
                
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4>Live Chat</h4>
                    <p>Instant help from our team</p>
                    <button class="contact-btn" onclick="startChat()">Start Chat</button>
                </div>
                
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email Support</h4>
                    <p>Get help within 24 hours</p>
                    <button class="contact-btn" onclick="sendEmail()">Send Email</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Topics -->
    <div class="popular-topics">
        <div class="deals-container">
            <h2 class="section-title">Popular Topics</h2>
            <div class="topics-grid">
                <div class="topic-card" onclick="showTopic('prime')">
                    <h4>Amazon Prime</h4>
                    <p>Shipping benefits, Prime Video, and membership management</p>
                </div>
                
                <div class="topic-card" onclick="showTopic('payment')">
                    <h4>Payment & Pricing</h4>
                    <p>Payment methods, declined transactions, and pricing questions</p>
                </div>
                
                <div class="topic-card" onclick="showTopic('shipping')">
                    <h4>Shipping & Delivery</h4>
                    <p>Delivery options, shipping speeds, and delivery issues</p>
                </div>
                
                <div class="topic-card" onclick="showTopic('security')">
                    <h4>Security & Privacy</h4>
                    <p>Account security, privacy settings, and data protection</p>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="self-service">
        <div class="deals-container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="help-section">
                <div class="faq-item">
                    <div class="faq-question">
                        How do I track my order?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        You can track your order by going to "Your Orders" in your account. You'll find tracking information and estimated delivery dates for all your recent purchases.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        What is your return policy?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Most items can be returned within 30 days of delivery. Some items have different return policies. You can initiate returns from "Your Orders" in your account.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        How do I change my payment method?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Go to "Your Account" → "Payment options" to add, remove, or update your payment methods. You can also set a default payment method for faster checkout.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        What should I do if I didn't receive my package?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        First, check the tracking information. If the package shows as delivered but you can't find it, check with neighbors or your building management. If still missing, contact us within 30 days.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        How do I cancel my Prime membership?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Go to "Your Account" → "Prime Membership" → "Manage Membership" → "End Membership". You can cancel anytime, and we'll refund the unused portion if you paid annually.
                    </div>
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
        // Customer Service JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            setupFAQ();
            setupSearch();
        });

        // FAQ functionality
        function setupFAQ() {
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                
                question.addEventListener('click', function() {
                    // Close all other FAQ items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Toggle current item
                    item.classList.toggle('active');
                });
            });
        }

        // Search functionality
        function setupSearch() {
            const searchInput = document.querySelector('.search-help input');
            const searchButton = document.querySelector('.search-help button');
            
            searchButton.addEventListener('click', function() {
                performHelpSearch(searchInput.value);
            });
            
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    performHelpSearch(this.value);
                }
            });
        }

        function performHelpSearch(query) {
            if (query.trim()) {
                alert(`Searching help for: "${query}"\nThis would show relevant help articles in a real implementation.`);
                // In real implementation, this would filter/show relevant help content
            }
        }

        // Quick help card actions
        function showHelp(category) {
            const helpMessages = {
                'track-order': 'Taking you to order tracking...',
                'returns': 'Opening returns and refunds center...',
                'account': 'Going to account management...',
                'digital': 'Showing digital services help...'
            };
            alert(helpMessages[category] || 'Loading help...');
        }

        // Contact methods
        function contactPhone() {
            alert('Calling customer service: 1-888-280-4331\nAvailable 24/7');
        }

        function startChat() {
            alert('Starting live chat with customer service representative...\nPlease wait while we connect you.');
        }

        function sendEmail() {
            alert('Opening email support form...\nYou can describe your issue and we\'ll respond within 24 hours.');
        }

        // Topic actions
        function showTopic(topic) {
            const topicMessages = {
                'prime': 'Showing Amazon Prime help and membership information...',
                'payment': 'Opening payment and pricing help section...',
                'shipping': 'Showing shipping and delivery information...',
                'security': 'Opening security and privacy settings help...'
            };
            alert(topicMessages[topic] || 'Loading topic...');
        }
    </script>
</body>
</html>