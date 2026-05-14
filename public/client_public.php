<?php
session_start();

require_once "../app/config/database.php";
require_once "../app/models/Reservation.php";
require_once "../app/models/Driver.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "client") {
    header("Location: login.php");
    exit;
}

$reservationModel = new Reservation($pdo);

if (isset($_GET["cancel_id"])) {
    $reservationModel->cancelByClient(
        (int) $_GET["cancel_id"],
        $_SESSION["user_id"]
    );

    header("Location: client_public.php");
    exit;
}

$driverModel = new Driver($pdo);

$reservations = $reservationModel->byClient($_SESSION["user_id"]);
$drivers = $driverModel->all();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Client</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <div class="header">
         <div class="topbar topbar-3">
            <h1>Espace Client</h1>

            <div class="welcome-inline">
                Bonjour <?= htmlspecialchars($_SESSION["nom"]) ?> 👋
            </div>

            <a class="logout" href="logout.php">Déconnexion</a>
        </div>
    </div>

    <div class="section">

        <a href="client.php?new=1" class="btn">Nouvelle réservation publique</a>

        <h2>Chauffeurs disponibles</h2>

        <?php foreach ($drivers as $driver): ?>
            <?php if ($driver["disponible"] && $driver["statut"] === "actif"): ?>
                <div class="card">

                    <div class="driver-head">
                        <img class="avatar" src="<?= htmlspecialchars($driver['photo_profil'] ?: 'https://via.placeholder.com/80') ?>">

                        <div>
                            <h2><?= htmlspecialchars($driver['nom']) ?></h2>

                            <?php if (!empty($driver['telephone'])): ?>
                                <p class="info">📞 <?= htmlspecialchars($driver['telephone']) ?></p>
                            <?php endif; ?>

                            <p class="status-ok">✓ Disponible</p>
                        </div>
                    </div>

                    <img class="tuktuk-img" src="<?= htmlspecialchars($driver['photo_tuktuk'] ?: 'https://via.placeholder.com/500x250') ?>">

                    <a class="btn" href="client.php?chauffeur_id=<?= $driver['id'] ?>">Réserver</a>

                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <h2>Mes réservations</h2>

        <?php foreach ($reservations as $r): ?>
            <div class="card">
                <div class="row">
                    <h3>
                        <?= $r["chauffeur_nom"]
                            ? htmlspecialchars($r["chauffeur_nom"])
                            : "En attente de chauffeur"
                        ?>
                    </h3>

                    <?php if ($r["statut"] === "acceptée"): ?>
                        <p class="status-ok">✓ Acceptée</p>
                    <?php elseif ($r["statut"] === "en attente"): ?>
                        <p class="status-wait">◷ En attente</p>
                    <?php elseif ($r["statut"] === "refusée"): ?>
                        <p class="status-no">✕ Refusée</p>
                    <?php else: ?>
                        <p class="status-end">✓ Terminée</p>
                    <?php endif; ?>
                </div>

               <p class="info">
            📍 <?= htmlspecialchars($r["depart"]) ?><br>
            ➤ <?= htmlspecialchars($r["destination"]) ?><br>
            🕒 <?= htmlspecialchars($r["date_reservation"]) ?>
        </p>
        <?php if ($r["statut"] === "en attente"): ?>
            <a class="btn btn-red" href="client_public.php?cancel_id=<?= $r["id"] ?>">
                Annuler la réservation
            </a>
        <?php endif; ?>

        <?php if ($r["statut"] === "terminée" || $r["statut"] === "refusée"): ?>
            <a class="btn btn-red" href="client.php?delete_id=<?= $r["id"] ?>">
                Supprimer
            </a>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

    </div>

</div>

</body>
</html>