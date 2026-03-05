<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$categories = ['Glow-up', 'Career', 'Travel', 'Health', 'Finance', 'Lifestyle', 'Home', 'Relationships', 'Personal Growth', 'Creative Projects', 'Spirituality'];

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $image_url = $_POST['image_url'];
    $user_id = $_SESSION['user_id']; 

    try {
        $sql = "INSERT INTO boards (user_id, title, description, category, image_url) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $title, $description, $category, $image_url]);
        
        $message = "<div class='alert alert-success'> Board ajouté ! <a href='dashboard.php'>Voir mes boards</a></div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Erreur : " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Board – Visionary Studio</title>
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

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245,198,208,0.4) 0%, transparent 70%);
            top: -150px; right: -100px;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,160,176,0.28) 0%, transparent 70%);
            bottom: -100px; left: -80px;
            pointer-events: none;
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

        .card-add {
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
            width: 100%;
            max-width: 520px;
            position: relative;
            z-index: 1;
            animation: cardIn 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(30px) scale(0.96); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .card-add::before {
            content: '✦';
            position: absolute;
            top: -14px; left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--blush), var(--rose));
            color: white;
            width: 30px; height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            box-shadow: 0 4px 12px rgba(196, 96, 122, 0.3);
        }

        .card-title-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.7rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--deep-rose), var(--mauve));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
            line-height: 1.2;
        }

        .card-subtitle-text {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 0.87rem;
            color: var(--text-muted);
            text-align: center;
            margin-top: 5px;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0 26px;
        }
        .divider-line {
            flex: 1; height: 1px;
            background: linear-gradient(to right, transparent, rgba(212,160,176,0.4), transparent);
        }
        .divider-icon { font-size: 12px; color: var(--mauve); }

        .alert-soft {
            background: rgba(255, 220, 225, 0.55);
            border: 1.5px solid rgba(232, 137, 154, 0.35);
            color: var(--deep-rose);
            border-radius: 14px;
            font-size: 0.875rem;
            padding: 10px 16px;
            margin-bottom: 22px;
            text-align: center;
        }

        .form-label {
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 7px;
            display: block;
        }

        .form-control,
        .form-select {
            border: 1.5px solid rgba(212, 160, 176, 0.35);
            border-radius: 14px;
            padding: 11px 16px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.92rem;
            color: var(--text-dark);
            background: rgba(253, 246, 248, 0.7);
            transition: all 0.25s ease;
            box-shadow: none;
            width: 100%;
        }

        .form-control::placeholder { color: #cba8b4; }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--rose);
            background: white;
            box-shadow: 0 0 0 4px rgba(232, 137, 154, 0.12);
            outline: none;
        }

        textarea.form-control { resize: none; line-height: 1.6; }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23d4a0b0' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
            cursor: pointer;
        }

        .img-preview-wrap {
            margin-top: 10px;
            border-radius: 16px;
            overflow: hidden;
            border: 1.5px solid rgba(212, 160, 176, 0.3);
            display: none;
        }
        .img-preview-wrap img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            display: block;
        }
        .img-preview-wrap.visible { display: block; }

        .field-group {
            margin-bottom: 20px;
            animation: fadeUp 0.45s ease both;
        }
        .field-group:nth-child(1) { animation-delay: 0.10s; }
        .field-group:nth-child(2) { animation-delay: 0.18s; }
        .field-group:nth-child(3) { animation-delay: 0.26s; }
        .field-group:nth-child(4) { animation-delay: 0.34s; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .btn-cancel {
            border: 1.5px solid rgba(212, 160, 176, 0.5);
            color: var(--text-muted);
            border-radius: 20px;
            padding: 10px 24px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            background: transparent;
            text-decoration: none;
            transition: all 0.25s;
        }
        .btn-cancel:hover {
            border-color: var(--rose);
            color: var(--deep-rose);
            background: rgba(245, 198, 208, 0.15);
        }

        .btn-add-submit {
            background: linear-gradient(135deg, var(--rose), var(--deep-rose));
            color: white;
            border: none;
            border-radius: 20px;
            padding: 10px 28px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            box-shadow: 0 6px 18px rgba(196, 96, 122, 0.32);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        .btn-add-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
        }
        .btn-add-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 26px rgba(196, 96, 122, 0.42);
            color: white;
        }
        .btn-add-submit:active { transform: translateY(0); }
    </style>
</head>
<body>

    <div class="petal" style="left:8%;  animation-duration:9s;  animation-delay:0s;"></div>
    <div class="petal" style="left:20%; animation-duration:12s; animation-delay:2s; background:rgba(212,160,176,0.5);"></div>
    <div class="petal" style="left:60%; animation-duration:8s;  animation-delay:5s; width:8px; height:11px;"></div>
    <div class="petal" style="left:78%; animation-duration:14s; animation-delay:1s;"></div>
    <div class="petal" style="left:92%; animation-duration:7s;  animation-delay:3s; background:rgba(240,230,240,0.7);"></div>

    <div class="card-add">

        <div class="card-title-text">Crée ton Nouveau Rêve </div>
        <div class="card-subtitle-text">Pose l'intention, l'univers s'en occupe</div>

        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-icon">✿</span>
            <div class="divider-line"></div>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert-soft"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="field-group">
                <label class="form-label">Titre du Board</label>
                <input type="text" name="title" class="form-control"
                       placeholder="ex: My Dream Office " required>
            </div>

            <div class="field-group">
                <label class="form-label">Catégorie</label>
                <select name="category" class="form-select">
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat ?>"><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field-group">
                <label class="form-label">Lien de l'image</label>
                <input type="url" name="image_url" id="imageInput" class="form-control"
                       placeholder="https://pinterest.com/image.jpg">
                <div class="img-preview-wrap" id="imgPreview">
                    <img src="" alt="Aperçu" id="previewImg">
                </div>
            </div>

            <div class="field-group">
                <label class="form-label">Description / Affirmation</label>
                <textarea name="description" class="form-control" rows="3"
                          placeholder="Qu'est-ce que tu veux manifester ? "></textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="dashboard.php" class="btn-cancel">← Retour</a>
                <button type="submit" class="btn-add-submit">Ajouter </button>
            </div>

        </form>
    </div>

    <script>
        const input = document.getElementById('imageInput');
        const preview = document.getElementById('imgPreview');
        const previewImg = document.getElementById('previewImg');

        input.addEventListener('input', () => {
            const val = input.value.trim();
            if (val) {
                previewImg.src = val;
                preview.classList.add('visible');
            } else {
                preview.classList.remove('visible');
            }
        });
    </script>

</body>
</html>