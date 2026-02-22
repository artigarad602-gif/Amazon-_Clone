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

// Handle user actions
$message = '';
if (isset($_GET['delete_id'])) {
    $delete_id = $conn->real_escape_string($_GET['delete_id']);
    
    // Check if user has orders before deleting
    $check_orders = $conn->query("SELECT COUNT(*) as order_count FROM orders WHERE user_id = '$delete_id'");
    $order_count = $check_orders->fetch_assoc()['order_count'];
    
    if ($order_count > 0) {
        $message = '<div class="error-message">Cannot delete user with existing orders. Consider deactivating instead.</div>';
    } else {
        $sql = "DELETE FROM users WHERE id = '$delete_id'";
        
        if ($conn->query($sql) === TRUE) {
            $message = '<div class="success-message">User deleted successfully!</div>';
        } else {
            $message = '<div class="error-message">Error deleting user: ' . $conn->error . '</div>';
        }
    }
}

// Get all users with their order counts
$users = $conn->query("
    SELECT u.*, COUNT(o.id) as order_count 
    FROM users u 
    LEFT JOIN orders o ON u.id = o.user_id 
    GROUP BY u.id 
    ORDER BY u.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Dashboard</title>
    <style>
        /* Same header and sidebar styles from previous files */
        .admin-header, .admin-container, .sidebar {
            /* Reuse styles */
        }
        .main-content {
            flex: 1;
            padding: 30px;
        }
        .page-header {
            margin-bottom: 30px;
        }
        .page-header h1 {
            color: #232f3e;
        }
        .users-table {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f0f2f2;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #232f3e;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #3498db;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }
        .action-btns {
            display: flex;
            gap: 10px;
        }
        .view-btn, .delete-btn {
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            border: none;
        }
        .view-btn {
            background: #3498db;
            color: white;
        }
        .delete-btn {
            background: #e74c3c;
            color: white;
        }
        .view-btn:hover { background: #2980b9; }
        .delete-btn:hover { background: #c0392b; }
        .order-count {
            background: #f39c12;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        .user-email {
            color: #666;
            font-size: 14px;
        }
        .user-status {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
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
            <a href="admin_users.php" class="active">Users</a>
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <div class="admin-container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
                <li><a href="admin_products.php">📦 Products</a></li>
                <li><a href="admin_orders.php">🛒 Orders</a></li>
                <li><a href="admin_users.php" class="active">👥 Users</a></li>
                <li><a href="admin_categories.php">📁 Categories</a></li>
                <li><a href="admin_settings.php">⚙️ Settings</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="page-header">
                <h1>Manage Users</h1>
            </div>

            <?php echo $message; ?>

            <div class="users-table">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Orders</th>
                            <th>Joined</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($users->num_rows > 0): ?>
                            <?php while($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div class="user-avatar">
                                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                        </div>
                                        <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                                    </div>
                                </td>
                                <td class="user-email"><?php echo $user['Email']; ?></td>
                                <td>
                                    <span class="order-count"><?php echo $user['order_count']; ?> orders</span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <span class="user-status status-active">Active</span>
                                </td>
                                <td class="action-btns">
                                    <a href="admin_user_details.php?id=<?php echo $user['id']; ?>" class="view-btn">View</a>
                                    <a href="admin_users.php?delete_id=<?php echo $user['id']; ?>" 
                                       class="delete-btn" 
                                       onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px;">
                                    No users found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
<?php $conn->close(); ?>