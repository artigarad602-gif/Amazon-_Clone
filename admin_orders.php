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

// Handle order status updates
$message = '';
if (isset($_POST['update_status'])) {
    $order_id = $conn->real_escape_string($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "UPDATE orders SET status = '$status' WHERE id = '$order_id'";
    
    if ($conn->query($sql) === TRUE) {
        $message = '<div class="success-message">Order status updated successfully!</div>';
    } else {
        $message = '<div class="error-message">Error updating order: ' . $conn->error . '</div>';
    }
}

// Get all orders with user information
$orders = $conn->query("
    SELECT o.*, u.name as user_name, u.email 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin Dashboard</title>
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
        .orders-table {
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
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #d1edff; color: #004085; }
        .status-shipped { background: #d4edda; color: #155724; }
        .status-completed { background: #d1f7ff; color: #006680; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .action-btns {
            display: flex;
            gap: 10px;
        }
        .view-btn, .update-btn {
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
        .update-btn {
            background: #2ecc71;
            color: white;
        }
        .view-btn:hover { background: #2980b9; }
        .update-btn:hover { background: #27ae60; }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 400px;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #232f3e;
        }
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .submit-btn {
            background: #232f3e;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            width: 100%;
        }
        .order-total {
            font-weight: bold;
            color: #B12704;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>Amazon Clone - Admin Dashboard</h1>
        <div class="admin-nav">
            <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_products.php">Products</a>
            <a href="admin_orders.php" class="active">Orders</a>
            <a href="admin_users.php">Users</a>
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <div class="admin-container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
                <li><a href="admin_products.php">📦 Products</a></li>
                <li><a href="admin_orders.php" class="active">🛒 Orders</a></li>
                <li><a href="admin_users.php">👥 Users</a></li>
                <li><a href="admin_categories.php">📁 Categories</a></li>
                <li><a href="admin_settings.php">⚙️ Settings</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="page-header">
                <h1>Manage Orders</h1>
            </div>

            <?php echo $message; ?>

            <div class="orders-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($orders->num_rows > 0): ?>
                            <?php while($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($order['user_name'] ?? 'Guest'); ?></strong><br>
                                    <small><?php echo $order['email'] ?? 'No email'; ?></small>
                                </td>
                                <td class="order-total">$<?php echo number_format($order['total_price'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></td>
                                <td class="action-btns">
                                    <a href="admin_order_details.php?id=<?php echo $order['id']; ?>" class="view-btn">View</a>
                                    <button class="update-btn" onclick="openUpdateModal(<?php echo $order['id']; ?>, '<?php echo $order['status']; ?>')">Update</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px;">
                                    No orders found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Update Status Modal -->
    <div id="updateStatusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Update Order Status</h2>
                <button class="close-modal" onclick="closeUpdateModal()">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" id="update_order_id" name="order_id">
                <div class="form-group">
                    <label>Order Status</label>
                    <select name="status" id="update_order_status" required>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <button type="submit" name="update_status" class="submit-btn">Update Status</button>
            </form>
        </div>
    </div>

    <script>
        function openUpdateModal(orderId, currentStatus) {
            document.getElementById('update_order_id').value = orderId;
            document.getElementById('update_order_status').value = currentStatus;
            document.getElementById('updateStatusModal').style.display = 'flex';
        }

        function closeUpdateModal() {
            document.getElementById('updateStatusModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('updateStatusModal');
            if (event.target === modal) {
                closeUpdateModal();
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>