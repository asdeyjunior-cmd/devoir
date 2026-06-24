<?php
require_once 'config.php';

// Déjà connecté → rediriger
if (isset($_SESSION['user_id'])) {
    header('Location: mon_compte.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $mdp   = $_POST['mot_de_passe'] ?? '';

    if (empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? AND actif = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            // Connexion réussie
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_nom']   = $user['prenom'] . ' ' . $user['nom'];
            $_SESSION['user_email'] = $user['email'];

            // Mettre à jour la dernière connexion
            $pdo->prepare("UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = ?")
                ->execute([$user['id']]);

            header('Location: mon_compte.php');
            exit;
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Dear</title>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital@1&family=Cormorant+Garamond:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #c9a84c;
            --gold-light: #f0d080;
            --gold-dark: #9a7a2e;
            --cream: #fdf6ec;
            --dark: #1a1209;
            --radius: 12px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: linear-gradient(135deg, #fff9f0 0%, #f5e6c8 100%);
            font-family: 'Cormorant Garamond', serif;
            min-height: 100vh;
        }
        .entete { display: flex; align-items: center; gap: 37%; padding: 8px 20px 0; }
        .log { font-family: 'Bodoni Moda', serif; font-style: italic; font-size: 50px; letter-spacing: 2px; margin: 0; }
        nav { display: flex; justify-content: space-between; align-items: center; background: var(--gold); padding: 10px 20px; box-shadow: 0 2px 12px rgba(0,0,0,.15); }
        .search { display: flex; align-items: center; gap: 5px; }
        .search input { padding: 8px; border: 1px solid #ccc; border-radius: 20px; outline: none; width: 200px; }
        .search button { padding: 8px 12px; border: none; border-radius: 50%; background: #c0a060; color: white; cursor: pointer; }
        .menu { display: flex; width: 100%; list-style: none; justify-content: space-evenly; align-items: center; padding: 0; margin: 0; }
        .menu a { color: white; text-decoration: none; font-size: 18px; transition: color .2s; }
        .menu a:hover { color: var(--dark); }

        /* ── LOGIN CARD ── */
        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
        }
        .login-card {
            background: white;
            border-radius: 24px;
            padding: 48px 52px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 12px 50px rgba(180,130,0,0.18);
            border: 1px solid rgba(201,168,76,0.2);
        }
        .login-logo {
            text-align: center;
            font-family: 'Bodoni Moda', serif;
            font-style: italic;
            font-size: 3rem;
            color: var(--gold-dark);
            margin-bottom: 6px;
        }
        .login-subtitle {
            text-align: center;
            color: #999;
            font-size: 1rem;
            margin-bottom: 32px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .alert-error {
            background: #fff0f0;
            border: 1px solid #f5b0b0;
            color: #b00;
            border-radius: var(--radius);
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        .alert-success {
            background: #f0fff4;
            border: 1px solid #86efac;
            color: #166534;
            border-radius: var(--radius);
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .field { margin-bottom: 20px; }
        label { display: block; font-size: 0.82rem; font-weight: 600; color: #666; margin-bottom: 7px; letter-spacing: 0.5px; text-transform: uppercase; }
        input[type="email"], input[type="password"] {
            width: 100%; padding: 12px 16px;
            border: 1.5px solid #e0d0a0;
            border-radius: var(--radius);
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.05rem;
            background: #fffdf7;
            color: var(--dark);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,168,76,0.18); }

        .btn-login {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: white; border: none;
            border-radius: var(--radius);
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.15rem; font-weight: 600;
            letter-spacing: 2px; cursor: pointer;
            transition: transform .15s, box-shadow .15s;
            margin-top: 8px;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(180,130,0,.35); }

        .divider { text-align: center; margin: 22px 0; color: #ccc; font-size: 0.85rem; position: relative; }
        .divider::before, .divider::after { content: ''; position: absolute; top: 50%; width: 40%; height: 1px; background: #e8d9a8; }
        .divider::before { left: 0; }
        .divider::after { right: 0; }

        .register-link { text-align: center; color: #777; font-size: 1rem; }
        .register-link a { color: var(--gold-dark); font-weight: 600; text-decoration: none; }
        .register-link a:hover { text-decoration: underline; }

        /* FOOTER */
        footer { background: var(--gold); color: darkblue; padding: 40px 20px 10px; margin-top: 20px; }
        .footer-container { max-width: 1200px; margin: auto; }
        .footer-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; }
        .footer-top h2 { font-size: 28px; }
        .socials { display: flex; gap: 10px; }
        .socials a { width: 35px; height: 35px; background: #1c2547; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration: none; transition: .3s; }
        .socials a:hover { background: #3a86ff; }
        hr { border: none; height: 1px; background: white; margin: 25px 0; }
        .footer-content { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 30px; }
        .footer-section { min-width: 200px; flex: 1; }
        .footer-section h3 { margin-bottom: 15px; font-size: 18px; }
        .footer-section a { display: block; color: darkblue; text-decoration: none; margin-bottom: 10px; transition: .3s; }
        .footer-section a:hover { padding-left: 5px; }
        .footer-section input { width: 100%; padding: 10px; border: none; border-radius: 5px; margin-bottom: 10px; }
        .footer-section button { width: 100%; padding: 10px; border: none; background: #3a86ff; color: white; border-radius: 5px; cursor: pointer; }
        .footer-bottom { text-align: center; margin-top: 30px; border-top: 1px solid white; padding-top: 15px; color: darkblue; }
    </style>
</head>
<body>
<header>
    <div class="entete">
        <div class="logo"><img src="photo_2026-05-14_19-56-17.jpg" alt="Dear" width="70" height="50"></div>
        <h1 class="log">Dear</h1>
    </div>
    <nav>
        <div class="search">
            <input type="text" placeholder="Rechercher un produit...">
            <button>🔍</button>
        </div>
        <ul class="menu">
            <li><a href="index.php">Accueil</a></li>
            <li><a href="A_PROPOS.php">À propos</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="mon_compte.php">Mon compte</a></li>
            <li><a href="mes_commandes.php">Mes commandes</a></li>
        </ul>
    </nav>
</header>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-logo">Dear</div>
        <p class="login-subtitle">Connexion à votre compte</p>

        <?php if (!empty($erreur)): ?>
            <div class="alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['inscription']) && $_GET['inscription'] === 'ok'): ?>
            <div class="alert-success">🎉 Inscription réussie ! Vous êtes maintenant connecté.</div>
        <?php endif; ?>

        <form method="POST" action="compte.php">
            <div class="field">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email"
                       placeholder="john.doe@example.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">SE CONNECTER</button>
        </form>

        <div class="divider">ou</div>
        <p class="register-link">Pas encore de compte ? <a href="inscription.php">S'inscrire gratuitement</a></p>
    </div>
</div>

<footer>
    <div class="footer-container">
        <div class="footer-top">
            <h2>Dear</h2>
            <div class="socials">
                <a href="#">F</a><a href="#">T</a><a href="#">I</a><a href="#">Y</a>
            </div>
        </div>
        <hr>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Compagnie</h3>
                <a href="index.php">Accueil</a>
                <a href="contact.php">Contact</a>
                <a href="A_PROPOS.php">À propos</a>
            </div>
            <div class="footer-section">
                <h3>Compte</h3>
                <a href="mon_compte.php">Mon profil</a>
                <a href="compte.php">Connexion</a>
                <a href="inscription.php">Inscription</a>
            </div>
            <div class="footer-section">
                <h3>Abonnement</h3>
                <input type="email" placeholder="Votre email">
                <button>S'abonner</button>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy;2026 Dear Shop — Tous droits réservés</p>
        </div>
    </div>
</footer>
</body>
</html>
