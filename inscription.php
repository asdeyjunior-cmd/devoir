<?php
require_once 'config.php';

$erreurs = [];
$succes  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── 1. Récupération & nettoyage des champs ──────────────────────────────
    $nom            = trim($_POST['nom']            ?? '');
    $prenom         = trim($_POST['prenom']         ?? '');
    $contact        = trim($_POST['contact']        ?? '');
    $sexe           = trim($_POST['sexe']           ?? '');
    $date_naissance = trim($_POST['date_naissance'] ?? '');
    $ville          = trim($_POST['ville']          ?? '');
    $quartier       = trim($_POST['quartier']       ?? '');
    $pays           = trim($_POST['pays']           ?? '');
    $email          = strtolower(trim($_POST['email'] ?? ''));
    $mdp            = $_POST['mot_de_passe']        ?? '';
    $mdp_confirm    = $_POST['mot_de_passe_confirm'] ?? '';

    // ── 2. Validations ──────────────────────────────────────────────────────
    if (empty($nom))            $erreurs[] = "Le nom est obligatoire.";
    if (empty($prenom))         $erreurs[] = "Le prénom est obligatoire.";
    if (empty($contact))        $erreurs[] = "Le contact est obligatoire.";
    if (empty($ville))          $erreurs[] = "La ville est obligatoire.";
    if (empty($quartier))       $erreurs[] = "Le quartier est obligatoire.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $erreurs[] = "L'adresse email est invalide.";

    if (strlen($mdp) < 6)
        $erreurs[] = "Le mot de passe doit comporter au moins 6 caractères.";

    if ($mdp !== $mdp_confirm)
        $erreurs[] = "Les mots de passe ne correspondent pas.";

    // Vérification de la date de naissance (≥ 18 ans)
    if (!empty($date_naissance)) {
        $naissance = new DateTime($date_naissance);
        $aujourd_hui = new DateTime();
        $age = $aujourd_hui->diff($naissance)->y;
        if ($age < 18)
            $erreurs[] = "Vous devez avoir au moins 18 ans pour vous inscrire.";
    } else {
        $erreurs[] = "La date de naissance est obligatoire.";
    }

    // ── 3. Vérification email unique ────────────────────────────────────────
    if (empty($erreurs)) {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch())
            $erreurs[] = "Cette adresse email est déjà utilisée.";
    }

    // ── 4. Insertion en base ────────────────────────────────────────────────
    if (empty($erreurs)) {
        $hash = password_hash($mdp, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("
            INSERT INTO utilisateurs
                (nom, prenom, contact, sexe, date_naissance, ville, quartier, pays, email, mot_de_passe)
            VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $nom, $prenom, $contact, $sexe,
            $date_naissance, $ville, $quartier, $pays,
            $email, $hash
        ]);

        // Connexion automatique après inscription
        $_SESSION['user_id']  = $pdo->lastInsertId();
        $_SESSION['user_nom'] = $prenom . ' ' . $nom;
        $_SESSION['user_email'] = $email;

        // Redirection vers la page d'accueil
        header('Location: index.php?inscription=ok');
        exit;
    }
}

// ── Valeurs à réafficher dans le formulaire en cas d'erreur ────────────────
$vals = [
    'nom'            => htmlspecialchars($_POST['nom']            ?? ''),
    'prenom'         => htmlspecialchars($_POST['prenom']         ?? ''),
    'contact'        => htmlspecialchars($_POST['contact']        ?? ''),
    'sexe'           => $_POST['sexe']           ?? 'masculin',
    'date_naissance' => htmlspecialchars($_POST['date_naissance'] ?? ''),
    'ville'          => htmlspecialchars($_POST['ville']          ?? ''),
    'quartier'       => htmlspecialchars($_POST['quartier']       ?? ''),
    'pays'           => $_POST['pays']           ?? 'ci',
    'email'          => htmlspecialchars($_POST['email']          ?? ''),
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription — Dear</title>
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

        /* ── HEADER ── */
        .entete {
            display: flex;
            align-items: center;
            gap: 37%;
            padding: 8px 20px 0;
        }
        .log {
            font-family: 'Bodoni Moda', serif;
            font-style: italic;
            font-size: 50px;
            letter-spacing: 2px;
            margin: 0;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--gold);
            padding: 10px 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.15);
        }
        .search { display: flex; align-items: center; gap: 5px; }
        .search input {
            padding: 8px; border: 1px solid #ccc; border-radius: 20px;
            outline: none; width: 200px; font-family: inherit;
        }
        .search button {
            padding: 8px 12px; border: none; border-radius: 50%;
            background: #c0a060; color: white; cursor: pointer;
        }
        .menu { display: flex; width: 100%; list-style: none; justify-content: space-evenly; align-items: center; padding: 0; margin: 0; }
        .menu a { color: white; text-decoration: none; font-size: 18px; transition: color .2s; }
        .menu a:hover { color: var(--dark); }

        /* ── PAGE TITLE ── */
        .page-title {
            text-align: center;
            padding: 32px 20px 10px;
            font-size: 2rem;
            color: var(--dark);
            text-decoration: underline;
            text-underline-offset: 6px;
        }

        /* ── FORM CARD ── */
        .form-card {
            max-width: 680px;
            margin: 20px auto 60px;
            background: white;
            border-radius: 20px;
            padding: 40px 48px;
            box-shadow: 0 8px 40px rgba(180,130,0,0.15);
            border: 1px solid rgba(201,168,76,0.25);
        }

        .form-card h2 {
            font-size: 1.5rem;
            color: var(--gold-dark);
            margin-bottom: 28px;
            text-align: center;
            letter-spacing: 1px;
        }

        /* ── ALERTS ── */
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius);
            margin-bottom: 22px;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .alert-error { background: #fff0f0; border: 1px solid #f5b0b0; color: #b00; }
        .alert-success { background: #f0fff4; border: 1px solid #86efac; color: #166534; }
        .alert ul { padding-left: 18px; }

        /* ── FORM FIELDS ── */
        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }
        .field-full { margin-bottom: 16px; }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"],
        input[type="date"],
        select {
            width: 100%;
            padding: 11px 16px;
            border: 1.5px solid #e0d0a0;
            border-radius: var(--radius);
            font-family: 'Cormorant Garamond', serif;
            font-size: 1rem;
            background: #fffdf7;
            color: var(--dark);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        input:focus, select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,168,76,0.18);
        }

        /* ── SUBMIT BUTTON ── */
        .btn-submit {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: white;
            border: none;
            border-radius: var(--radius);
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.15rem;
            font-weight: 600;
            letter-spacing: 2px;
            cursor: pointer;
            transition: transform .15s, box-shadow .15s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(180,130,0,0.35);
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.95rem;
            color: #777;
        }
        .login-link a { color: var(--gold-dark); font-weight: 600; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }

        /* ── FOOTER ── */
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

        @media(max-width: 640px) {
            .field-row { grid-template-columns: 1fr; }
            .form-card { padding: 24px 18px; }
            .entete { gap: 10%; }
        }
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
    <h2 class="page-title"><u>Inscription</u></h2>
</header>

<main>
    <div class="form-card">
        <h2>✦ Créer mon compte Dear ✦</h2>

        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($erreurs as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="inscription.php" novalidate>

            <div class="field-row">
                <div>
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" placeholder="Doe" value="<?= $vals['nom'] ?>" required>
                </div>
                <div>
                    <label for="prenom">Prénom *</label>
                    <input type="text" id="prenom" name="prenom" placeholder="John" value="<?= $vals['prenom'] ?>" required>
                </div>
            </div>

            <div class="field-row">
                <div>
                    <label for="contact">Contact *</label>
                    <input type="tel" id="contact" name="contact" placeholder="+225 07 XX XX XX" value="<?= $vals['contact'] ?>" required>
                </div>
                <div>
                    <label for="sexe">Sexe *</label>
                    <select id="sexe" name="sexe">
                        <option value="masculin" <?= $vals['sexe']==='masculin'?'selected':'' ?>>Masculin</option>
                        <option value="feminin"  <?= $vals['sexe']==='feminin' ?'selected':'' ?>>Féminin</option>
                    </select>
                </div>
            </div>

            <div class="field-row">
                <div>
                    <label for="date_naissance">Date de naissance *</label>
                    <input type="date" id="date_naissance" name="date_naissance" value="<?= $vals['date_naissance'] ?>" required>
                </div>
                <div>
                    <label for="pays">Pays *</label>
                    <select id="pays" name="pays">
                        <?php
                        $pays_liste = [
                            'ci'=>"Côte d'Ivoire",'gh'=>'Ghana','bf'=>'Burkina Faso','sn'=>'Sénégal',
                            'cm'=>'Cameroun','gq'=>'Guinée Équatoriale','ma'=>'Maroc','dz'=>'Algérie',
                            'tn'=>'Tunisie','ly'=>'Libye','eg'=>'Égypte','sd'=>'Soudan','et'=>'Éthiopie',
                            'ke'=>'Kenya','ug'=>'Uganda','tz'=>'Tanzanie','rw'=>'Rwanda','bi'=>'Burundi',
                            'cd'=>'Congo DRC','cg'=>'Congo Brazzaville','ga'=>'Gabon',
                            'fr'=>'France','es'=>'Espagne','al'=>'Allemagne',
                        ];
                        foreach ($pays_liste as $code => $nom_pays):
                        ?>
                            <option value="<?= $code ?>" <?= $vals['pays']===$code?'selected':'' ?>>
                                <?= htmlspecialchars($nom_pays) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="field-row">
                <div>
                    <label for="ville">Ville *</label>
                    <input type="text" id="ville" name="ville" placeholder="Abidjan" value="<?= $vals['ville'] ?>" required>
                </div>
                <div>
                    <label for="quartier">Quartier *</label>
                    <input type="text" id="quartier" name="quartier" placeholder="Yopougon" value="<?= $vals['quartier'] ?>" required>
                </div>
            </div>

            <div class="field-full">
                <label for="email">Adresse email *</label>
                <input type="email" id="email" name="email" placeholder="john.doe@example.com" value="<?= $vals['email'] ?>" required>
            </div>

            <div class="field-row">
                <div>
                    <label for="mot_de_passe">Mot de passe *</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required>
                </div>
                <div>
                    <label for="mot_de_passe_confirm">Confirmer le mot de passe *</label>
                    <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">S'INSCRIRE</button>
        </form>

        <p class="login-link">Déjà un compte ? <a href="compte.php">Se connecter</a></p>
    </div>
</main>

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
