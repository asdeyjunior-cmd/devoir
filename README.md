# 🛍️ Dear Shop — Guide d'installation PHP + MySQL

## 📁 Fichiers fournis

| Fichier              | Rôle |
|---------------------|------|
| `create_database.sql` | Crée la base de données et les tables |
| `config.php`          | Connexion PDO à MySQL (à configurer) |
| `inscription.php`     | Page d'inscription avec validation |
| `compte.php`          | Page de connexion sécurisée |
| `mon_compte.php`      | Tableau de bord utilisateur + déconnexion |

---

## ⚙️ Étape 1 — Configurer la base de données

1. Ouvrez **phpMyAdmin** (via XAMPP/WAMP/Laragon)
2. Cliquez sur **"Importer"**
3. Choisissez le fichier `create_database.sql`
4. Cliquez **Exécuter**

Ou via le terminal :
```bash
mysql -u root -p < create_database.sql
```

---

## ⚙️ Étape 2 — Modifier `config.php`

Ouvrez `config.php` et ajustez ces lignes selon votre configuration :

```php
define('DB_HOST', 'localhost');   // Adresse du serveur MySQL
define('DB_USER', 'root');        // Votre nom d'utilisateur MySQL
define('DB_PASS', '');            // Votre mot de passe MySQL
define('DB_NAME', 'dear_shop');   // Nom de la base (ne pas changer)
```

---

## ⚙️ Étape 3 — Placer les fichiers

Copiez **tous les fichiers** dans votre dossier web :
- **XAMPP** : `C:\xampp\htdocs\dear_shop\`
- **WAMP**  : `C:\wamp64\www\dear_shop\`
- **Laragon**: `C:\laragon\www\dear_shop\`

Copiez aussi tous vos anciens fichiers HTML et images dans ce même dossier.

---

## ⚙️ Étape 4 — Renommer vos fichiers HTML en PHP

Pour que `config.php` soit accessible dans les autres pages, renommez :
- `index.html` → `index.php`
- `A_PROPOS.html` → `A_PROPOS.php`
- `contact.html` → `contact.php`
- `mes_commande.html` → `mes_commandes.php`

Et ajoutez au début de chaque fichier renommé :
```php
<?php require_once 'config.php'; ?>
```

---

## 🌐 Étape 5 — Accéder au site

Démarrez Apache + MySQL dans XAMPP, puis ouvrez :

```
http://localhost/dear_shop/index.php
```

---

## 🔒 Sécurité incluse

✅ Mots de passe hashés avec `password_hash()` (bcrypt)  
✅ Requêtes préparées PDO (protection contre les injections SQL)  
✅ Validation côté serveur (âge, email, champs obligatoires)  
✅ Sessions PHP sécurisées  
✅ Données échappées avec `htmlspecialchars()` (protection XSS)  

---

## 📊 Structure de la base de données

### Table `utilisateurs`
| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Identifiant unique |
| nom | VARCHAR(100) | Nom de famille |
| prenom | VARCHAR(100) | Prénom |
| contact | VARCHAR(20) | Numéro de téléphone |
| sexe | ENUM | masculin / feminin |
| date_naissance | DATE | Date de naissance |
| ville | VARCHAR(100) | Ville de résidence |
| quartier | VARCHAR(100) | Quartier |
| pays | VARCHAR(10) | Code pays (ci, fr, etc.) |
| email | VARCHAR(150) UNIQUE | Adresse email |
| mot_de_passe | VARCHAR(255) | Hash bcrypt |
| date_inscription | DATETIME | Date de création du compte |
| derniere_connexion | DATETIME | Dernière connexion |
| actif | TINYINT | 1=actif, 0=désactivé |

### Table `commandes`
| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Identifiant |
| utilisateur_id | INT | Lien vers utilisateurs |
| produit_nom | VARCHAR(200) | Nom du produit |
| quantite | INT | Quantité commandée |
| prix_unitaire | DECIMAL | Prix en FCFA |
| statut | ENUM | en_attente / confirmee / expediee / livree / annulee |
| date_commande | DATETIME | Date de la commande |
