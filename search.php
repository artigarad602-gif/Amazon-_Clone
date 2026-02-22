<?php
session_start();
$searchQuery = isset($_SESSION['search_query']) ? $_SESSION['search_query'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Amazon Clone</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.php">
            <img src="./amazon_logo.png" width="100" alt="">
        </a>
        <div class="nav-search">
            <div class="nav-search-gategory">
                <p>All</p>
                <img src="./dropdown_icon.png" height="12" alt="">
            </div>
            <input type="text" class="nav-search-input" id="searchBox" placeholder="Search Amazon" value="<?php echo htmlspecialchars($searchQuery); ?>">
            <button onclick="searchProduct()">🔍</button>
        </div>
        <a href="index.php" class="nav-text">Back to Home</a>
    </nav>

    <div class="search-results-container">
        <h2>Search Results for "<?php echo htmlspecialchars($searchQuery); ?>"</h2>
        <p class="results-count" id="resultsCount">Loading...</p>
        
        <div class="search-results" id="searchResults">
            <!-- Results will be populated by JavaScript -->
        </div>
    </div>

    <footer>
        <img src="./amazon_logo.png" width="100" alt="">
        <p>@ 1996-2024, Amazon.com, Inc. or its affiliates</p>
    </footer>

    <script>
        // Products database
        const products = [
            {id:1, name:"Gaming Monitor", price:799, image:"./box3-4.jpg", category:"Electronics"},
            {id:2, name:"Office Chair", price:199, image:"./box3-3.jpg", category:"Furniture"},
            {id:3, name:"Laptop For Study", price:999, image:"./box3-2.jpg", category:"Electronics"},
            {id:4, name:"Stationery Set", price:25, image:"./box3-1.jpg", category:"Office"},
            {id:5, name:"Sports Shoes", price:89, image:"./product1-1.jpg", category:"Sports"},
            {id:6, name:"Yoga Mat", price:35, image:"./product1-2.jpg", category:"Sports"},
            {id:7, name:"Wireless Headphones", price:149, image:"./product1-3.jpg", category:"Electronics"},
            {id:8, name:"Fitness Tracker", price:79, image:"./product1-4.jpg", category:"Sports"},
            {id:9, name:"Backpack", price:45, image:"./product1-5.jpg", category:"Accessories"},
            {id:10, name:"Water Bottle", price:15, image:"./product1-6.jpg", category:"Sports"}
        ];

        // Get search query from URL parameter or sessionStorage
        function getSearchQuery() {
            const urlParams = new URLSearchParams(window.location.search);
            let query = urlParams.get('q');
            if (!query) {
                query = sessionStorage.getItem('searchQuery') || '';
            }
            return query.toLowerCase().trim();
        }

        // Perform search and display results
        function performSearch() {
            const searchQuery = getSearchQuery();
            const filteredProducts = products.filter(product => 
                product.name.toLowerCase().includes(searchQuery) ||
                product.category.toLowerCase().includes(searchQuery)
            );

            const resultsContainer = document.getElementById('searchResults');
            const resultsCount = document.getElementById('resultsCount');

            resultsCount.textContent = `${filteredProducts.length} results found`;

            if (filteredProducts.length > 0) {
                resultsContainer.innerHTML = filteredProducts.map(product => `
                    <div class="search-product-card">
                        <img src="${product.image}" alt="${product.name}" onerror="this.src='https://via.placeholder.com/150x150?text=No+Image'">
                        <div class="product-info">
                            <h3>${product.name}</h3>
                            <p class="product-category">${product.category}</p>
                            <p class="product-price">$${product.price}</p>
                            <button class="add-to-cart-btn" onclick="addToCart(${product.id})">Add to Cart</button>
                        </div>
                    </div>
                `).join('');
            } else {
                resultsContainer.innerHTML = `
                    <div class="no-results">
                        <p>No products found for "${searchQuery}". Try different keywords.</p>
                        <p>Suggestions:</p>
                        <ul>
                            <li>Check your spelling</li>
                            <li>Try more general terms</li>
                            <li>Browse by category</li>
                        </ul>
                    </div>
                `;
            }
        }

        function searchProduct() {
            const searchQuery = document.getElementById('searchBox').value.trim();
            if (searchQuery) {
                sessionStorage.setItem('searchQuery', searchQuery);
                window.location.href = `search.php?q=${encodeURIComponent(searchQuery)}`;
            }
        }

        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (product) {
                let cart = JSON.parse(localStorage.getItem('cart')) || [];
                const existingItem = cart.find(item => item.id === productId);
                
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({...product, quantity: 1});
                }
                
                localStorage.setItem('cart', JSON.stringify(cart));
                alert(`${product.name} added to cart!`);
            }
        }

        // Initialize search when page loads
        document.addEventListener('DOMContentLoaded', function() {
            performSearch();
            
            // Add Enter key support for search box
            const searchBox = document.getElementById('searchBox');
            if (searchBox) {
                searchBox.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        searchProduct();
                    }
                });
                
                // Focus on search box
                searchBox.focus();
                searchBox.select();
            }
        });
    </script>
</body>
</html>