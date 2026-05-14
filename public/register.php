<?php
session_start();

require_once "../app/config/database.php";
require_once "../app/models/User.php";
require_once "../app/models/Driver.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    if (empty($nom) || empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        $userModel = new User($pdo);

        if ($userModel->findByEmail($email)) {
            $error = "Cet email existe déjà.";
        } else {
            $userId = $userModel->create($nom, $email, $password, $role);

            if ($role === "chauffeur") {
                $driverModel = new Driver($pdo);
                $driverModel->createForUser($userId);
            }

            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <div class="header header-auth">
        <a href="login.php" class="back-btn">←</a>
        <h1>Inscription</h1>
    </div>

    <div class="section">

        <?php if ($error): ?>
            <p class="status-no"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="nom" placeholder="Votre nom" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="votre.email@example.com" required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label>Rôle</label>

                <div class="role-row">
                    <label class="role-option">
                        <input type="radio" name="role" value="client" checked>
                        <span>Client</span>
                    </label>

                    <label class="role-option">
                        <input type="radio" name="role" value="chauffeur">
                        <span>Chauffeur</span>
                    </label>
                </div>
            </div>

            <button class="btn" type="submit">S'inscrire</button>

        </form>

    </div>

</div>

</body>
</html>