<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Today's Deals - Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Additional styles for image placeholders */
        .image-placeholder {
            background: linear-gradient(45deg, #f3f4f6, #e5e7eb);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 14px;
            text-align: center;
            padding: 20px;
        }
        
        .featured-image .image-placeholder {
            height: 200px;
            width: 100%;
        }
        
        .deal-image .image-placeholder {
            height: 160px;
            width: 100%;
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
        <p>Customer Service</p>
        <p>Registry</p>
        <p>Gift Cards</p>
        <p>Sell</p>
    </div>

    <!-- Today's Deals Header -->
    <div class="deals-header">
        <div class="deals-container">
            <h1>Today's Deals</h1>
            <div class="deals-filters">
                <button class="filter-btn active" data-filter="all">All Deals</button>
                <button class="filter-btn" data-filter="electronics">Electronics</button>
                <button class="filter-btn" data-filter="home">Home & Kitchen</button>
                <button class="filter-btn" data-filter="fashion">Fashion</button>
                <button class="filter-btn" data-filter="sports">Sports & Outdoors</button>
                <div class="deal-countdown">
                    <span>Ends in:</span>
                    <div class="countdown-timer" id="countdown-timer">
                        <span>08</span>:<span>45</span>:<span>32</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Deal Categories -->
    <div class="deals-container">
        <div class="deal-categories">
            <h3>Shop by Category</h3>
            <div class="category-grid">
                <div class="category-item" data-category="electronics">
                    <div class="category-icon"><i class="fas fa-laptop"></i></div>
                    <div class="category-name">Electronics</div>
                </div>
                <div class="category-item" data-category="home">
                    <div class="category-icon"><i class="fas fa-home"></i></div>
                    <div class="category-name">Home & Kitchen</div>
                </div>
                <div class="category-item" data-category="fashion">
                    <div class="category-icon"><i class="fas fa-tshirt"></i></div>
                    <div class="category-name">Fashion</div>
                </div>
                <div class="category-item" data-category="sports">
                    <div class="category-icon"><i class="fas fa-running"></i></div>
                    <div class="category-name">Sports</div>
                </div>
                <div class="category-item" data-category="beauty">
                    <div class="category-icon"><i class="fas fa-spa"></i></div>
                    <div class="category-name">Beauty</div>
                </div>
                <div class="category-item" data-category="toys">
                    <div class="category-icon"><i class="fas fa-gamepad"></i></div>
                    <div class="category-name">Toys & Games</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Deal -->
    <div class="deals-container">
        <div class="featured-deal">
            <div class="featured-deal-content">
                <div class="featured-info">
                    <h2>Deal of the Day</h2>
                    <h3>Smart Home Bundle - Echo Dot with Smart Bulbs</h3>
                    <p>Control your home with voice commands. Includes Echo Dot (4th Gen) and 4 smart LED bulbs.</p>
                    <span class="featured-discount">45% OFF</span>
                    <div style="margin-top: 15px; font-size: 14px; color: #565959;">
                        <div>⭐ 4.5 | 2,347 ratings</div>
                        <div style="color: #CC0C39; font-weight: bold; margin-top: 5px;">Limited time deal</div>
                    </div>
                </div>
                <div class="featured-image">
                    <!-- Replace with actual image or use placeholder -->
                    <div class="image-placeholder">
                        <div>
                            <i class="fas fa-home" style="font-size: 48px; margin-bottom: 10px;"></i>
                            <div>Smart Home Bundle Image</div>
                            <div style="font-size: 12px; margin-top: 5px;">Echo Dot + Smart Bulbs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Deals Grid -->
    <div class="deals-container">
        <div class="deals-grid" id="deals-grid">
            <!-- Deals will be loaded here by JavaScript -->
        </div>
        
        <!-- Load More Button -->
        <div class="load-more-container">
            <button class="load-more-btn" id="load-more-btn">See more deals</button>
        </div>
    </div>

    <footer>
        <img src="./amazon_logo.png" width="100" alt="">
        <p>@ 1996-2024, Amazon.com, Inc. or its affiliates</p>
    </footer>

    <script src="script.js"></script>
    <script>
        // Today's Deals Data with realistic products
        const todaysDeals = [
            {
                id: 101,
                name: "Wireless Bluetooth Headphones - Noise Cancelling",
                price: 49.99,
                originalPrice: 129.99,
                discount: 62,
                category: "electronics",
                image: "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300&h=300&fit=crop",
                rating: 4.5,
                sold: 1243,
                timeLeft: "12:45:32",
                description: "Over-ear headphones with active noise cancellation"
            },
            {
                id: 102,
                name: "Smart Fitness Tracker Watch",
                price: 29.99,
                originalPrice: 79.99,
                discount: 63,
                category: "electronics",
                image: "https://images.unsplash.com/photo-1551816230-ef5deaed4a26?w=300&h=300&fit=crop",
                rating: 4.3,
                sold: 856,
                timeLeft: "08:23:15",
                description: "Heart rate monitor, sleep tracking, waterproof"
            },
            {
                id: 103,
                name: "Stainless Steel Water Bottle - 1L",
                price: 14.99,
                originalPrice: 29.99,
                discount: 50,
                category: "sports",
                image: "https://images.unsplash.com/photo-1523362628745-0c100150b504?w=300&h=300&fit=crop",
                rating: 4.7,
                sold: 2105,
                timeLeft: "15:30:45",
                description: "Insulated, keeps drinks cold for 24 hours"
            },
            {
                id: 104,
                name: "Gaming Mechanical Keyboard RGB",
                price: 59.99,
                originalPrice: 119.99,
                discount: 50,
                category: "electronics",
                image: "https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=300&h=300&fit=crop",
                rating: 4.6,
                sold: 723,
                timeLeft: "06:12:28",
                description: "Cherry MX switches, customizable RGB lighting"
            },
            {
                id: 105,
                name: "Organic Cotton Bed Sheets Set - Queen",
                price: 39.99,
                originalPrice: 79.99,
                discount: 50,
                category: "home",
                image: "https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=300&h=300&fit=crop",
                rating: 4.4,
                sold: 1567,
                timeLeft: "20:45:10",
                description: "400 thread count, hypoallergenic, 4-piece set"
            },
            {
                id: 106,
                name: "Men's Running Shoes - Lightweight",
                price: 44.99,
                originalPrice: 89.99,
                discount: 50,
                category: "fashion",
                image: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&h=300&fit=crop",
                rating: 4.5,
                sold: 892,
                timeLeft: "11:33:47",
                description: "Breathable mesh, cushioned sole, multiple colors"
            },
            {
                id: 107,
                name: "Air Fryer 5.5L Capacity - Digital",
                price: 69.99,
                originalPrice: 129.99,
                discount: 46,
                category: "home",
                image: "https://images.unsplash.com/photo-1556909114-4d0d853e5e25?w=300&h=300&fit=crop",
                rating: 4.6,
                sold: 2341,
                timeLeft: "09:18:22",
                description: "Oil-free cooking, 8 presets, easy clean"
            },
            {
                id: 108,
                name: "Wireless Charging Pad - Fast Charge",
                price: 19.99,
                originalPrice: 39.99,
                discount: 50,
                category: "electronics",
                image: "https://images.unsplash.com/photo-1572569511254-d8f925fe2cbb?w=300&h=300&fit=crop",
                rating: 4.2,
                sold: 1789,
                timeLeft: "14:27:35",
                description: "Qi certified, compatible with all smartphones"
            },
            {
                id: 109,
                name: "Yoga Mat Premium - Non-Slip",
                price: 24.99,
                originalPrice: 49.99,
                discount: 50,
                category: "sports",
                image: "https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=300&h=300&fit=crop",
                rating: 4.5,
                sold: 945,
                timeLeft: "07:55:41",
                description: "Extra thick 6mm, eco-friendly TPE material"
            },
            {
                id: 110,
                name: "Laptop Backpack - Water Resistant",
                price: 32.99,
                originalPrice: 65.99,
                discount: 50,
                category: "fashion",
                image: "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=300&h=300&fit=crop",
                rating: 4.4,
                sold: 1234,
                timeLeft: "18:40:15",
                description: "15.6 inch laptop compartment, USB charging port"
            },
            {
                id: 111,
                name: "Coffee Maker Programmable - 12 Cup",
                price: 49.99,
                originalPrice: 89.99,
                discount: 44,
                category: "home",
                image: "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=300&h=300&fit=crop",
                rating: 4.3,
                sold: 1678,
                timeLeft: "05:22:19",
                description: "Auto brew, keep warm function, glass carafe"
            },
            {
                id: 112,
                name: "Women's Running Jacket - Lightweight",
                price: 34.99,
                originalPrice: 69.99,
                discount: 50,
                category: "fashion",
                image: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=300&h=300&fit=crop",
                rating: 4.6,
                sold: 756,
                timeLeft: "13:15:28",
                description: "Water resistant, breathable, multiple pockets"
            }
        ];

        // Initialize deals page
        document.addEventListener('DOMContentLoaded', function() {
            displayDeals(todaysDeals);
            setupFilters();
            setupCategoryFilters();
            startCountdown();
            setupLoadMore();
        });

        // Display deals function
        function displayDeals(deals) {
            const dealsGrid = document.getElementById('deals-grid');
            dealsGrid.innerHTML = '';

            deals.forEach(deal => {
                const dealCard = document.createElement('div');
                dealCard.className = 'deal-card';
                dealCard.setAttribute('data-category', deal.category);
                
                dealCard.innerHTML = `
                    <div class="deal-badge">
                        <span class="discount">-${deal.discount}%</span>
                        <span class="time-left">${deal.timeLeft}</span>
                    </div>
                    <div class="deal-image">
                        ${deal.image ? 
                            `<img src="${deal.image}" alt="${deal.name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">` : 
                            ''
                        }
                        <div class="image-placeholder" style="${deal.image ? 'display: none;' : ''}">
                            <div>
                                <i class="fas fa-shopping-bag" style="font-size: 32px; margin-bottom: 8px;"></i>
                                <div>${deal.name.split(' - ')[0]}</div>
                            </div>
                        </div>
                    </div>
                    <div class="deal-info">
                        <h3 class="deal-title">${deal.name}</h3>
                        <div class="deal-rating">
                            ${generateStarRating(deal.rating)}
                            <span class="rating-count">${deal.rating}</span>
                        </div>
                        <div class="deal-pricing">
                            <span class="current-price">$${deal.price}</span>
                            <span class="original-price">$${deal.originalPrice}</span>
                        </div>
                        <div class="deal-sold">${deal.sold.toLocaleString()} bought</div>
                        <div class="deal-claim">
                            <span class="claim-text">Claim Deal</span>
                        </div>
                    </div>
                `;

                // Add click event to claim deal
                dealCard.addEventListener('click', function() {
                    // Redirect to product page or add to cart
                    alert(`Adding to cart: ${deal.name}\nPrice: $${deal.price}`);
                });

                dealsGrid.appendChild(dealCard);
            });
        }

        // Setup filter buttons
        function setupFilters() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filter = this.getAttribute('data-filter');
                    filterDeals(filter);
                });
            });
        }

        // Setup category filters
        function setupCategoryFilters() {
            const categoryItems = document.querySelectorAll('.category-item');
            
            categoryItems.forEach(item => {
                item.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    const filterButtons = document.querySelectorAll('.filter-btn');
                    
                    // Update filter buttons
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active');
                        if (btn.getAttribute('data-filter') === category) {
                            btn.classList.add('active');
                        }
                    });
                    
                    filterDeals(category);
                });
            });
        }

        // Filter deals by category
        function filterDeals(category) {
            const allDeals = document.querySelectorAll('.deal-card');
            
            allDeals.forEach(deal => {
                if (category === 'all' || deal.getAttribute('data-category') === category) {
                    deal.style.display = 'block';
                } else {
                    deal.style.display = 'none';
                }
            });
        }

        // Generate star rating
        function generateStarRating(rating) {
            let stars = '';
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 >= 0.5;
            
            for (let i = 0; i < fullStars; i++) {
                stars += '<i class="fas fa-star"></i>';
            }
            
            if (hasHalfStar) {
                stars += '<i class="fas fa-star-half-alt"></i>';
            }
            
            const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
            for (let i = 0; i < emptyStars; i++) {
                stars += '<i class="far fa-star"></i>';
            }
            
            return stars;
        }

        // Countdown timer
        function startCountdown() {
            const timerElement = document.getElementById('countdown-timer');
            let time = 8 * 3600 + 45 * 60 + 32; // 8 hours, 45 minutes, 32 seconds
            
            setInterval(() => {
                time--;
                if (time < 0) time = 0;
                
                const hours = Math.floor(time / 3600).toString().padStart(2, '0');
                const minutes = Math.floor((time % 3600) / 60).toString().padStart(2, '0');
                const seconds = (time % 60).toString().padStart(2, '0');
                
                const spans = timerElement.querySelectorAll('span');
                spans[0].textContent = hours;
                spans[1].textContent = minutes;
                spans[2].textContent = seconds;
            }, 1000);
        }

        // Load more functionality
        function setupLoadMore() {
            const loadMoreBtn = document.getElementById('load-more-btn');
            let currentDeals = 8;
            const dealsPerLoad = 4;
            
            loadMoreBtn.addEventListener('click', function() {
                currentDeals += dealsPerLoad;
                if (currentDeals >= todaysDeals.length) {
                    loadMoreBtn.style.display = 'none';
                    loadMoreBtn.textContent = 'No more deals';
                }
                displayDeals(todaysDeals.slice(0, currentDeals));
            });
        }
    </script>
</body>
</html>