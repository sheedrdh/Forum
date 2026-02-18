<?php
/**
 * index.php
 * ----------
 * Page principale du mini‑forum.
 * - Affiche le formulaire de publication d’un message
 * - Gère la validation & l’insertion sécurisée (prepared statements)
 * - Récupère et affiche les messages du plus récent au plus ancien
 */

require_once 'config.php';                 // <-- connexion à la DB

// ------------------------------------------------------------
// 0️⃣ Initialisation des variables d’erreur / succès
// ------------------------------------------------------------
$errors   = [];    // tableau des messages d’erreur
$success  = '';   // message de succès (ex: "Message publié !" )

// ------------------------------------------------------------
// 1️⃣ Traitement du formulaire (méthode POST)
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1.1 récupère et nettoie les champs
    $name    = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // 1.2 validation côté serveur (pas de champ vide)
    if ($name === '') {
        $errors[] = "Le champ <strong>Nom</strong> ne peut pas être vide.";
    }
    if ($message === '') {
        $errors[] = "Le champ <strong>Message</strong> ne peut pas être vide.";
    }

    // 1.3 si tout est OK, on insère le message en évitant les injections SQL
    if (empty($errors)) {
        // Préparer la requête INSERT avec des placeholders ?
        $sql = "INSERT INTO posts (name, message) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            // Lier les variables (s = string, s = string)
            mysqli_stmt_bind_param($stmt, "ss", $name, $message);

            // Exécuter la requête
            if (mysqli_stmt_execute($stmt)) {
                $success = "Votre message a bien été publié.";
                // Redirection pour éviter le double envoi en rafraîchissant la page
                header("Location: " . $_SERVER['PHP_SELF']);
                exit;
            } else {
                $errors[] = "Erreur lors de l’enregistrement du message : " .
                            mysqli_stmt_error($stmt);
            }
            // Fermer le statement
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Impossible de préparer la requête : " . mysqli_error($conn);
        }
    }
}

// ------------------------------------------------------------
// 2️⃣ Récupération des messages (tri du plus récent au plus ancien)
// ------------------------------------------------------------
$posts = [];
$sql = "SELECT name, message, created_at FROM posts ORDER BY created_at DESC";
$res = mysqli_query($conn, $sql);

if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $posts[] = $row;   // on stocke chaque ligne dans le tableau $posts
    }
    mysqli_free_result($res);
} else {
    $errors[] = "Impossible de charger les messages : " . mysqli_error($conn);
}

// ------------------------------------------------------------
// 3️⃣ Affichage HTML
// ------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mini‑Forum – XAMPP</title>
    <style>
        body {font-family: Arial, sans-serif; margin:30px; background:#f9f9f9;}
        .container {max-width:800px;margin:auto;background:#fff;padding:20px;border-radius:5px;
                     box-shadow:0 0 10px rgba(0,0,0,.1);}
        h1 {text-align:center;}
        form {margin-bottom:30px;}
        input[type=text], textarea {
            width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:4px;
        }
        input[type=submit] {
            background:#28a745;color:#fff;padding:10px 20px;border:none;
            border-radius:4px;cursor:pointer;margin-top:10px;
        }
        .msg {margin:15px 0;padding:15px;background:#e9ecef;border-radius:4px;}
        .msg .author {font-weight:bold;}
        .msg .date {color:#666;font-size:0.9em;}
        .error {color:#d9534f;margin-bottom:10px;}
        .success {color:#28a745;margin-bottom:10px;}
    </style>
</head>
<body>
<div class="container">
    <h1>Mini‑Forum</h1>

    <?php
    // --------------------------------------------------------
    // Affichage des messages d’erreur / de succès
    // --------------------------------------------------------
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo '<div class="error">⚠️ ' . $error . '</div>';
        }
    }
    if ($success) {
        echo '<div class="success">✅ ' . $success . '</div>';
    }
    ?>

    <!-- ----------------------------------------------------
         Formulaire d’envoi d’un nouveau message
         ---------------------------------------------------- -->
    <form method="post" action="">
        <label for="name">Nom :</label>
        <input type="text" id="name" name="name" required
               value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES) ?>">

        <label for="message">Message :</label>
        <textarea id="message" name="message" rows="5" required><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES) ?></textarea>

        <input type="submit" value="Publier le message">
    </form>

    <!-- ----------------------------------------------------
         Affichage des messages enregistrés
         ---------------------------------------------------- -->
    <h2>Messages publiés</h2>

    <?php if (empty($posts)): ?>
        <p>Aucun message pour le moment. Soyez le premier !</p>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="msg">
                <div class="author">
                    <?= htmlspecialchars($post['name'], ENT_QUOTES) ?>
                    <span class="date">
                        (le <?= date('d/m/Y à H:i', strtotime($post['created_at'])) ?>)
                    </span>
                </div>
                <div class="content">
                    <?= nl2br(htmlspecialchars($post['message'], ENT_QUOTES)) ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
</body>
</html>
<?php
// ------------------------------------------------------------
// 4️⃣ Fermeture de la connexion MySQL (bonne pratique)
// ------------------------------------------------------------
mysqli_close($conn);
?>
