<?php
session_start();

require_once "../app/config/database.php";
require_once "../app/models/Reservation.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "client") {
    header("Location: login.php");
    exit;
}

$reservationModel = new Reservation($pdo);

if (isset($_GET["delete_id"])) {
    $reservationModel->deleteByClient(
        (int) $_GET["delete_id"],
        $_SESSION["user_id"]
    );

    header("Location: client_public.php");
    exit;
}

/*
    Si le client clique sur "Réserver" pour un chauffeur précis
    depuis client_public.php, on garde l'id du chauffeur en session.
*/
if (isset($_GET["chauffeur_id"])) {
    $_SESSION["selected_chauffeur_id"] = (int) $_GET["chauffeur_id"];
    header("Location: client.php?new=1");
    exit;
}

/*
    Quand le client confirme la réservation :
    - si selected_chauffeur_id existe => réservation directe
    - sinon => réservation publique visible par tous les chauffeurs disponibles
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $depart = trim($_POST["depart"]);
    $destination = trim($_POST["destination"]);

    $date = !empty($_POST["date_reservation"])
        ? str_replace("T", " ", $_POST["date_reservation"]) . ":00"
        : date("Y-m-d H:i:s");

    $chauffeurId = $_SESSION["selected_chauffeur_id"] ?? null;

    $reservationModel->create(
        $_SESSION["user_id"],
        $chauffeurId,
        $depart,
        $destination,
        $date
    );

    unset($_SESSION["selected_chauffeur_id"]);

    header("Location: client_public.php");
    exit;
}

$reservations = $reservationModel->byClient($_SESSION["user_id"]);
$showForm = isset($_GET["new"]) || isset($_SESSION["selected_chauffeur_id"]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle réservation</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <div class="topbar">
            <h1>Espace Client</h1>
            <a class="logout" href="logout.php">Déconnexion</a>
        </div>
    </div>

    <div class="section">

        <?php if ($showForm): ?>
            <div class="card">
                <div class="row">
                    <h2>Nouvelle réservation</h2>
                    <a href="client_public.php" class="form-back">←</a>
                </div>

                <form method="POST">
                    <div class="form-group">
                        <label>📍 Lieu de départ</label>
                        <input type="text" name="depart" placeholder="Ex: Gare centrale Rose-Hill" required>
                    </div>

                    <div class="form-group">
                        <label>➤ Destination</label>
                        <input type="text" name="destination" placeholder="Ex: Ebene" required>
                    </div>

                    <div class="form-group">
                        <label>🕒 Heure optionnelle</label>
                        <input type="datetime-local" name="date_reservation">
                    </div>

                    <button class="btn" type="submit">Confirmer la réservation</button>
                </form>
            </div>
        <?php endif; ?>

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