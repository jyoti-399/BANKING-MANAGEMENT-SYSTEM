<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager | Charusat Bank</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e272e;
            --accent: #00d2d3;
            --sidebar-bg: #2d3436;
            --text-main: #2d3436;
            --text-light: #636e72;
            --bg-body: #f5f6fa;
            --success: #10ac84;
            --danger: #ee5253;
            --warning: #feca57;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; background: var(--bg-body); color: var(--text-main); display: flex; }
        
        .sidebar { width: 280px; height: 100vh; background: var(--sidebar-bg); color: white; position: fixed; padding: 30px 20px; transition: 0.3s; }
        .sidebar .logo { font-size: 1.5rem; font-weight: 700; margin-bottom: 50px; display: flex; align-items: center; gap: 15px; }
        .sidebar .logo img { width: 40px; border-radius: 50%; }
        
        .nav-links { list-style: none; }
        .nav-links li { margin-bottom: 10px; }
        .nav-links a { display: flex; align-items: center; gap: 15px; color: #b2bec3; text-decoration: none; padding: 12px 15px; border-radius: 12px; transition: 0.3s; font-weight: 500; }
        .nav-links a:hover, .nav-links a.active { background: rgba(255,255,255,0.1); color: var(--accent); }
        .nav-links a i { font-size: 1.2rem; }

        .main-content { margin-left: 280px; width: calc(100% - 280px); padding: 40px; }
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 20px; box-shadow: var(--card-shadow); border-bottom: 4px solid transparent; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); border-bottom-color: var(--accent); }
        .stat-card h3 { font-size: 0.9rem; color: var(--text-light); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .stat-card .value { font-size: 1.8rem; font-weight: 700; color: var(--primary); }

        .table-card { background: white; border-radius: 20px; box-shadow: var(--card-shadow); padding: 30px; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 15px; color: var(--text-light); border-bottom: 2px solid #f1f2f6; font-weight: 600; font-size: 0.9rem; }
        td { padding: 15px; border-bottom: 1px solid #f1f2f6; font-size: 0.95rem; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .status-pending { background: #fff4e5; color: #ff9f43; }
        .status-approved { background: #e3fdf1; color: #10ac84; }
        .status-rejected { background: #ffe5e5; color: #ee5253; }
        
        .btn { padding: 10px 20px; border-radius: 10px; border: none; font-weight: 600; cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--accent); color: white; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-sm { padding: 5px 12px; font-size: 0.85rem; }
        
        .search-bar { position: relative; width: 300px; }
        .search-bar input { width: 100%; padding: 12px 15px 12px 45px; border-radius: 12px; border: 1px solid #ddd; background: white; outline: none; }
        .search-bar i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-light); }
    </style>
</head>
<body>
