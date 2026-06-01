<?php
require_once 'user/controllers/AuthController.php';

$auth = new AuthController();
$error = '';

// If already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: user_dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['userlogin'])) {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $result = $auth->login($email, $password);
        if ($result['success']) {
            $_SESSION['step'] = 'otp';
            // In a real app, send OTP here.
        } else {
            $error = $result['error'];
        }
    } elseif (isset($_POST['verify_otp'])) {
        $otp = $_POST['otp'];
        if ($auth->verifyOTP($otp)) {
            unset($_SESSION['step']);
            header('Location: user_dashboard.php');
            exit;
        } else {
            $error = "Invalid OTP. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Charusat Bank</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2d3436;
            --accent: #0984e3;
            --bg: #f0f2f5;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .logo {
            width: 80px;
            margin-bottom: 20px;
        }
        h2 {
            margin-bottom: 10px;
            color: var(--primary);
        }
        p {
            color: #636e72;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }
        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--primary);
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 1rem;
            transition: 0.3s;
        }
        .form-control:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(9, 132, 227, 0.1);
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        .error-msg {
            background: #ffe5e5;
            color: #d63031;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }
        .links {
            margin-top: 25px;
            font-size: 0.85rem;
        }
        .links a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="images/charusat_symbol.jpg" alt="Logo" class="logo" style="border-radius: 50%;">
        <?php if (!isset($_SESSION['step'])): ?>
            <h2>User Login</h2>
            <p>Access your secure banking portal</p>

            <?php if ($error): ?>
                <div class="error-msg">
                    <i class="fa-solid fa-circle-exmark"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="userlogin" class="btn">Sign In Securely</button>
            </form>
        <?php else: ?>
            <h2>Verify OTP</h2>
            <p>A verification code has been sent to your email. (Simulation: use <b>1234</b>)</p>

            <?php if ($error): ?>
                <div class="error-msg">
                    <i class="fa-solid fa-circle-exmark"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Enter 4-Digit OTP</label>
                    <input type="text" name="otp" class="form-control" placeholder="0000" maxlength="4" style="text-align: center; letter-spacing: 10px; font-size: 1.5rem;" required>
                </div>
                <button type="submit" name="verify_otp" class="btn">Verify & Login</button>
                <div style="margin-top: 15px;">
                    <a href="user_logout.php" style="font-size: 0.8rem; color: #636e72;">Cancel and Go Back</a>
                </div>
            </form>
        <?php endif; ?>

        <div class="links">
            <p>Not a member? <a href="manager_login.php">Manager Login</a></p>
        </div>
    </div>
</body>
</html>
