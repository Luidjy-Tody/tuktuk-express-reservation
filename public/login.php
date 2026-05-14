<?php
session_start();

require_once "../app/config/database.php";
require_once "../app/models/User.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $userModel = new User($pdo);
    $user = $userModel->findByEmail($email);

    if ($user && $password === $user["password"]) {
        if ($user["statut"] === "inactif") {
            $error = "Votre compte est désactivé.";
        } else {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nom"] = $user["nom"];
            $_SESSION["role"] = $user["role"];

            if (!empty($_POST["chauffeur_id"])) {
                $_SESSION["selected_chauffeur_id"] = $_POST["chauffeur_id"];
            }

            if ($user["role"] === "client") {
                header("Location: client_public.php");
                exit;
            }

            if ($user["role"] === "chauffeur") {
                header("Location: chauffeur.php");
                exit;
            }

            if ($user["role"] === "admin") {
                header("Location: admin.php");
                exit;
            }
        }
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}

$chauffeurId = $_GET["chauffeur_id"] ?? "";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <div class="header header-auth">
        <a href="index.php" class="back-btn">←</a>
        <h1>Connexion</h1>
    </div>

    <div class="section">

        <?php if ($error): ?>
            <p class="status-no"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="chauffeur_id" value="<?= htmlspecialchars($chauffeurId) ?>">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="votre.email@example.com" required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button class="btn" type="submit">Se connecter</button>
        </form>

        <a class="link" href="register.php">Créer un compte</a>

    </div>

</div>

</body>
</html>