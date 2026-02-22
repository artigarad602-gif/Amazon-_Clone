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

// Handle settings updates
$message = '';
if (isset($_POST['update_settings'])) {
    // In a real application, you would save these to a settings table
    $message = '<div class="success-message">Settings updated successfully!</div>';
}

if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    $admin_id = $_SESSION['admin_id'];
    $result = $conn->query("SELECT password FROM admins WHERE id = '$admin_id'");
    $admin = $result->fetch_assoc();
    
    if (password_verify($current_password, $admin['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $conn->query("UPDATE admins SET password = '$hashed_password' WHERE id = '$admin_id'");
            $message = '<div class="success-message">Password changed successfully!</div>';
        } else {
            $message = '<div class="error-message">New passwords do not match.</div>';
        }
    } else {
        $message = '<div class="error-message">Current password is incorrect.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Dashboard</title>
    <style>
        .admin-header, .admin-container, .sidebar { /* Reuse styles */ }
        .main-content { flex: 1; padding: 30px; }
        .settings-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .settings-section h2 {
            color: #232f3e;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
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
        .form-group input, .form-group select, .form-group textarea {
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
        }
        .submit-btn:hover {
            background: #37475a;
        }
        .danger-zone {
            border: 2px solid #e74c3c;
            background: #fdf2f2;
        }
        .danger-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }
        .danger-btn:hover {
            background: #c0392b;
        }
        .info-box {
            background: #e8f4fd;
            border: 1px solid #b6d7e8;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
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
            <a href="admin_orders.php">Orders</a>
            <a href="admin_users.php">Users</a>
            <a href="admin_categories.php">Categories</a>
            <a href="admin_settings.php" class="active">Settings</a>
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
                <li><a href="admin_categories.php">📁 Categories</a></li>
                <li><a href="admin_settings.php" class="active">⚙️ Settings</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="page-header">
                <h1>Settings</h1>
            </div>

            <?php echo $message; ?>

            <!-- Store Settings -->
            <div class="settings-section">
                <h2>Store Settings</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Store Name</label>
                        <input type="text" name="store_name" value="Amazon Clone" required>
                    </div>
                    <div class="form-group">
                        <label>Store Email</label>
                        <input type="email" name="store_email" value="admin@amazonclone.com" required>
                    </div>
                    <div class="form-group">
                        <label>Currency</label>
                        <select name="currency">
                            <option value="USD" selected>US Dollar ($)</option>
                            <option value="EUR">Euro (€)</option>
                            <option value="GBP">British Pound (£)</option>
                        </select>
                    </div>
                    <button type="submit" name="update_settings" class="submit-btn">Save Store Settings</button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="settings-section">
                <h2>Change Password</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    <button type="submit" name="change_password" class="submit-btn">Change Password</button>
                </form>
            </div>

            <!-- System Information -->
            <div class="settings-section">
                <h2>System Information</h2>
                <div class="info-box">
                    <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                    <p><strong>Database:</strong> MySQL</p>
                    <p><strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
                    <p><strong>Admin Dashboard Version:</strong> 1.0.0</p>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="settings-section danger-zone">
                <h2 style="color: #e74c3c;">Danger Zone</h2>
                <p><strong>Clear All Data:</strong> This will remove all products, orders, and users.</p>
                <button class="danger-btn" onclick="if(confirm('WARNING: This will delete ALL data! Are you absolutely sure?')) { alert('This feature would clear the database in a real application.'); }">Clear All Data</button>
                
                <p style="margin-top: 20px;"><strong>Reset Admin Password:</strong> Reset to default credentials.</p>
                <button class="danger-btn" onclick="if(confirm('Reset admin password to default?')) { alert('This would reset the password in a real application.'); }">Reset Admin Password</button>
            </div>
        </main>
    </div>
</body>
</html>
<?php $conn->close(); ?>