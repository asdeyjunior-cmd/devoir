<?php
require_once 'config.php';

// Déconnexion
if (isset($_GET['deconnexion'])) {
    session_destroy();
    header('Location: compte.php');
    exit;
}

// Récupérer les infos complètes de l'utilisateur si connecté
$user = null;
$commandes = [];
if (isset($_SESSION['user_id'])) {
    $pdo  = getDB();
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    // Récupérer ses commandes
    $stmt2 = $pdo->prepare("SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY date_commande DESC");
    $stmt2->execute([$_SESSION['user_id']]);
    $commandes = $stmt2->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon Compte — Dear</title>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital@1&family=Cormorant+Garamond:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #c9a84c;
            --gold-dark: #9a7a2e;
            --cream: #fdf6ec;
            --dark: #1a1209;
            --radius: 12px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: linear-gradient(135deg, #fff9f0 0%, #f5e6c8 100%); font-family: 'Cormorant Garamond', serif; min-height: 100vh; }
        .entete { display: flex; align-items: center; gap: 37%; padding: 8px 20px 0; }
        .log { font-family: 'Bodoni Moda', serif; font-style: italic; font-size: 50px; letter-spacing: 2px; margin: 0; }
        nav { display: flex; justify-content: space-between; align-items: center; background: var(--gold); padding: 10px 20px; box-shadow: 0 2px 12px rgba(0,0,0,.15); }
        .search { display: flex; align-items: center; gap: 5px; }
        .search input { padding: 8px; border: 1px solid #ccc; border-radius: 20px; outline: none; width: 200px; }
        .search button { padding: 8px 12px; border: none; border-radius: 50%; background: #c0a060; color: white; cursor: pointer; }
        .menu { display: flex; width: 100%; list-style: none; justify-content: space-evenly; align-items: center; padding: 0; margin: 0; }
        .menu a { color: white; text-decoration: none; font-size: 18px; transition: color .2s; }
        .menu a:hover { color: var(--dark); }

        /* ── CONTENT ── */
        .page-wrapper { max-width: 900px; margin: 40px auto 80px; padding: 0 20px; }
        .page-title { font-size: 2rem; color: var(--dark); margin-bottom: 30px; text-decoration: underline; text-underline-offset: 6px; }

        /* ── PROFIL CARD ── */
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 36px 40px;
            box-shadow: 0 8px 40px rgba(180,130,0,.15);
            border: 1px solid rgba(201,168,76,.25);
            margin-bottom: 30px;
        }
        .profile-header {
            display: flex;
            align-items: center;
            gap: 24px;
            margin-bottom: 28px;
            padding-bottom: 24px;
            border-bottom: 1px solid #f0e0b0;
        }
        .avatar {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: white; font-family: 'Bodoni Moda', serif;
            font-style: italic; flex-shrink: 0;
        }
        .profile-name { font-size: 1.8rem; color: var(--dark); margin-bottom: 4px; }
        .profile-email { color: #888; font-size: 1rem; }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }
        .info-item label {
            display: block;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #aaa;
            margin-bottom: 4px;
        }
        .info-item span {
            font-size: 1.05rem;
            color: var(--dark);
            font-weight: 600;
        }

        /* ── BUTTONS ── */
        .btn-group { display: flex; gap: 14px; margin-top: 24px; flex-wrap: wrap; }
        .btn {
            padding: 10px 24px; border-radius: var(--radius);
            font-family: 'Cormorant Garamond', serif;
            font-size: 1rem; font-weight: 600; cursor: pointer;
            text-decoration: none; display: inline-block; transition: .2s;
        }
        .btn-gold { background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: white; border: none; }
        .btn-gold:hover { box-shadow: 0 4px 16px rgba(180,130,0,.35); transform: translateY(-1px); }
        .btn-outline { background: transparent; border: 1.5px solid #ddd; color: #666; }
        .btn-outline:hover { border-color: var(--gold); color: var(--gold-dark); }

        /* ── COMMANDES ── */
        .commandes-card {
            background: white;
            border-radius: 20px;
            padding: 36px 40px;
            box-shadow: 0 8px 40px rgba(180,130,0,.15);
            border: 1px solid rgba(201,168,76,.25);
        }
        .commandes-card h2 { font-size: 1.4rem; color: var(--dark); margin-bottom: 20px; }
        .empty-state { text-align: center; color: #bbb; padding: 30px; font-size: 1.1rem; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 1px; color: #aaa; padding-bottom: 10px; border-bottom: 1px solid #f0e0b0; }
        td { padding: 12px 0; border-bottom: 1px solid #f8f0e0; font-size: 1rem; color: var(--dark); }
        .badge {
            display: inline-block; padding: 3px 10px; border-radius: 20px;
            font-size: 0.78rem; font-weight: 700; text-transform: uppercase;
        }
        .badge-attente  { background: #fff3cd; color: #856404; }
        .badge-confirmee{ background: #cce5ff; color: #004085; }
        .badge-expediee { background: #d4edda; color: #155724; }
        .badge-livree   { background: #d1ecf1; color: #0c5460; }
        .badge-annulee  { background: #f8d7da; color: #721c24; }

        /* ── NOT LOGGED ── */
        .not-logged {
            text-align: center;
            padding: 60px 20px;
        }
        .not-logged h2 { font-size: 1.8rem; color: var(--dark); margin-bottom: 16px; }
        .not-logged p { color: #888; margin-bottom: 30px; font-size: 1.05rem; }
        .btn-pair { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }

        /* FOOTER */
        footer { background: var(--gold); color: darkblue; padding: 40px 20px 10px; margin-top: 50px; }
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
        @media(max-width:640px){ .info-grid{grid-template-columns:1fr;} .profile-card,.commandes-card{padding:24px 18px;} }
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

<div class="page-wrapper">
    <?php if ($user): ?>
        <h1 class="page-title">👋 Bonjour, <?= htmlspecialchars($user['prenom']) ?> !</h1>

        <!-- PROFIL -->
        <div class="profile-card">
            <div class="profile-header">
                <div class="avatar"><?= mb_strtoupper(mb_substr($user['prenom'], 0, 1)) ?></div>
                <div>
                    <div class="profile-name"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></div>
                    <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <label>Contact</label>
                    <span><?= htmlspecialchars($user['contact']) ?></span>
                </div>
                <div class="info-item">
                    <label>Sexe</label>
                    <span><?= ucfirst($user['sexe']) ?></span>
                </div>
                <div class="info-item">
                    <label>Date de naissance</label>
                    <span><?= date('d/m/Y', strtotime($user['date_naissance'])) ?></span>
                </div>
                <div class="info-item">
                    <label>Pays</label>
                    <span><?= strtoupper(htmlspecialchars($user['pays'])) ?></span>
                </div>
                <div class="info-item">
                    <label>Ville</label>
                    <span><?= htmlspecialchars($user['ville']) ?></span>
                </div>
                <div class="info-item">
                    <label>Quartier</label>
                    <span><?= htmlspecialchars($user['quartier']) ?></span>
                </div>
                <div class="info-item">
                    <label>Membre depuis</label>
                    <span><?= date('d/m/Y', strtotime($user['date_inscription'])) ?></span>
                </div>
                <div class="info-item">
                    <label>Dernière connexion</label>
                    <span><?= $user['derniere_connexion'] ? date('d/m/Y à H:i', strtotime($user['derniere_connexion'])) : 'Première connexion' ?></span>
                </div>
            </div>

            <div class="btn-group">
                <a href="index.php" class="btn btn-gold">🛍️ Faire des achats</a>
                <a href="mes_commandes.php" class="btn btn-outline">📦 Mes commandes</a>
                <a href="mon_compte.php?deconnexion=1" class="btn btn-outline"
                   onclick="return confirm('Voulez-vous vraiment vous déconnecter ?')">🚪 Déconnexion</a>
            </div>
        </div>

        <!-- DERNIÈRES COMMANDES -->
        <div class="commandes-card">
            <h2>📦 Mes dernières commandes</h2>
            <?php if (empty($commandes)): ?>
                <div class="empty-state">Vous n'avez pas encore passé de commande.<br><a href="index.php" style="color:var(--gold-dark)">Découvrir nos produits →</a></div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Qté</th>
                            <th>Prix unitaire</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $cmd): ?>
                        <tr>
                            <td><?= htmlspecialchars($cmd['produit_nom']) ?></td>
                            <td><?= $cmd['quantite'] ?></td>
                            <td><?= number_format($cmd['prix_unitaire'], 0, ',', '.') ?> FCFA</td>
                            <td><?= date('d/m/Y', strtotime($cmd['date_commande'])) ?></td>
                            <td>
                                <?php
                                $badges = ['en_attente'=>'badge-attente','confirmee'=>'badge-confirmee',
                                           'expediee'=>'badge-expediee','livree'=>'badge-livree','annulee'=>'badge-annulee'];
                                $labels = ['en_attente'=>'En attente','confirmee'=>'Confirmée',
                                           'expediee'=>'Expédiée','livree'=>'Livrée','annulee'=>'Annulée'];
                                $s = $cmd['statut'];
                                ?>
                                <span class="badge <?= $badges[$s] ?? '' ?>"><?= $labels[$s] ?? $s ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- NON CONNECTÉ -->
        <div class="not-logged">
            <h2>Vous n'êtes pas connecté</h2>
            <p>Connectez-vous ou créez un compte pour accéder à vos informations et commandes.</p>
            <div class="btn-pair">
                <a href="compte.php" class="btn btn-gold">Se connecter</a>
                <a href="inscription.php" class="btn btn-outline">Créer un compte</a>
            </div>
        </div>
    <?php endif; ?>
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
