<?php
session_start();
$current_time = date("d/m/Y à H:i");

$last_visit = "C'est ta première visite aujourd'hui ! ";
if (isset($_COOKIE['last_visit'])) {
    $last_visit = "Ta dernière visite : " . $_COOKIE['last_visit'];
}

setcookie('last_visit', $current_time, time() + (3600 * 24 * 30), "/");
require_once 'config/db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$stmt = $pdo->prepare("SELECT * FROM boards WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$boards = $stmt->fetchAll(PDO::FETCH_ASSOC); 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Vision Board – Visionary Studio</title>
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
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--cream);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            color: var(--text-dark);
        }

        body::before {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245,198,208,0.35) 0%, transparent 70%);
            top: -150px; right: -100px;
            pointer-events: none; z-index: 0;
        }
        body::after {
            content: '';
            position: fixed;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,160,176,0.25) 0%, transparent 70%);
            bottom: -100px; left: -80px;
            pointer-events: none; z-index: 0;
        }

        .petal {
            position: fixed;
            width: 12px; height: 16px;
            border-radius: 50% 0 50% 0;
            background: rgba(245, 198, 208, 0.55);
            animation: floatPetal linear infinite;
            pointer-events: none; z-index: 0;
        }
        @keyframes floatPetal {
            0%   { transform: translateY(-20px) rotate(0deg); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 0.5; }
            100% { transform: translateY(110vh) rotate(360deg); opacity: 0; }
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(245, 198, 208, 0.4);
            box-shadow: 0 2px 20px rgba(196, 96, 122, 0.07);
            position: sticky; top: 0; z-index: 100;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--deep-rose), var(--mauve));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .navbar-brand svg {
            width: 18px;
            height: 18px;
            fill: var(--rose);
            flex-shrink: 0;
        }

        .user-greeting {
            font-size: 0.88rem;
            color: var(--text-muted);
            line-height: 1.2;
        }
        .user-greeting b {
            color: var(--deep-rose);
            font-weight: 500;
        }
        .user-greeting .last-visit {
            font-size: 0.75rem;
            color: var(--mauve);
        }

        .btn-logout {
            border: 1.5px solid rgba(196, 96, 122, 0.4);
            color: var(--deep-rose);
            border-radius: 20px;
            font-size: 0.82rem;
            padding: 5px 16px;
            background: transparent;
            transition: all 0.25s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-logout svg {
            width: 13px;
            height: 13px;
            fill: currentColor;
        }
        .btn-logout:hover {
            background: linear-gradient(135deg, var(--rose), var(--deep-rose));
            color: white;
            border-color: transparent;
        }

        .main-container {
            position: relative; z-index: 1;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--deep-rose), var(--mauve));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .section-title svg {
            width: 26px;
            height: 26px;
            fill: var(--rose);
            flex-shrink: 0;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--rose), var(--deep-rose));
            color: white;
            border: none;
            border-radius: 20px;
            padding: 10px 24px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(196, 96, 122, 0.3);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .btn-add svg {
            width: 15px;
            height: 15px;
            fill: white;
            flex-shrink: 0;
        }
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 26px rgba(196, 96, 122, 0.42);
            color: white;
        }

        .board-card {
            border: 1.5px solid rgba(245, 198, 208, 0.45);
            border-radius: 24px;
            overflow: hidden;
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 4px 20px rgba(196, 96, 122, 0.08);
            transition: all 0.35s cubic-bezier(0.34, 1.3, 0.64, 1);
            animation: fadeUp 0.5s ease both;
        }
        .board-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 36px rgba(196, 96, 122, 0.18);
            border-color: rgba(232, 137, 154, 0.5);
        }

        .board-card img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .card-body { padding: 18px 20px 20px; }

        .category-badge {
            background: linear-gradient(135deg, var(--blush), var(--rose));
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.3px;
            display: inline-block;
            margin-bottom: 10px;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: var(--deep-rose);
            font-weight: 600;
            margin-bottom: 6px;
        }

        .card-text {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.55;
        }

        .btn-edit {
            border: 1.5px solid rgba(212, 160, 176, 0.5);
            color: var(--text-muted);
            border-radius: 20px;
            font-size: 0.8rem;
            padding: 5px 16px;
            background: transparent;
            text-decoration: none;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-edit svg {
            width: 12px;
            height: 12px;
            fill: currentColor;
        }
        .btn-edit:hover {
            border-color: var(--rose);
            color: var(--deep-rose);
            background: rgba(245, 198, 208, 0.2);
        }

        .btn-delete {
            border: 1.5px solid rgba(196, 96, 122, 0.3);
            color: var(--rose);
            border-radius: 20px;
            font-size: 0.8rem;
            padding: 5px 16px;
            background: transparent;
            text-decoration: none;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-delete svg {
            width: 12px;
            height: 12px;
            fill: currentColor;
        }
        .btn-delete:hover {
            background: linear-gradient(135deg, var(--rose), var(--deep-rose));
            color: white;
            border-color: transparent;
        }

        .empty-state {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(12px);
            border: 1.5px dashed rgba(212, 160, 176, 0.5);
            border-radius: 24px;
            padding: 60px 30px;
            text-align: center;
        }
        .empty-state .empty-icon {
            margin-bottom: 16px;
            display: flex;
            justify-content: center;
        }
        .empty-state .empty-icon svg {
            width: 52px;
            height: 52px;
            fill: var(--blush);
            stroke: var(--rose);
            stroke-width: 0.5;
        }
        .empty-state p {
            color: var(--text-muted);
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 1rem;
        }

        .btn-add-sm {
            font-size: 0.85rem;
            padding: 8px 20px;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .col-md-4:nth-child(1) .board-card { animation-delay: 0.05s; }
        .col-md-4:nth-child(2) .board-card { animation-delay: 0.15s; }
        .col-md-4:nth-child(3) .board-card { animation-delay: 0.25s; }
        .col-md-4:nth-child(4) .board-card { animation-delay: 0.35s; }
        .col-md-4:nth-child(5) .board-card { animation-delay: 0.45s; }
        .col-md-4:nth-child(6) .board-card { animation-delay: 0.55s; }
    </style>
</head>
<body>

    <div class="petal" style="left:8%;  animation-duration:9s;  animation-delay:0s;"></div>
    <div class="petal" style="left:22%; animation-duration:12s; animation-delay:2s; background:rgba(212,160,176,0.5);"></div>
    <div class="petal" style="left:50%; animation-duration:8s;  animation-delay:5s; width:8px; height:11px;"></div>
    <div class="petal" style="left:70%; animation-duration:14s; animation-delay:1s;"></div>
    <div class="petal" style="left:90%; animation-duration:7s;  animation-delay:3s; background:rgba(240,230,240,0.7);"></div>

    <nav class="navbar navbar-expand-lg navbar-custom py-2">
        <div class="container">
            <a class="navbar-brand" href="#">
                Visionary Studio
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 7.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zm0 3a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm-5.196-.804A5.5 5.5 0 0 0 6 12a5.5 5.5 0 0 0 .804 2.804A2.5 2.5 0 1 1 6.75 9.634zm10.392 0a2.5 2.5 0 1 1-.054 5.17A5.5 5.5 0 0 0 18 12a5.5 5.5 0 0 0-.804-2.804zM12 2a2.5 2.5 0 1 1-1.17 4.73A5.47 5.47 0 0 0 12 6.5a5.47 5.47 0 0 0 1.17-.23A2.5 2.5 0 0 1 12 2zm0 16.5a5.47 5.47 0 0 0 1.17-.23A2.5 2.5 0 1 1 12 22a2.5 2.5 0 0 1-1.17-4.73A5.47 5.47 0 0 0 12 18.5z"/>
                </svg>
            </a>
            <div class="d-flex align-items-center gap-3">
                <div class="user-greeting text-end">
                    <span>Bonjour, <b><?= htmlspecialchars($username) ?></b></span><br>
                    <span class="last-visit"><?= $last_visit ?></span>
                </div>
                <a href="logout.php" class="btn-logout">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zm-5 12c-3.31 0-6-2.69-6-6s2.69-6 6-6V5c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8h-2c0 3.31-2.69 6-6 6z"/>
                    </svg>
                    Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5 main-container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <div class="section-title">
                    Mes Rêves &amp; Vision Boards
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2l2.09 6.26L21 10.18l-5 4.73 1.18 6.82L12 18.27l-5.18 3.46L8 14.91 3 10.18l6.91-1.92L12 2z"/>
                    </svg>
                </div>
                <p style="color:var(--text-muted); font-size:0.88rem; margin-top:4px; font-family:'Playfair Display',serif; font-style:italic;">
                    Chaque rêve mérite d'exister
                </p>
            </div>
            <a href="add_board.php" class="btn-add">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                </svg>
                Nouveau Board
            </a>
        </div>

        <div class="row">
            <?php if (empty($boards)): ?>
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 22v-8.5c-1.5 0-4.5-1-4.5-4.5C7.5 5.5 10 3 12 2c2 1 4.5 3.5 4.5 7 0 3.5-3 4.5-4.5 4.5V22h0zm0-8.5c.83 0 2.5-.67 2.5-2.5S13.5 7.17 12 5.5c-1.5 1.67-2.5 3.67-2.5 5.5s1.67 2.5 2.5 2.5z"/>
                            </svg>
                        </div>
                        <p>Tu n'as pas encore créé de board.<br>Commence à manifester tes rêves !</p>
                        
                        <a href="add_board.php" class="btn-add btn-add-sm mt-3">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                            </svg>
                            Créer mon premier board
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($boards as $board): ?>
                    <div class="col-md-4 mb-4">
                        <div class="board-card">
                            <img src="<?= $board['image_url'] ?: 'https://via.placeholder.com/400x250?text=Vision' ?>" alt="Vision">
                            <div class="card-body">
                                <span class="category-badge"><?= htmlspecialchars($board['category']) ?></span>
                                <div class="card-title"><?= htmlspecialchars($board['title']) ?></div>
                                <p class="card-text"><?= htmlspecialchars($board['description']) ?></p>
                                <div class="d-flex justify-content-between mt-3">
                                 
                                    <a href="edit_board.php?id=<?= $board['id'] ?>" class="btn-edit">
                                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zm17.71-10.21a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                        </svg>
                                        Modifier
                                    </a>
                                    <a href="delete_board.php?id=<?= $board['id'] ?>" class="btn-delete"
                                       onclick="return confirm('Es-tu sûre de vouloir supprimer ce rêve ?')">
                                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zm2.46-7.12l1.41-1.41L12 12.59l2.12-2.12 1.41 1.41L13.41 14l2.12 2.12-1.41 1.41L12 15.41l-2.12 2.12-1.41-1.41L10.59 14l-2.13-2.12zM15.5 4l-1-1h-5l-1 1H5v2h14V4z"/>
                                        </svg>
                                        Supprimer
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>