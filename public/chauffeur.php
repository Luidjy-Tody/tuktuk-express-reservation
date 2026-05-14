<?php
session_start();

require_once "../app/config/database.php";
require_once "../app/models/Driver.php";
require_once "../app/models/Reservation.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "chauffeur") {
    header("Location: login.php");
    exit;
}

$driverModel = new Driver($pdo);
$reservationModel = new Reservation($pdo);

$driver = $driverModel->getByUserId($_SESSION["user_id"]);

if (!$driver) {
    die("Profil chauffeur introuvable.");
}

function uploadImage($fileInputName)
{
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]["error"] !== 0) {
        return null;
    }

    $allowedTypes = ["image/jpeg", "image/png", "image/jpg", "image/webp"];

    if (!in_array($_FILES[$fileInputName]["type"], $allowedTypes)) {
        return null;
    }

    $extension = pathinfo($_FILES[$fileInputName]["name"], PATHINFO_EXTENSION);
    $newName = uniqid() . "." . $extension;

    $uploadDir = "assets/uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $destination = $uploadDir . $newName;

    move_uploaded_file($_FILES[$fileInputName]["tmp_name"], $destination);

    return $destination;
}

if (isset($_GET["delete_photo"])) {
    if ($_GET["delete_photo"] === "profil") {
        $driverModel->removePhotoProfil($_SESSION["user_id"]);
    }

    if ($_GET["delete_photo"] === "tuktuk") {
        $driverModel->removePhotoTuktuk($_SESSION["user_id"]);
    }

    header("Location: chauffeur.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_profile"])) {
    $telephone = trim($_POST["telephone"]);
    $disponible = isset($_POST["disponible"]) ? 1 : 0;

    $photoProfil = $driver["photo_profil"];
    $photoTuktuk = $driver["photo_tuktuk"];

    $newPhotoProfil = uploadImage("photo_profil");
    $newPhotoTuktuk = uploadImage("photo_tuktuk");

    if ($newPhotoProfil !== null) {
        $photoProfil = $newPhotoProfil;
    }

    if ($newPhotoTuktuk !== null) {
        $photoTuktuk = $newPhotoTuktuk;
    }

    $driverModel->updateProfile(
        $_SESSION["user_id"],
        $telephone,
        $photoProfil,
        $photoTuktuk,
        $disponible
    );

    header("Location: chauffeur.php");
    exit;
}

if (isset($_GET["action"], $_GET["id"])) {
    $id = (int) $_GET["id"];

    if ($_GET["action"] === "accept") {
        $reservationModel->updateStatus($id, "acceptée");
    }

    if ($_GET["action"] === "refuse") {
        $reservationModel->refuseForChauffeur($id, $driver["id"]);
    }

    if ($_GET["action"] === "finish") {
        $reservationModel->updateStatus($id, "terminée");
    }

    header("Location: chauffeur.php");
    exit;
}

$driver = $driverModel->getByUserId($_SESSION["user_id"]);
$reservations = $reservationModel->byChauffeur($driver["id"]);
$editProfile = isset($_GET["edit_profile"]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Chauffeur</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <div class="topbar">
            <h1>Espace Chauffeur</h1>
            <a class="logout" href="logout.php">Déconnexion</a>
        </div>
    </div>

    <div class="section">

        <h2>Mon profil chauffeur</h2>

        <?php if (!$editProfile): ?>
            <div class="card">
                <div class="row">
                    <h3>Informations</h3>
                    <a class="btn btn-small btn-outline" href="chauffeur.php?edit_profile=1">Modifier</a>
                </div>

                <p class="info">📞 <?= htmlspecialchars($driver["telephone"] ?: "Aucun numéro") ?></p>

                <p class="info">Photo de profil</p>
                <img class="profile-img" src="<?= htmlspecialchars($driver["photo_profil"] ?: "https://via.placeholder.com/120") ?>">

                <p class="info">Photo du tuk-tuk</p>
                <img class="tuktuk-img" src="<?= htmlspecialchars($driver["photo_tuktuk"] ?: "https://via.placeholder.com/500x250") ?>">

                <hr>

                <div class="row">
                    <p>Statut de disponibilité</p>

                    <?php if ($driver["disponible"]): ?>
                        <span class="status-box">✓ Disponible</span>
                    <?php else: ?>
                        <span class="status-no">✕ Non disponible</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($editProfile): ?>
            <div class="card">
                <h2>Modifier le profil</h2>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="update_profile" value="1">

                    <div class="form-group">
                        <label>Numéro de téléphone</label>
                        <input type="text" name="telephone" value="<?= htmlspecialchars($driver["telephone"] ?? "") ?>">
                    </div>

                    <div class="form-group">
                        <label>Photo de profil</label>

                        <img class="profile-img" src="<?= htmlspecialchars($driver["photo_profil"] ?: "https://via.placeholder.com/120") ?>">

                        <?php if (!empty($driver["photo_profil"])): ?>
                            <a class="delete-photo" href="chauffeur.php?delete_photo=profil">×</a>
                        <?php endif; ?>

                        <br>

                        <label class="btn-file">
                            📷 Choisir une photo
                            <input type="file" name="photo_profil" accept="image/*">
                        </label>
                    </div>

                    <div class="form-group">
                        <label>Photo du tuk-tuk</label>

                        <img class="tuktuk-img" src="<?= htmlspecialchars($driver["photo_tuktuk"] ?: "https://via.placeholder.com/500x250") ?>">

                        <?php if (!empty($driver["photo_tuktuk"])): ?>
                            <a class="delete-photo" href="chauffeur.php?delete_photo=tuktuk">×</a>
                        <?php endif; ?>

                        <br>

                        <label class="btn-file">
                            📷 Choisir une photo
                            <input type="file" name="photo_tuktuk" accept="image/*">
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-row">
                            <input type="checkbox" name="disponible" <?= $driver["disponible"] ? "checked" : "" ?>>
                            <span>Disponible</span>
                        </label>
                    </div>

                    <div class="row">
                        <button class="btn" type="submit">Enregistrer</button>
                        <a class="btn btn-outline" href="chauffeur.php">Annuler</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <h2>Nouvelles demandes</h2>

        <?php foreach ($reservations as $r): ?>
            <?php if ($r["statut"] === "en attente"): ?>
                <div class="card">
                    <h3>👤 <?= htmlspecialchars($r["client_nom"]) ?></h3>

                    <p class="info">
                        📍 <?= htmlspecialchars($r["depart"]) ?><br>
                        ➤ <?= htmlspecialchars($r["destination"]) ?><br>
                        🕒 <?= htmlspecialchars($r["date_reservation"]) ?>
                    </p>

                    <div class="row">
                        <a class="btn btn-small" href="chauffeur.php?action=accept&id=<?= $r["id"] ?>">Accepter</a>
                        <a class="btn btn-small btn-red" href="chauffeur.php?action=refuse&id=<?= $r["id"] ?>">Refuser</a>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <h2>Trajets acceptés</h2>

        <?php foreach ($reservations as $r): ?>
            <?php if ($r["statut"] === "acceptée"): ?>
                <div class="card">
                    <h3>👤 <?= htmlspecialchars($r["client_nom"]) ?></h3>

                    <p class="info">
                        📍 <?= htmlspecialchars($r["depart"]) ?><br>
                        ➤ <?= htmlspecialchars($r["destination"]) ?><br>
                        🕒 <?= htmlspecialchars($r["date_reservation"]) ?>
                    </p>

                    <a class="btn" href="chauffeur.php?action=finish&id=<?= $r["id"] ?>">Marquer comme terminé</a>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

    </div>

</div>

</body>
</html>