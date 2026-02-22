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

// Get basic stats for the dashboard
$users_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$products_count = $conn->query("SELECT COUNT(*) as count FROM product")->fetch_assoc()['count'];
$orders_count = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='completed'")->fetch_assoc()['total'];
$total_revenue = $total_revenue ? $total_revenue : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Amazon Clone</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }
        body {
            background: #f6f6f6;
        }
        .admin-header {
            background: #232f3e;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .admin-header h1 {
            font-size: 24px;
        }
        .admin-nav {
            display: flex;
            gap: 20px;
        }
        .admin-nav a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        .admin-nav a:hover, .admin-nav a.active {
            background: #37475a;
        }
        .logout-btn {
            background: #ff6b6b;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .logout-btn:hover {
            background: #ff5252;
        }
        .admin-container {
            display: flex;
            min-height: calc(100vh - 70px);
        }
        .sidebar {
            width: 250px;
            background: white;
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar-menu {
            list-style: none;
        }
        .sidebar-menu li {
            border-bottom: 1px solid #eee;
        }
        .sidebar-menu a {
            display: block;
            padding: 15px 25px;
            color: #232f3e;
            text-decoration: none;
            transition: background 0.3s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #f0f2f2;
            border-left: 4px solid #ff9900;
        }
        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .main-content {
            flex: 1;
            padding: 30px;
        }
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .card .number {
            font-size: 32px;
            font-weight: bold;
            color: #232f3e;
        }
        .card.users { border-top: 4px solid #3498db; }
        .card.products { border-top: 4px solid #2ecc71; }
        .card.orders { border-top: 4px solid #f39c12; }
        .card.revenue { border-top: 4px solid #e74c3c; }
        .recent-activity {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .recent-activity h2 {
            margin-bottom: 20px;
            color: #232f3e;
            border-bottom: 2px solid #f0f2f2;
            padding-bottom: 10px;
        }
        .activity-list {
            list-style: none;
        }
        .activity-list li {
            padding: 15px;
            border-bottom: 1px solid #f0f2f2;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .activity-list li:last-child {
            border-bottom: none;
        }
        .activity-info h4 {
            color: #232f3e;
            margin-bottom: 5px;
        }
        .activity-info p {
            color: #666;
            font-size: 14px;
        }
        .activity-time {
            color: #999;
            font-size: 12px;
        }
        .welcome-message {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .welcome-message h2 {
            color: #232f3e;
            margin-bottom: 10px;
        }
        .welcome-message p {
            color: #666;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>Amazon Clone - Admin Dashboard</h1>
        <div class="admin-nav">
            <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
            <a href="admin_dashboard.php" class="active">Dashboard</a>
            <a href="admin_products.php">Products</a>
            <a href="admin_orders.php">Orders</a>
            <a href="admin_users.php">Users</a>
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <div class="admin-container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php" class="active">📊 Dashboard</a></li>
                <li><a href="admin_products.php">📦 Products</a></li>
                <li><a href="admin_orders.php">🛒 Orders</a></li>
                <li><a href="admin_users.php">👥 Users</a></li>
                <li><a href="admin_categories.php">📁 Categories</a></li>
                <li><a href="admin_settings.php">⚙️ Settings</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="welcome-message">
                <h2>Welcome to Admin Dashboard</h2>
                <p>Manage your Amazon Clone store efficiently. Monitor sales, manage products, and track customer orders from this centralized dashboard.</p>
            </div>

            <div class="dashboard-cards">
                <div class="card users">
                    <h3>Total Users</h3>
                    <div class="number"><?php echo $users_count; ?></div>
                </div>
                <div class="card products">
                    <h3>Total Products</h3>
                    <div class="number"><?php echo $products_count; ?></div>
                </div>
                <div class="card orders">
                    <h3>Total Orders</h3>
                    <div class="number"><?php echo $orders_count; ?></div>
                </div>
                <div class="card revenue">
                    <h3>Total Revenue</h3>
                    <div class="number">$<?php echo number_format($total_revenue, 2); ?></div>
                </div>
            </div>

            <div class="recent-activity">
                <h2>Recent Activity</h2>
                <ul class="activity-list">
                    <li>
                        <div class="activity-info">
                            <h4>New Order Received</h4>
                            <p>Order #1001 for $149.99</p>
                        </div>
                        <span class="activity-time">2 minutes ago</span>
                    </li>
                    <li>
                        <div class="activity-info">
                            <h4>New User Registered</h4>
                            <p>John Doe joined the store</p>
                        </div>
                        <span class="activity-time">1 hour ago</span>
                    </li>
                    <li>
                        <div class="activity-info">
                            <h4>Product Added</h4>
                            <p>New gaming monitor added to inventory</p>
                        </div>
                        <span class="activity-time">3 hours ago</span>
                    </li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>
<?php $conn->close(); ?>