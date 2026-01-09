<?php
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Login System</title>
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
        }

        .navbar h2 {
            color: #ffffff;
            font-size: 1.5rem;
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
            background: #1a1a1a;
            border-radius: 12px;
            padding: 40px;
            border: 1px solid #333;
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

        .info-card {
            background: #222;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .info-card h3 {
            color: #ffffff;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }

        .info-card p {
            color: #aaa;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .container {
                padding: 30px 20px;
            }

            .welcome-section h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🔐 Login System</h2>
        <a href="logout.php">Sign Out</a>
    </div>

    <div class="container">
        <div class="welcome-section">
            <h1>👋 Welcome!</h1>
            <p>Hello, <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span></p>
        </div>

        <div class="info-card">
            <h3>✅ Authentication Successful</h3>
            <p>You are now logged in and can access protected content.</p>
            <p>Your session is secure and active.</p>
        </div>

        <div class="info-card">
            <h3>📋 System Features</h3>
            <p>• Secure password hashing using SHA-256</p>
            <p>• Session-based authentication</p>
            <p>• Protected page access control</p>
            <p>• User-friendly interface</p>
        </div>

        <div class="info-card">
            <h3>ℹ️ About This System</h3>
            <p>This is a secure PHP login system with user registration, authentication, and session management.</p>
            <p>All passwords are hashed using SHA-256 before storage.</p>
        </div>
    </div>
</body>
</html>