<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Charusat Bank | Modern Banking System</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e272e;
            --accent: #00d2d3;
            --bg: #f5f6fa;
        }
        body { font-family: 'Outfit', sans-serif; background: var(--bg); margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; overflow: hidden; }
        .hero { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, #1e272e 0%, #2d3436 100%); z-index: -1; }
        .hero::after { content: ''; position: absolute; width: 600px; height: 600px; background: var(--accent); filter: blur(200px); opacity: 0.1; top: -200px; right: -200px; border-radius: 50%; }

        .container { text-align: center; color: white; width: 100%; max-width: 900px; padding: 20px; }
        .logo { width: 100px; margin-bottom: 20px; border-radius: 50%; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h1 { font-size: 3rem; margin-bottom: 10px; font-weight: 700; }
        p { color: #b2bec3; font-size: 1.1rem; margin-bottom: 50px; }

        .portal-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .portal-card { background: rgba(255,255,255,0.05); padding: 40px 20px; border-radius: 24px; border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px); transition: 0.4s; text-decoration: none; color: white; }
        .portal-card:hover { transform: translateY(-10px); background: rgba(255,255,255,0.1); border-color: var(--accent); box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .portal-card i { font-size: 3rem; color: var(--accent); margin-bottom: 20px; display: block; }
        .portal-card h2 { font-size: 1.5rem; margin-bottom: 15px; }
        .portal-card p { font-size: 0.9rem; margin-bottom: 0; color: #b2bec3; }

        .btn-launch { display: inline-block; margin-top: 25px; padding: 12px 25px; background: var(--accent); color: white; border-radius: 12px; font-weight: 600; text-decoration: none; transition: 0.3s; }
        .btn-launch:hover { background: #00b894; }
    </style>
</head>
<body>
    <div class="hero"></div>
    <div class="container">
        <img src="images/charusat_symbol.jpg" alt="Logo" class="logo">
        <h1>Charusat Digital Bank</h1>
        <p>Modern, Secure, and Integrated Banking Experience</p>

        <div class="portal-grid">
            <a href="login.php" class="portal-card">
                <i class="fa-solid fa-user-shield"></i>
                <h2>User Portal</h2>
                <p>Transfer money, manage accounts, and request services.</p>
                <div class="btn-launch">Launch User</div>
            </a>

            <a href="manager_login.php" class="portal-card">
                <i class="fa-solid fa-user-gear"></i>
                <h2>Manager Portal</h2>
                <p>Approve transactions, monitor activity, and manage customers.</p>
                <div class="btn-launch">Launch Manager</div>
            </a>

            <a href="cashier_login.php" class="portal-card">
                <i class="fa-solid fa-cash-register"></i>
                <h2>Cashier Portal</h2>
                <p>Handle deposits, withdrawals, and open new accounts.</p>
                <div class="btn-launch">Launch Cashier</div>
            </a>
        </div>

        <div style="margin-top: 60px; font-size: 0.8rem; color: #636e72;">
            &copy; 2026 Charusat Bank. All Rights Reserved. Powered by Antigravity AI.
        </div>
    </div>
</body>
</html>
