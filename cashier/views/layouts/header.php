<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier | Charusat Bank</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2980b9;
            --accent: #3498db;
            --sidebar-bg: #2c3e50;
            --text-main: #2c3e50;
            --text-light: #7f8c8d;
            --bg-body: #ecf0f1;
            --success: #27ae60;
            --danger: #c0392b;
            --warning: #f39c12;
            --card-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; background: var(--bg-body); color: var(--text-main); display: flex; }
        
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; position: fixed; padding: 25px 20px; }
        .sidebar .logo { font-size: 1.4rem; font-weight: 700; margin-bottom: 40px; display: flex; align-items: center; gap: 12px; }
        .sidebar .logo img { width: 35px; border-radius: 50%; }
        
        .nav-links { list-style: none; }
        .nav-links li { margin-bottom: 8px; }
        .nav-links a { display: flex; align-items: center; gap: 12px; color: #bdc3c7; text-decoration: none; padding: 12px 15px; border-radius: 10px; transition: 0.3s; font-size: 0.95rem; }
        .nav-links a:hover, .nav-links a.active { background: #34495e; color: white; border-left: 4px solid var(--accent); }

        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 35px; }
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 15px; box-shadow: var(--card-shadow); }
        .stat-card h3 { font-size: 0.8rem; color: var(--text-light); text-transform: uppercase; margin-bottom: 8px; }
        .stat-card .value { font-size: 1.5rem; font-weight: 700; }

        .content-card { background: white; border-radius: 15px; box-shadow: var(--card-shadow); padding: 25px; margin-bottom: 25px; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-size: 1rem; }
        .form-control:focus { border-color: var(--accent); }
        
        .btn { padding: 10px 20px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--accent); color: white; }
        .btn-success { background: var(--success); color: white; }
        .btn-block { width: 100%; justify-content: center; margin-top: 10px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid #eee; font-size: 0.85rem; color: var(--text-light); }
        td { padding: 12px; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        
        .receipt-card { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border: 1px dashed #ccc; }
    </style>
</head>
<body>
