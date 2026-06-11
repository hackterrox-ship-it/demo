<?php
/**
 * Admin Login Page
 */

require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password.';
    } else {
        $result = adminLogin($username, $password);
        if ($result['success']) {
            header('Location: index.php');
            exit;
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login - <?php echo sanitizeOutput(getSetting('firm_name')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f7;
            padding: 24px;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            background: white;
            border-radius: 20px;
            padding: 48px 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .login-logo {
            text-align: center;
            margin-bottom: 32px;
        }
        .login-logo .icon {
            width: 56px;
            height: 56px;
            background: #1d1d1f;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            margin-bottom: 16px;
        }
        .login-logo h1 {
            font-size: 22px;
            font-weight: 600;
            color: #1d1d1f;
        }
        .login-logo p {
            font-size: 14px;
            color: #6e6e73;
            margin-top: 4px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 8px;
        }
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #e8e8ed;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.2s;
            background: #f5f5f7;
        }
        .form-group input:focus {
            outline: none;
            border-color: #0071e3;
            background: white;
            box-shadow: 0 0 0 3px rgba(0,113,227,0.1);
        }
        .login-btn {
            width: 100%;
            padding: 14px;
            background: #0071e3;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
        }
        .login-btn:hover {
            background: #0077ed;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,113,227,0.3);
        }
        .error-msg {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .back-link {
            text-align: center;
            margin-top: 24px;
        }
        .back-link a {
            color: #0071e3;
            text-decoration: none;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-logo">
        <div class="icon"><i class="fas fa-balance-scale"></i></div>
        <h1>Admin Panel</h1>
        <p>Sign in to manage your website</p>
    </div>
    
    <?php if ($error): ?>
    <div class="error-msg">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo sanitizeOutput($error); ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required autocomplete="username" value="<?php echo sanitizeOutput($_POST['username'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="login-btn">Sign In</button>
    </form>
    
    <div class="back-link">
        <a href="<?php echo SITE_URL; ?>"><i class="fas fa-arrow-left"></i> Back to Website</a>
    </div>
</div>

</body>
</html>
