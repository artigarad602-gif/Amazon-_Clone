// Header Slider
const imgs = document.querySelectorAll('.header-slider ul img');
const prev_btn = document.querySelector('.control_prev');
const next_btn = document.querySelector('.control_next');

let n = 0;

function changeSlide(){
    for (let i = 0; i < imgs.length; i++){
        imgs[i].style.display = 'none';
    }
    imgs[n].style.display = 'block';
}

if (imgs.length > 0) {
    changeSlide();

    if (prev_btn) {
        prev_btn.addEventListener('click',(e)=>{
            e.preventDefault();
            if(n > 0){
                n--;
            }else{
                n = imgs.length - 1;
            }
            changeSlide();
        });
    }

    if (next_btn) {
        next_btn.addEventListener('click',(e)=>{
            e.preventDefault();
            if(n < imgs.length - 1){
                n++;
            }else{
                n = 0;
            }
            changeSlide();
        });
    }
}

// Products Scroll
const scrollContainer = document.querySelectorAll('.products');
for (const item of scrollContainer){
    item.addEventListener('wheel',(evt)=>{
        evt.preventDefault();
        item.scrollLeft += evt.deltaY;
    });
}

// Product Data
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

// ========== SIDEBAR FUNCTIONALITY ==========
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - initializing sidebar');
    
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const sidebarClose = document.querySelector('.sidebar-close');
    const navAll = document.getElementById('nav-all');

    console.log('Sidebar elements:', {
        sidebar: !!sidebar,
        overlay: !!sidebarOverlay,
        close: !!sidebarClose,
        navAll: !!navAll
    });

    // Function to open sidebar
    function openSidebar() {
        console.log('Opening sidebar from All option');
        sidebar.classList.add('active');
        sidebarOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Function to close sidebar
    function closeSidebar() {
        console.log('Closing sidebar');
        sidebar.classList.remove('active');
        sidebarOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    // "All" option in nav bottom - ONLY WAY TO OPEN SIDEBAR
    if (navAll) {
        navAll.addEventListener('click', function(e) {
            e.preventDefault();
            openSidebar();
        });
    } else {
        console.error('Nav All element not found!');
    }

    // Sidebar Close button
    if (sidebarClose) {
        sidebarClose.addEventListener('click', function(e) {
            e.preventDefault();
            closeSidebar();
        });
    }

    // Overlay Close
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function(e) {
            e.preventDefault();
            closeSidebar();
        });
    }

    // Close sidebar when pressing Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar.classList.contains('active')) {
            closeSidebar();
        }
    });

    // Search functionality
    const searchBox = document.getElementById('searchBox');
    const searchResults = document.getElementById('search-results');

    if (searchBox) {
        searchBox.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchProduct();
            }
        });

        // Real-time search suggestions
        if (searchResults) {
            searchBox.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                
                if (searchTerm.length === 0) {
                    searchResults.classList.remove('active');
                    return;
                }
                
                const filteredProducts = products.filter(product => 
                    product.name.toLowerCase().includes(searchTerm) || 
                    product.category.toLowerCase().includes(searchTerm)
                );
                
                displaySearchResults(filteredProducts);
            });
        }
    }

    // Close search results when clicking outside
    document.addEventListener('click', function(event) {
        if (searchResults && !event.target.closest('.nav-search')) {
            searchResults.classList.remove('active');
        }
    });
});

// Search function
function searchProduct() {
    const searchBox = document.getElementById('searchBox');
    const query = searchBox ? searchBox.value.toLowerCase() : '';
    
    if (query.trim() === '') {
        window.location.href = 'index.php';
        return;
    }
    
    window.location.href = `search.php?q=${encodeURIComponent(query)}`;
    
    const searchResults = document.getElementById('search-results');
    if (searchResults) searchResults.classList.remove('active');
}

// Display search results
function displaySearchResults(results) {
    const searchResults = document.getElementById('search-results');
    if (!searchResults) return;
    
    searchResults.innerHTML = '';
    
    if (results.length === 0) {
        searchResults.innerHTML = '<div class="search-result-item">No products found</div>';
    } else {
        results.forEach(product => {
            const resultItem = document.createElement('div');
            resultItem.className = 'search-result-item';
            resultItem.innerHTML = `
                <img src="${product.image}" alt="${product.name}" onerror="this.style.display='none'">
                <div>
                    <div style="font-weight: bold;">${product.name}</div>
                    <div style="color: #b12704; font-size: 14px;">$${product.price}</div>
                </div>
            `;
            resultItem.addEventListener('click', function() {
                const searchBox = document.getElementById('searchBox');
                if (searchBox) searchBox.value = product.name;
                searchResults.classList.remove('active');
            });
            searchResults.appendChild(resultItem);
        });
    }
    
    searchResults.classList.add('active');
}

// Add to Cart function
function addToCart(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    fetch('add_to_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Product added to cart successfully!');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding product to cart');
    });
}