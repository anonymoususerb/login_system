<?php
require_once 'config.php';
requireLogin();

$success = '';
$error = '';
$users = [];

// Handle DELETE operation
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    
    // Prevent deleting yourself
    if ($user_id == $_SESSION['user_id']) {
        $error = "You cannot delete your own account!";
    } else {
        $delete_query = "DELETE FROM users WHERE id = $user_id";
        if (mysqli_query($conn, $delete_query)) {
            $success = "User deleted successfully!";
        } else {
            $error = "Error deleting user: " . mysqli_error($conn);
        }
    }
}

// Fetch all users (READ operation)
$query = "SELECT id, username, email, created_at FROM users ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - CRUD System</title>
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

        .navbar a, .btn {
            color: #ffffff;
            text-decoration: none;
            background: #333;
            padding: 10px 20px;
            border-radius: 6px;
            transition: background 0.2s;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-block;
        }

        .navbar a:hover, .btn:hover {
            background: #444;
        }

        .btn-primary {
            background: #ffffff;
            color: #000000;
        }

        .btn-primary:hover {
            background: #e0e0e0;
        }

        .btn-danger {
            background: #dc3545;
            color: #ffffff;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-warning {
            background: #ffc107;
            color: #000000;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-section {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-section h1 {
            color: #ffffff;
            font-size: 2rem;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .alert-success {
            background: #1a2d1a;
            color: #51cf66;
            border: 1px solid #204d20;
        }

        .alert-error {
            background: #2d1a1a;
            color: #ff6b6b;
            border: 1px solid #4d2020;
        }

        .card {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 30px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background: #222;
        }

        th {
            padding: 15px;
            text-align: left;
            color: #ffffff;
            font-weight: 600;
            border-bottom: 2px solid #333;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            color: #aaa;
            border-bottom: 1px solid #2a2a2a;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #222;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .actions a, .actions button {
            padding: 6px 12px;
            font-size: 0.85rem;
            text-decoration: none;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-you {
            background: #1a2d1a;
            color: #51cf66;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state h3 {
            color: #888;
            margin-bottom: 10px;
            font-size: 1.3rem;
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

            .header-section {
                flex-direction: column;
                text-align: center;
            }

            .header-section h1 {
                font-size: 1.5rem;
            }

            table {
                font-size: 0.85rem;
            }

            th, td {
                padding: 10px 8px;
            }

            .actions {
                flex-direction: column;
            }

            .actions a, .actions button {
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
            <a href="logout.php">Sign Out</a>
        </div>
    </div>

    <div class="container">
        <div class="header-section">
            <h1>👥 Manage Users</h1>
            <a href="add_user.php" class="btn btn-primary">➕ Add New User</a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">✓ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">✗ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card">
            <h2 style="color: #ffffff; margin-bottom: 10px;">User Records</h2>
            <p style="color: #888; margin-bottom: 20px;">Total Users: <?php echo count($users); ?></p>

            <?php if (count($users) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($user['username']); ?>
                                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                        <span class="badge badge-you">YOU</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="view_user.php?id=<?php echo $user['id']; ?>" class="btn">👁 View</a>
                                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-warning">✏️ Edit</a>
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <a href="manage_users.php?delete=<?php echo $user['id']; ?>" 
                                               class="btn btn-danger"
                                               onclick="return confirm('Are you sure you want to delete this user?')">🗑 Delete</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No users found</h3>
                    <p>Start by adding a new user to the system.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>