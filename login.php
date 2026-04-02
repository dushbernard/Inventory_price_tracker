<?php
session_start();
include 'includes/db.php';

$error = '';
$success = '';

if(isset($_POST['login'])){
    $identifier = trim($_POST['username']);
    $password = $_POST['password'] ?? '';

    if(empty($identifier) || empty($password)) {
        $error = "Username/email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT username, password FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $identifier, $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $dbPassword = $row['password'];

            if (password_verify($password, $dbPassword)) {
                $_SESSION['user'] = $row['username'];
                header("Location: index.php");
                exit();
            }

            if ($password === $dbPassword) {
                $_SESSION['user'] = $row['username'];
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
                $updateStmt->bind_param('ss', $newHash, $row['username']);
                $updateStmt->execute();

                header("Location: index.php");
                exit();
            }

            $error = "Invalid username/email or password.";
        } else {
            $error = "Invalid username/email or password.";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 60px 50px;
            width: 100%;
            max-width: 450px;
        }

        .error-message {
            color: #c0392b;
            background: #fadbd8;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.95rem;
        }

        .social-login {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 30px;
        }

        .social-button {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: white;
        }

        .google-btn {
            background: #1f2937;
            border: 1px solid #4f46e5;
        }

        .google-btn:hover {
            background: #374151;
        }

        .apple-btn {
            background: white;
            color: #1f2937;
            border: 2px solid #1f2937;
            font-weight: 600;
        }

        .apple-btn:hover {
            background: #f3f4f6;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
            color: #9ca3af;
            font-size: 0.9rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .divider span {
            padding: 0 15px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1f2937;
            font-size: 0.95rem;
        }

        input[type="email"],
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            background: #f9fafb;
        }

        input[type="email"]:focus,
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #4f46e5;
            background: white;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
            accent-color: #4f46e5;
        }

        .checkbox-group label {
            margin: 0;
            font-weight: 500;
            color: #4b5563;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .login-btn {
            width: 100%;
            padding: 13px 16px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .login-btn:hover {
            background: #4338ca;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }

        .forgot-password {
            text-align: center;
        }

        .forgot-password a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #4338ca;
            text-decoration: underline;
        }

        .signup-link {
            text-align: center;
            margin-top: 20px;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .signup-link a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="social-login">
            <button class="social-button google-btn">
                🔵 LOG IN WITH GOOGLE
            </button>
            <button class="social-button apple-btn">
                🍎 Sign in with Apple
            </button>
        </div>

        <div class="divider">
            <span>or</span>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="email">Email or Username</label>
                <input type="text" id="email" name="username" placeholder="Email or Username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember me on this computer</label>
            </div>

            <button type="submit" name="login" class="login-btn">Log In</button>

            <div class="forgot-password">
                <a href="reset.php">Password Reset</a>
            </div>
        </form>

        <div class="signup-link">
            Don't have an account? <a href="register.php">Create an account</a>
        </div>
    </div>
</body>
</html>