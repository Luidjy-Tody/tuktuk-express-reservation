<?php
session_start();

require_once "../app/config/database.php";
require_once "../app/models/User.php";
require_once "../app/models/Driver.php";
require_once "../app/models/Reservation.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

$userModel = new User($pdo);
$driverModel = new Driver($pdo);
$reservationModel = new Reservation($pdo);

$tab = $_GET["tab"] ?? "clients";

if (isset($_GET["change_status"], $_GET["id"], $_GET["statut"])) {
    $userModel->changeStatus((int) $_GET["id"], $_GET["statut"]);
    header("Location: admin.php?tab=" . $tab);
    exit;
}

$clients = $userModel->getByRole("client");
$chauffeurs = $driverModel->all();
$reservations = $reservationModel->all();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <div class="topbar">
            <h1>Administration</h1>
            <a class="logout" href="logout.php">Déconnexion</a>
        </div>
    </div>

    <div class="section">

        <div class="tabs">
            <a class="<?= $tab === 'clients' ? 'active' : '' ?>" href="admin.php?tab=clients">Clients</a>
            <a class="<?= $tab === 'chauffeurs' ? 'active' : '' ?>" href="admin.php?tab=chauffeurs">Chauffeurs</a>
            <a class="<?= $tab === 'reservations' ? 'active' : '' ?>" href="admin.php?tab=reservations">Réservations</a>
        </div>

        <?php if ($tab === "clients"): ?>
            <h2>Gestion des clients (<?= count($clients) ?>)</h2>

            <?php foreach ($clients as $client): ?>
                <div class="card row">
                    <div>
                        <h3><?= htmlspecialchars($client["nom"]) ?></h3>
                        <p class="info"><?= htmlspecialchars($client["email"]) ?></p>

                        <?php if ($client["statut"] === "actif"): ?>
                            <p class="status-ok">Actif</p>
                        <?php else: ?>
                            <p class="status-no">Inactif</p>
                        <?php endif; ?>
                    </div>

                    <?php if ($client["statut"] === "actif"): ?>
                        <a class="btn btn-small btn-red" href="admin.php?tab=clients&change_status=1&id=<?= $client["id"] ?>&statut=inactif">Désactiver</a>
                    <?php else: ?>
                        <a class="btn btn-small" href="admin.php?tab=clients&change_status=1&id=<?= $client["id"] ?>&statut=actif">Activer</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($tab === "chauffeurs"): ?>
            <h2>Gestion des chauffeurs (<?= count($chauffeurs) ?>)</h2>

            <?php foreach ($chauffeurs as $chauffeur): ?>
                <div class="card row">
                    <div>
                        <h3><?= htmlspecialchars($chauffeur["nom"]) ?></h3>
                        <p class="info"><?= htmlspecialchars($chauffeur["email"]) ?></p>

                        <?php if ($chauffeur["statut"] === "actif"): ?>
                            <p class="status-ok">Actif</p>
                        <?php else: ?>
                            <p class="status-no">Inactif</p>
                        <?php endif; ?>
                    </div>

                    <?php if ($chauffeur["statut"] === "actif"): ?>
                        <a class="btn btn-small btn-red" href="admin.php?tab=chauffeurs&change_status=1&id=<?= $chauffeur["user_id"] ?>&statut=inactif">Désactiver</a>
                    <?php else: ?>
                        <a class="btn btn-small" href="admin.php?tab=chauffeurs&change_status=1&id=<?= $chauffeur["user_id"] ?>&statut=actif">Activer</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($tab === "reservations"): ?>
            <h2>Toutes les réservations (<?= count($reservations) ?>)</h2>

            <?php foreach ($reservations as $r): ?>
                <div class="card">
                    <div class="row">
                        <h3>Réservation #<?= $r["id"] ?></h3>
                        <p><?= htmlspecialchars($r["statut"]) ?></p>
                    </div>

                    <p class="info">
                        Client: <?= htmlspecialchars($r["client_nom"]) ?><br>
                        Chauffeur: <?= htmlspecialchars($r["chauffeur_nom"]) ?><br>
                        Date: <?= htmlspecialchars($r["date_reservation"]) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>

</div>

</body>
</html>