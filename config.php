<?php
/**
 * config.php
 * ----------
 * Fichier de configuration contenant la connexion à la base de données.
 * À placer dans le même répertoire que index.php.
 */

// ==== Paramètres de connexion (XAMPP) ======================
// Par défaut XAMPP utilise 'root' sans mot de passe.
// Modifiez si vous avez changé ces informations.
define('DB_HOST', 'localhost');   // hôte MySQL
define('DB_USER', 'root');        // utilisateur
define('DB_PASS', '');            // mot de passe (vide sous XAMPP)
define('DB_NAME', 'forum');       // nom de la base créée plus haut

// ==== Ouverture de la connexion ===========================
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ==== Vérification de la connexion =========================
if (mysqli_connect_errno()) {
    // En cas d’erreur on interrompt l’exécution et on affiche le message
    die('Erreur de connexion MySQL : ' . mysqli_connect_error());
}

// ==== Charset UTF‑8 pour éviter les problèmes d’encodage ====
mysqli_set_charset($conn, 'utf8mb4');
?>
