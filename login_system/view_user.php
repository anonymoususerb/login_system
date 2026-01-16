<?php
require_once 'config.php';
requireLogin();

$user_data = null;
$error = '';


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$user_id = (int)$_GET['id'];


$query = "SELECT id, username, email, created_at FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) == 1) {
    $user_data = mysqli_fetch_assoc($result);
} else {
    $error = "User not found";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User - CRUD System</title>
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
            max-width: 800px;
            margin: 0 auto;
        }

        .card {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        h1 {
            color: #ffffff;
            font-size: 2rem;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            background: #1a2d1a;
            color: #51cf66;
        }

        .alert-error {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #2d1a1a;
            color: #ff6b6b;
            border: 1px solid #4d2020;
        }

        .info-section {
            background: #222;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #2a2a2a;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            flex: 0 0 200px;
            color: #888;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .info-value {
            flex: 1;
            color: #ffffff;
            font-size: 1rem;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #ffffff;
            color: #000000;
        }

        .btn-primary:hover {
            background: #e0e0e0;
        }

        .btn-secondary {
            background: #333;
            color: #ffffff;
        }

        .btn-secondary:hover {
            background: #444;
        }

        .btn-danger {
            background: #dc3545;
            color: #ffffff;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .user-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #ffffff;
            margin: 0 auto 20px;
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

            .card {
                padding: 30px 20px;
            }

            .header {
                flex-direction: column;
                text-align: center;
            }

            h1 {
                font-size: 1.5rem;
            }

            .info-row {
                flex-direction: column;
                gap: 5px;
            }

            .info-label {
                flex: none;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🔐 User Management System</h2>
        <div class="navbar-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_users.php">Manage Users</a>
            <a href="logout.php">Sign Out</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <?php if ($error): ?>
                <div class="alert-error">✗ <?php echo htmlspecialchars($error); ?></div>
                <div class="action-buttons">
                    <a href="manage_users.php" class="btn btn-secondary">← Back to Users</a>
                </div>
            <?php elseif ($user_data): ?>
                <div class="header">
                    <h1>👁 User Details</h1>
                    <?php if ($user_data['id'] == $_SESSION['user_id']): ?>
                        <span class="badge">Current User</span>
                    <?php endif; ?>
                </div>

                <div class="user-icon">
                    <?php echo strtoupper(substr($user_data['username'], 0, 1)); ?>
                </div>

                <div class="info-section">
                    <div class="info-row">
                        <div class="info-label">User ID:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['id']); ?></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Username:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['username']); ?></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Email Address:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['email']); ?></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Registered On:</div>
                        <div class="info-value">
                            <?php echo date('F j, Y \a\t g:i A', strtotime($user_data['created_at'])); ?>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Account Age:</div>
                        <div class="info-value">
                            <?php 
                            $created = new DateTime($user_data['created_at']);
                            $now = new DateTime();
                            $diff = $created->diff($now);
                            
                            if ($diff->days == 0) {
                                echo "Today";
                            } elseif ($diff->days == 1) {
                                echo "1 day";
                            } elseif ($diff->days < 30) {
                                echo $diff->days . " days";
                            } elseif ($diff->days < 365) {
                                $months = floor($diff->days / 30);
                                echo $months . ($months == 1 ? " month" : " months");
                            } else {
                                $years = floor($diff->days / 365);
                                echo $years . ($years == 1 ? " year" : " years");
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="edit_user.php?id=<?php echo $user_data['id']; ?>" class="btn btn-primary">✏️ Edit User</a>
                    <a href="manage_users.php" class="btn btn-secondary">← Back to List</a>
                    <?php if ($user_data['id'] != $_SESSION['user_id']): ?>
                        <a href="manage_users.php?delete=<?php echo $user_data['id']; ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Are you sure you want to delete this user?')">
                           🗑 Delete User
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>