<?php
require_once 'config.php';
requireLogin();


$count_query = "SELECT COUNT(*) as total FROM users";
$count_result = mysqli_query($conn, $count_query);
$total_users = 0;

if ($count_result) {
    $count_data = mysqli_fetch_assoc($count_result);
    $total_users = $count_data['total'];
}


$user_query = "SELECT created_at FROM users WHERE id = " . $_SESSION['user_id'];
$user_result = mysqli_query($conn, $user_query);
$user_info = mysqli_fetch_assoc($user_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background: #000000;
            min-height: 100vh;
            padding: 20px;
        }

        .navbar {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 20px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .navbar h2 {
            color: #ffffff;
            font-size: 1.5rem;
        }

        .navbar-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .navbar a {
            color: #ffffff;
            text-decoration: none;
            background: #333;
            padding: 10px 20px;
            border-radius: 6px;
            transition: background 0.2s;
            font-weight: 600;
        }

        .navbar a:hover {
            background: #444;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .welcome-section h1 {
            color: #ffffff;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .welcome-section p {
            color: #888;
            font-size: 1.1rem;
        }

        .welcome-section .username {
            color: #ffffff;
            font-weight: 600;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            transition: transform 0.2s, border-color 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            border-color: #444;
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #888;
            font-size: 0.9rem;
        }

        .quick-actions {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .quick-actions h2 {
            color: #ffffff;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #222;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 20px;
            color: #ffffff;
            text-decoration: none;
            transition: all 0.2s;
            font-weight: 600;
        }

        .action-btn:hover {
            background: #2a2a2a;
            border-color: #444;
            transform: translateX(5px);
        }

        .action-btn .icon {
            font-size: 1.8rem;
        }

        .action-btn .text {
            flex: 1;
        }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .info-card {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 25px;
        }

        .info-card h3 {
            color: #ffffff;
            margin-bottom: 15px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-card p {
            color: #aaa;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .info-card ul {
            list-style: none;
            padding: 0;
        }

        .info-card li {
            color: #aaa;
            padding: 8px 0;
            padding-left: 20px;
            position: relative;
        }

        .info-card li:before {
            content: "•";
            position: absolute;
            left: 0;
            color: #51cf66;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }

            .navbar-links {
                width: 100%;
                justify-content: center;
            }

            .welcome-section h1 {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .action-grid {
                grid-template-columns: 1fr;
            }

            .info-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🔐 User Management System</h2>
        <div class="navbar-links">
            <a href="manage_users.php">Manage Users</a>
            <a href="logout.php">Sign Out</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome-section">
            <h1>👋 Welcome Back!</h1>
            <p>Hello, <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-value"><?php echo $total_users; ?></div>
                <div class="stat-label">Total Users</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-value">Active</div>
                <div class="stat-label">Your Status</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-value">
                    <?php 
                    $created = new DateTime($user_info['created_at']);
                    $now = new DateTime();
                    $diff = $created->diff($now);
                    echo $diff->days;
                    ?>
                </div>
                <div class="stat-label">Days Since Registration</div>
            </div>
        </div>

        <div class="quick-actions">
            <h2>⚡ Quick Actions</h2>
            <div class="action-grid">
                <a href="manage_users.php" class="action-btn">
                    <span class="icon">👥</span>
                    <span class="text">View All Users</span>
                </a>
                <a href="add_user.php" class="action-btn">
                    <span class="icon">➕</span>
                    <span class="text">Add New User</span>
                </a>
                <a href="view_user.php?id=<?php echo $_SESSION['user_id']; ?>" class="action-btn">
                    <span class="icon">👁</span>
                    <span class="text">View My Profile</span>
                </a>
                <a href="edit_user.php?id=<?php echo $_SESSION['user_id']; ?>" class="action-btn">
                    <span class="icon">✏️</span>
                    <span class="text">Edit My Account</span>
                </a>
            </div>
        </div>

        <div class="info-cards">
            <div class="info-card">
                <h3>🎯 CRUD Operations</h3>
                <ul>
                    <li>Create new user accounts</li>
                    <li>Read and view user details</li>
                    <li>Update user information</li>
                    <li>Delete user records</li>
                </ul>
            </div>

            <div class="info-card">
                <h3>🔒 Security Features</h3>
                <ul>
                    <li>SHA-256 password hashing</li>
                    <li>Session-based authentication</li>
                    <li>Protected page access</li>
                    <li>Input validation & sanitization</li>
                </ul>
            </div>

            <div class="info-card">
                <h3>ℹ️ System Information</h3>
                <p>This is a complete PHP user management system with full CRUD functionality.</p>
                <p>All user data is securely stored and managed in a MySQL database.</p>
            </div>
        </div>
    </div>
</body>
</html>