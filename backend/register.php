<?php
require_once 'config/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    try {
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email, $password]);
        $message = "<div class='alert alert-success'> Yay! Bienvenue au club. <a href='login.php'>Connecte-toi ici</a></div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Ops! Email déjà utilisé.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Join Visionary Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --blush: #f5c6d0;
            --rose: #e8899a;
            --deep-rose: #c4607a;
            --mauve: #d4a0b0;
            --cream: #fdf6f8;
            --soft-lavender: #f0e6f0;
            --text-dark: #4a2d38;
            --text-muted: #9c7585;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245,198,208,0.45) 0%, transparent 70%);
            top: -150px;
            right: -100px;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,160,176,0.3) 0%, transparent 70%);
            bottom: -100px;
            left: -80px;
            pointer-events: none;
        }

        .petal {
            position: fixed;
            width: 12px;
            height: 16px;
            border-radius: 50% 0 50% 0;
            background: rgba(245, 198, 208, 0.6);
            animation: floatPetal linear infinite;
            pointer-events: none;
        }

        @keyframes floatPetal {
            0% { transform: translateY(-20px) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 0.6; }
            100% { transform: translateY(110vh) rotate(360deg); opacity: 0; }
        }

        .card-register {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1.5px solid rgba(245, 198, 208, 0.5);
            border-radius: 32px;
            box-shadow:
                0 8px 40px rgba(196, 96, 122, 0.12),
                0 2px 8px rgba(196, 96, 122, 0.06),
                inset 0 1px 0 rgba(255,255,255,0.9);
            padding: 44px 40px;
            width: 420px;
            position: relative;
            animation: cardIn 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .card-register::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--blush), var(--rose));
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(196, 96, 122, 0.3);
        }

        .card-top-icon {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--blush), var(--rose));
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(196, 96, 122, 0.3);
            z-index: 10;
        }

        .card-top-icon svg {
            width: 14px;
            height: 14px;
            fill: white;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.85rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--deep-rose), var(--mauve));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .brand-sub {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 0.88rem;
            color: var(--text-muted);
            margin-top: 4px;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .brand-sub svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0 24px;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(212,160,176,0.4), transparent);
        }

        .divider-icon {
            font-size: 12px;
            color: var(--mauve);
            display: flex;
            align-items: center;
        }

        .divider-icon svg {
            width: 14px;
            height: 14px;
            fill: var(--mauve);
        }

        .form-label {
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .form-control {
            border: 1.5px solid rgba(212, 160, 176, 0.35);
            border-radius: 14px;
            padding: 11px 16px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.92rem;
            color: var(--text-dark);
            background: rgba(253, 246, 248, 0.7);
            transition: all 0.25s ease;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #cba8b4;
        }

        .form-control:focus {
            border-color: var(--rose);
            background: white;
            box-shadow: 0 0 0 4px rgba(232, 137, 154, 0.12);
            outline: none;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--rose) 0%, var(--deep-rose) 100%);
            color: white;
            border: none;
            border-radius: 16px;
            padding: 13px 30px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(196, 96, 122, 0.35);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-register svg {
            width: 16px;
            height: 16px;
            fill: white;
            flex-shrink: 0;
        }

        .btn-register::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
            border-radius: inherit;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(196, 96, 122, 0.45);
            color: white;
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .login-link {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .login-link a {
            color: var(--deep-rose);
            text-decoration: none;
            font-weight: 500;
            border-bottom: 1px dotted var(--rose);
            transition: color 0.2s;
        }

        .login-link a:hover { color: var(--rose); }

        .mb-3 { animation: fadeUp 0.5s ease both; }
        .mb-3:nth-child(1) { animation-delay: 0.15s; }
        .mb-3:nth-child(2) { animation-delay: 0.25s; }
        .mb-3:nth-child(3) { animation-delay: 0.35s; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="petal" style="left:10%; animation-duration:8s; animation-delay:0s; width:10px; height:14px;"></div>
    <div class="petal" style="left:25%; animation-duration:11s; animation-delay:2s; background:rgba(212,160,176,0.5);"></div>
    <div class="petal" style="left:55%; animation-duration:9s; animation-delay:4s; width:8px; height:11px;"></div>
    <div class="petal" style="left:75%; animation-duration:13s; animation-delay:1s;"></div>
    <div class="petal" style="left:88%; animation-duration:7s; animation-delay:3s; background:rgba(240,230,240,0.7);"></div>

    <div class="card-register">

        <div class="card-top-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              
                <path d="M12 2a2.5 2.5 0 0 1 2.5 2.5c0 .47-.13.9-.36 1.28A2.5 2.5 0 0 1 17 8.5a2.5 2.5 0 0 1-2.5 2.5H12v1h2.5A2.5 2.5 0 0 1 17 14.5a2.5 2.5 0 0 1-2.86 2.47c.23.38.36.81.36 1.28A2.5 2.5 0 0 1 12 20.75 2.5 2.5 0 0 1 9.5 18.25c0-.47.13-.9.36-1.28A2.5 2.5 0 0 1 7 14.5a2.5 2.5 0 0 1 2.5-2.5H12v-1H9.5A2.5 2.5 0 0 1 7 8.5a2.5 2.5 0 0 1 2.86-2.72A2.49 2.49 0 0 1 9.5 4.5 2.5 2.5 0 0 1 12 2zm0 9a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
            </svg>
        </div>

        <div class="text-center">
            <div class="brand-title">Visionary Studio</div>
            <div class="brand-sub">
                Commence à manifester tes rêves
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="fill:var(--mauve);">
                    <path d="M12 2l2.09 6.26L21 10.18l-5 4.73 1.18 6.82L12 18.27l-5.18 3.46L8 14.91 3 10.18l6.91-1.92L12 2z"/>
                </svg>
            </div>
        </div>

        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 7.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zm0 3a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm-5.196-.804A5.5 5.5 0 0 0 6 12a5.5 5.5 0 0 0 .804 2.804A2.5 2.5 0 1 1 6.75 9.634zm10.392 0a2.5 2.5 0 1 1-.054 5.17A5.5 5.5 0 0 0 18 12a5.5 5.5 0 0 0-.804-2.804zM12 2a2.5 2.5 0 1 1-1.17 4.73A5.47 5.47 0 0 0 12 6.5a5.47 5.47 0 0 0 1.17-.23A2.5 2.5 0 0 1 12 2zm0 16.5a5.47 5.47 0 0 0 1.17-.23A2.5 2.5 0 1 1 12 22a2.5 2.5 0 0 1-1.17-4.73A5.47 5.47 0 0 0 12 18.5z"/>
                </svg>
            </span>
            <div class="divider-line"></div>
        </div>

        <?= $message ?? ''; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nom d'utilisatrice</label>
                <input type="text" name="username" class="form-control" placeholder="Sara Echffani" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="sara@example.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-register w-100 mt-3">
               
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z"/>
                </svg>
                S'inscrire
            </button>
        </form>

        <div class="text-center mt-4 login-link">
            Déjà membre ? <a href="login.php">Se connecter</a>
        </div>
    </div>

</body>
</html>