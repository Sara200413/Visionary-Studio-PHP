<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$countUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$countBoards = $pdo->query("SELECT COUNT(*) FROM boards")->fetchColumn();

$stmt = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC); 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel – Visionary Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --blush: #f5c6d0;
            --rose: #e8899a;
            --deep-rose: #c4607a;
            --mauve: #d4a0b0;
            --cream: #fdf6f8;
            --text-dark: #4a2d38;
            --text-muted: #9c7585;
            --sidebar-w: 240px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--cream);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        body::after {
            content: '';
            position: fixed;
            width: 450px; height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245,198,208,0.28) 0%, transparent 70%);
            bottom: -120px; right: -80px;
            pointer-events: none; z-index: 0;
        }

        .petal {
            position: fixed;
            width: 10px; height: 14px;
            border-radius: 50% 0 50% 0;
            background: rgba(245, 198, 208, 0.45);
            animation: floatPetal linear infinite;
            pointer-events: none; z-index: 0;
        }
        @keyframes floatPetal {
            0%   { transform: translateY(-20px) rotate(0deg); opacity: 0; }
            10%  { opacity: 0.8; }
            90%  { opacity: 0.4; }
            100% { transform: translateY(110vh) rotate(360deg); opacity: 0; }
        }

        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: rgba(255,255,255,0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1.5px solid rgba(245, 198, 208, 0.45);
            box-shadow: 4px 0 24px rgba(196, 96, 122, 0.07);
            padding: 36px 24px;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 50;
        }

        .sidebar-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--deep-rose), var(--mauve));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            line-height: 1.3;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .sidebar-logo svg {
            width: 16px;
            height: 16px;
            fill: var(--rose);
            flex-shrink: 0;
        }

        .sidebar-sub {
            font-size: 0.72rem;
            color: var(--text-muted);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 32px;
        }

        .sidebar-divider {
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(212,160,176,0.4), transparent);
            margin: 16px 0;
        }

        .sidebar-label {
            font-size: 0.7rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--mauve);
            margin-bottom: 12px;
            font-weight: 500;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            border-radius: 12px;
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.22s;
            margin-bottom: 4px;
        }
        .sidebar-link:hover,
        .sidebar-link.active {
            background: linear-gradient(135deg, rgba(245,198,208,0.35), rgba(212,160,176,0.2));
            color: var(--deep-rose);
        }
        .sidebar-link svg {
            width: 17px;
            height: 17px;
            fill: currentColor;
            flex-shrink: 0;
        }

        .sidebar-logout {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            border-radius: 12px;
            color: var(--rose);
            text-decoration: none;
            font-size: 0.87rem;
            font-weight: 500;
            border: 1.5px solid rgba(232,137,154,0.35);
            transition: all 0.25s;
        }
        .sidebar-logout svg {
            width: 17px;
            height: 17px;
            fill: currentColor;
            flex-shrink: 0;
        }
        .sidebar-logout:hover {
            background: linear-gradient(135deg, var(--rose), var(--deep-rose));
            color: white;
            border-color: transparent;
        }

      
        .main-content {
            margin-left: var(--sidebar-w);
            flex: 1;
            padding: 44px 40px;
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--deep-rose), var(--mauve));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 6px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .page-title svg {
            width: 26px;
            height: 26px;
            fill: var(--rose);
            flex-shrink: 0;
        }

        .page-subtitle {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 0.87rem;
            color: var(--text-muted);
            margin-bottom: 36px;
        }

        .stat-card {
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1.5px solid rgba(245, 198, 208, 0.45);
            border-radius: 24px;
            padding: 28px 24px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(196, 96, 122, 0.08);
            transition: all 0.3s cubic-bezier(0.34, 1.3, 0.64, 1);
            animation: fadeUp 0.5s ease both;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(196, 96, 122, 0.16);
        }
        .stat-card:nth-child(1) { animation-delay: 0.05s; }
        .stat-card:nth-child(2) { animation-delay: 0.15s; }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2.6rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--deep-rose), var(--rose));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 6px;
        }
        .stat-label {
            font-size: 0.82rem;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }
        .stat-icon {
            margin-bottom: 10px;
            display: flex;
            justify-content: center;
        }
        .stat-icon svg {
            width: 32px;
            height: 32px;
            fill: var(--blush);
            stroke: var(--rose);
            stroke-width: 0.3;
        }

        .table-card {
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1.5px solid rgba(245, 198, 208, 0.45);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(196, 96, 122, 0.08);
            animation: fadeUp 0.5s ease 0.25s both;
        }

        .table-heading {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: var(--deep-rose);
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-heading svg {
            width: 18px;
            height: 18px;
            fill: var(--rose);
            flex-shrink: 0;
        }

        .table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            font-size: 0.72rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-muted);
            font-weight: 500;
            border: none;
            padding: 10px 14px;
            background: rgba(245, 198, 208, 0.15);
        }
        .table thead th:first-child { border-radius: 12px 0 0 12px; }
        .table thead th:last-child  { border-radius: 0 12px 12px 0; }

        .table tbody tr { transition: background 0.2s; }
        .table tbody tr:hover td { background: rgba(245, 198, 208, 0.1); }
        .table tbody td {
            padding: 13px 14px;
            font-size: 0.88rem;
            color: var(--text-dark);
            border: none;
            border-bottom: 1px solid rgba(212, 160, 176, 0.15);
            vertical-align: middle;
        }
        .table tbody tr:last-child td { border-bottom: none; }

        .user-id    { font-size: 0.78rem; color: var(--mauve); font-weight: 500; }
        .user-name  { font-weight: 500; color: var(--text-dark); }
        .user-email { color: var(--text-muted); font-size: 0.85rem; }
        .user-date  { font-size: 0.82rem; color: var(--text-muted); }

        .btn-del {
            border: 1.5px solid rgba(196, 96, 122, 0.35);
            color: var(--rose);
            border-radius: 20px;
            font-size: 0.78rem;
            padding: 4px 14px;
            background: transparent;
            text-decoration: none;
            transition: all 0.25s;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-del svg {
            width: 11px;
            height: 11px;
            fill: currentColor;
        }
        .btn-del:hover {
            background: linear-gradient(135deg, var(--rose), var(--deep-rose));
            color: white;
            border-color: transparent;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

  
    <div class="petal" style="left:35%; animation-duration:10s; animation-delay:0s;"></div>
    <div class="petal" style="left:55%; animation-duration:13s; animation-delay:3s; background:rgba(212,160,176,0.4);"></div>
    <div class="petal" style="left:80%; animation-duration:8s;  animation-delay:6s; width:8px; height:10px;"></div>

    <aside class="sidebar">
        <div>
            <div class="sidebar-logo">
                Visionary Studio
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 7.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zm0 3a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm-5.196-.804A5.5 5.5 0 0 0 6 12a5.5 5.5 0 0 0 .804 2.804A2.5 2.5 0 1 1 6.75 9.634zm10.392 0a2.5 2.5 0 1 1-.054 5.17A5.5 5.5 0 0 0 18 12a5.5 5.5 0 0 0-.804-2.804zM12 2a2.5 2.5 0 1 1-1.17 4.73A5.47 5.47 0 0 0 12 6.5a5.47 5.47 0 0 0 1.17-.23A2.5 2.5 0 0 1 12 2zm0 16.5a5.47 5.47 0 0 0 1.17-.23A2.5 2.5 0 1 1 12 22a2.5 2.5 0 0 1-1.17-4.73A5.47 5.47 0 0 0 12 18.5z"/>
                </svg>
            </div>
            <div class="sidebar-sub">Espace Admin</div>

            <div class="sidebar-label">Menu</div>
         
            <a href="#" class="sidebar-link active">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 3h8v8H3zm10 0h8v8h-8zM3 13h8v8H3zm10 0h8v8h-8z"/>
                </svg>
                Dashboard
            </a>

            <div class="sidebar-divider"></div>
        </div>

        <a href="logout.php" class="sidebar-logout">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zm-5 12c-3.31 0-6-2.69-6-6s2.69-6 6-6V5c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8h-2c0 3.31-2.69 6-6 6z"/>
            </svg>
            Déconnexion
        </a>
    </aside>

    <main class="main-content">

        <div class="page-title">
            Admin Dashboard
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2l2.09 6.26L21 10.18l-5 4.73 1.18 6.82L12 18.27l-5.18 3.46L8 14.91 3 10.18l6.91-1.92L12 2z"/>
            </svg>
        </div>
        <div class="page-subtitle">Vue d'ensemble de ton Studio</div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                  
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                        </svg>
                    </div>
                    <div class="stat-number"><?= $countUsers ?></div>
                    <div class="stat-label">Utilisatrices</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                  
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 22v-8.5c-1.5 0-4.5-1-4.5-4.5C7.5 5.5 10 3 12 2c2 1 4.5 3.5 4.5 7 0 3.5-3 4.5-4.5 4.5V22h0zm0-8.5c.83 0 2.5-.67 2.5-2.5S13.5 7.17 12 5.5c-1.5 1.67-2.5 3.67-2.5 5.5s1.67 2.5 2.5 2.5z"/>
                        </svg>
                    </div>
                    <div class="stat-number"><?= $countBoards ?></div>
                    <div class="stat-label">Vision Boards</div>
                </div>
            </div>
        </div>

        <div class="table-card">
          
            <div class="table-heading">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                </svg>
                Gestion des Utilisatrices
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom d'utilisatrice</th>
                            <th>Email</th>
                            <th>Inscrite le</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td><span class="user-id">#<?= $user['id'] ?></span></td>
                            <td><span class="user-name"><?= htmlspecialchars($user['username']) ?></span></td>
                            <td><span class="user-email"><?= htmlspecialchars($user['email']) ?></span></td>
                            <td><span class="user-date"><?= date('d/m/Y', strtotime($user['created_at'])) ?></span></td>
                            <td>
                               
                                <a href="delete_user.php?id=<?= $user['id'] ?>" class="btn-del"
                                   onclick="return confirm('Es-tu sûre de vouloir supprimer cette utilisatrice ?')">
                                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zm2.46-7.12l1.41-1.41L12 12.59l2.12-2.12 1.41 1.41L13.41 14l2.12 2.12-1.41 1.41L12 15.41l-2.12 2.12-1.41-1.41L10.59 14l-2.13-2.12zM15.5 4l-1-1h-5l-1 1H5v2h14V4z"/>
                                    </svg>
                                    Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>