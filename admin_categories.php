<?php
session_start();

// Redirect to admin login if not logged in as admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "amazon_clone";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if categories table exists, if not create it
$check_table = $conn->query("SHOW TABLES LIKE 'categories'");
if ($check_table->num_rows == 0) {
    $create_table = "CREATE TABLE categories (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($create_table) === TRUE) {
        // Insert default categories
        $default_categories = [
            "Electronics" => "Electronic devices and accessories",
            "Sports" => "Sports equipment and outdoor gear",
            "Home & Kitchen" => "Home appliances and kitchenware",
            "Fashion" => "Clothing and accessories",
            "Books" => "Books and stationery",
            "Toys" => "Toys and games"
        ];
        
        foreach ($default_categories as $name => $desc) {
            $conn->query("INSERT INTO categories (name, description) VALUES ('$name', '$desc')");
        }
    }
}

// Handle category actions
$message = '';
if (isset($_POST['add_category'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    
    $sql = "INSERT INTO categories (name, description) VALUES ('$name', '$description')";
    
    if ($conn->query($sql) === TRUE) {
        $message = '<div class="success-message">Category added successfully!</div>';
    } else {
        $message = '<div class="error-message">Error adding category: ' . $conn->error . '</div>';
    }
}

if (isset($_GET['delete_id'])) {
    $delete_id = $conn->real_escape_string($_GET['delete_id']);
    
    // Check if category has products
    $check_products = $conn->query("SELECT COUNT(*) as product_count FROM product WHERE category = (SELECT name FROM categories WHERE id = '$delete_id')");
    $product_count = $check_products->fetch_assoc()['product_count'];
    
    if ($product_count > 0) {
        $message = '<div class="error-message">Cannot delete category with existing products. Update products first.</div>';
    } else {
        $sql = "DELETE FROM categories WHERE id = '$delete_id'";
        
        if ($conn->query($sql) === TRUE) {
            $message = '<div class="success-message">Category deleted successfully!</div>';
        } else {
            $message = '<div class="error-message">Error deleting category: ' . $conn->error . '</div>';
        }
    }
}

// Get all categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Admin Dashboard</title>
    <style>
        .admin-header, .admin-container, .sidebar { /* Reuse styles */ }
        .main-content { flex: 1; padding: 30px; }
        .page-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
        }
        .add-category-btn {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .category-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #3498db;
        }
        .category-name {
            font-size: 18px;
            font-weight: bold;
            color: #232f3e;
            margin-bottom: 10px;
        }
        .category-description {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        .category-stats {
            display: flex;
            justify-content: space-between;
            color: #999;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .category-actions {
            display: flex;
            gap: 10px;
        }
        .edit-btn, .delete-btn {
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            border: none;
        }
        .edit-btn { background: #3498db; color: white; }
        .delete-btn { background: #e74c3c; color: white; }
        .edit-btn:hover { background: #2980b9; }
        .delete-btn:hover { background: #c0392b; }
        /* Modal styles same as before */
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>Amazon Clone - Admin Dashboard</h1>
        <div class="admin-nav">
            <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_products.php">Products</a>
            <a href="admin_orders.php">Orders</a>
            <a href="admin_users.php">Users</a>
            <a href="admin_categories.php" class="active">Categories</a>
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <div class="admin-container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
                <li><a href="admin_products.php">📦 Products</a></li>
                <li><a href="admin_orders.php">🛒 Orders</a></li>
                <li><a href="admin_users.php">👥 Users</a></li>
                <li><a href="admin_categories.php" class="active">📁 Categories</a></li>
                <li><a href="admin_settings.php">⚙️ Settings</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="page-header">
                <h1>Manage Categories</h1>
                <button class="add-category-btn" onclick="openAddModal()">+ Add New Category</button>
            </div>

            <?php echo $message; ?>

            <div class="categories-grid">
                <?php if ($categories->num_rows > 0): ?>
                    <?php while($category = $categories->fetch_assoc()): 
                        // Get product count for this category
                        $product_count = $conn->query("SELECT COUNT(*) as count FROM product WHERE category = '{$category['name']}'")->fetch_assoc()['count'];
                    ?>
                    <div class="category-card">
                        <div class="category-name"><?php echo $category['name']; ?></div>
                        <div class="category-description"><?php echo $category['description'] ?: 'No description'; ?></div>
                        <div class="category-stats">
                            <span><?php echo $product_count; ?> products</span>
                            <span>Created: <?php echo date('M j, Y', strtotime($category['created_at'])); ?></span>
                        </div>
                        <div class="category-actions">
                            <a href="admin_edit_category.php?id=<?php echo $category['id']; ?>" class="edit-btn">Edit</a>
                            <a href="admin_categories.php?delete_id=<?php echo $category['id']; ?>" 
                               class="delete-btn"
                               onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                        No categories found. <a href="javascript:void(0)" onclick="openAddModal()">Add your first category</a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Add Category Modal -->
    <div id="addCategoryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Category</h2>
                <button class="close-modal" onclick="closeAddModal()">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Category Name *</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Brief description of this category"></textarea>
                </div>
                <button type="submit" name="add_category" class="submit-btn">Add Category</button>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addCategoryModal').style.display = 'flex';
        }
        function closeAddModal() {
            document.getElementById('addCategoryModal').style.display = 'none';
        }
        window.onclick = function(event) {
            const modal = document.getElementById('addCategoryModal');
            if (event.target === modal) closeAddModal();
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>