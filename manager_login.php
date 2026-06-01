<?php
require_once 'user/controllers/AuthController.php';

$auth = new AuthController();
$error = '';

if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'Manager') {
    header('Location: manager_dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['managerlogin'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $result = $auth->loginManager($email, $password);
    if ($result['success']) {
        header('Location: manager_dashboard.php');
        exit;
    } else {
        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Login | Charusat Bank</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Outfit', sans-serif; background: #1e272e; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; color: white; }
        .login-card { background: #2d3436; padding: 40px; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.5); width: 100%; max-width: 400px; text-align: center; }
        .logo { width: 70px; margin-bottom: 20px; border-radius: 50%; }
        .form-group { text-align: left; margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #b2bec3; }
        .form-control { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #444; background: #1e272e; color: white; outline: none; }
        .btn { width: 100%; padding: 12px; background: #00d2d3; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; margin-top: 10px; }
        .error-msg { background: #ee5253; color: white; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="images/charusat_symbol.jpg" alt="Logo" class="logo">
        <h2 style="margin-bottom: 10px;">Manager Portal</h2>
        <p style="color: #b2bec3; margin-bottom: 30px;">Authorized Access Only</p>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="managerlogin" class="btn">Login as Manager</button>
        </form>
    </div>
</body>
</html>
