<?php
require_once 'config.php';
requireLogin();

$error = '';
$success = '';
$user_data = null;


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$user_id = (int)$_GET['id'];

// Fetch user data
$query = "SELECT id, username, email FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) == 1) {
    $user_data = mysqli_fetch_assoc($result);
} else {
    header("Location: manage_users.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email)) {
        $error = "Username and email are required";
    } elseif (!isValidEmail($email)) {
        $error = "Invalid email format";
    } else {
        
        $check_query = "SELECT * FROM users WHERE (username='$username' OR email='$email') AND id != $user_id";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Username or email already exists";
        } else {
            // Build update query
            $update_query = "UPDATE users SET username='$username', email='$email'";
            
            
            if (!empty($new_password)) {
                if ($new_password !== $confirm_password) {
                    $error = "Passwords do not match";
                } elseif (strlen($new_password) < 6) {
                    $error = "Password must be at least 6 characters";
                } else {
                    $hashed_password = hashPassword($new_password);
                    $update_query .= ", password='$hashed_password'";
                }
            }
            
            if (empty($error)) {
                $update_query .= " WHERE id = $user_id";
                
                if (mysqli_query($conn, $update_query)) {
                    $success = "User updated successfully!";
                  
                    $user_data['username'] = $username;
                    $user_data['email'] = $email;
                    
                 
                    if ($user_id == $_SESSION['user_id']) {
                        $_SESSION['username'] = $username;
                    }
                } else {
                    $error = "Failed to update user. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - CRUD System</title>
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
            max-width: 700px;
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
            margin-bottom: 10px;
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

        .subtitle {
            color: #888;
            margin-bottom: 30px;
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

        .info-box {
            background: #222;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            color: #888;
            font-size: 0.9rem;
        }

        .info-box strong {
            color: #ffffff;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section-title {
            color: #ffffff;
            font-size: 1.1rem;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #ffffff;
            font-weight: 500;
            font-size: 0.9rem;
        }

        label .required {
            color: #ff6b6b;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #333;
            border-radius: 6px;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.2s;
            background: #000;
            color: #ffffff;
        }

        input:focus {
            outline: none;
            border-color: #666;
        }

        input:disabled {
            background: #1a1a1a;
            color: #666;
            cursor: not-allowed;
        }

        ::placeholder {
            color: #555;
        }

        .helper-text {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        button[type="submit"],
        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        button[type="submit"] {
            background: #ffffff;
            color: #000000;
        }

        button[type="submit"]:hover {
            background: #e0e0e0;
        }

        .btn-secondary {
            background: #333;
            color: #ffffff;
        }

        .btn-secondary:hover {
            background: #444;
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

            .form-actions {
                flex-direction: column;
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
            <div class="header">
                <h1>✏️ Edit User</h1>
                <?php if ($user_data['id'] == $_SESSION['user_id']): ?>
                    <span class="badge">Your Account</span>
                <?php endif; ?>
            </div>
            <p class="subtitle">Update user information</p>

            <?php if ($success): ?>
                <div class="alert alert-success">✓ <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">✗ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="info-box">
                ℹ️ <strong>User ID:</strong> <?php echo htmlspecialchars($user_data['id']); ?>
            </div>

            <form method="POST" action="">
                <div class="form-section">
                    <div class="form-section-title">Account Information</div>
                    
                    <div class="form-group">
                        <label for="username">Username <span class="required">*</span></label>
                        <input type="text" id="username" name="username" 
                               value="<?php echo htmlspecialchars($user_data['username']); ?>"
                               required>
                        <div class="helper-text">Username must be unique</div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user_data['email']); ?>"
                               required>
                        <div class="helper-text">Email must be unique and valid</div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Change Password (Optional)</div>
                    
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" 
                               placeholder="Leave blank to keep current password">
                        <div class="helper-text">Minimum 6 characters</div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               placeholder="Confirm new password">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update_user">💾 Save Changes</button>
                    <a href="manage_users.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>