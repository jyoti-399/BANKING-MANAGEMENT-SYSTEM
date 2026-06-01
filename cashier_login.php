<?php
require_once 'user/controllers/AuthController.php';

$auth = new AuthController();
$error = '';

if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'Cashier') {
    header('Location: cashier_dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cashierlogin'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $result = $auth->loginManager($email, $password);
    if ($result['success'] && $result['role'] === 'Cashier') {
        header('Location: cashier_dashboard.php');
        exit;
    } else {
        $error = $result['error'] ?: 'Invalid role for this portal.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cashier Login | Charusat Bank</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Outfit', sans-serif; background: #2c3e50; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; color: white; }
        .login-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); width: 100%; max-width: 400px; text-align: center; color: #2d3436; }
        .logo { width: 70px; margin-bottom: 20px; border-radius: 50%; }
        .form-group { text-align: left; margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #636e72; font-weight: 500; }
        .form-control { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd; background: #f9f9f9; color: #2d3436; outline: none; transition: 0.3s; }
        .form-control:focus { border-color: #3498db; background: white; }
        .btn { width: 100%; padding: 12px; background: #3498db; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; margin-top: 10px; transition: 0.3s; }
        .btn:hover { background: #2980b9; transform: translateY(-2px); }
        .error-msg { background: #ffe5e5; color: #ee5253; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="images/charusat_symbol.jpg" alt="Logo" class="logo">
        <h2 style="margin-bottom: 10px;">Cashier Portal</h2>
        <p style="color: #636e72; margin-bottom: 30px;">Teller Session Login</p>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Cashier Email</label>
                <input type="email" name="email" class="form-control" placeholder="cashier@example.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" name="cashierlogin" class="btn">Start Session</button>
        </form>
    </div>
</body>
</html>
