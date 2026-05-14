<?php

class Reservation
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($clientId, $chauffeurId, $depart, $destination, $dateReservation)
    {
        $sql = "INSERT INTO reservations 
                (client_id, chauffeur_id, depart, destination, date_reservation)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $clientId,
            $chauffeurId,
            $depart,
            $destination,
            $dateReservation
        ]);
    }

    public function byClient($clientId)
    {
        $sql = "SELECT reservations.*, users.nom AS chauffeur_nom
                FROM reservations
                LEFT JOIN chauffeurs ON chauffeurs.id = reservations.chauffeur_id
                LEFT JOIN users ON users.id = chauffeurs.user_id
                WHERE reservations.client_id = ?
                ORDER BY reservations.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$clientId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function byChauffeur($chauffeurId)
    {
         $sql = "SELECT reservations.*, users.nom AS client_nom
                FROM reservations
                JOIN users ON users.id = reservations.client_id
                WHERE reservations.statut = 'en attente'
                AND (reservations.chauffeur_id = ? OR reservations.chauffeur_id IS NULL)
                AND reservations.id NOT IN (
                    SELECT reservation_id 
                    FROM reservations_refusees 
                    WHERE chauffeur_id = ?
                )
                ORDER BY reservations.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$chauffeurId, $chauffeurId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function acceptedByChauffeur($chauffeurId)
    {
        $sql = "SELECT reservations.*, users.nom AS client_nom
                FROM reservations
                JOIN users ON users.id = reservations.client_id
                WHERE reservations.chauffeur_id = ?
                AND reservations.statut = 'acceptée'
                ORDER BY reservations.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$chauffeurId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function acceptReservation($reservationId, $chauffeurId)
    {
        $sql = "UPDATE reservations 
                SET statut = 'acceptée', chauffeur_id = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$chauffeurId, $reservationId]);
    }

    public function updateStatus($id, $statut)
    {
        $sql = "UPDATE reservations SET statut = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$statut, $id]);
    }

    public function all()
    {
        $sql = "SELECT reservations.*, 
                client.nom AS client_nom,
                chauffeur_user.nom AS chauffeur_nom
                FROM reservations
                JOIN users client ON client.id = reservations.client_id
                LEFT JOIN chauffeurs ON chauffeurs.id = reservations.chauffeur_id
                LEFT JOIN users chauffeur_user ON chauffeur_user.id = chauffeurs.user_id
                ORDER BY reservations.id DESC";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteByClient($reservationId, $clientId)
    {
        $sql = "DELETE FROM reservations 
                WHERE id = ? 
                AND client_id = ? 
                AND statut IN ('terminée', 'refusée')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$reservationId, $clientId]);
    }

    public function refuseForChauffeur($reservationId, $chauffeurId)
    {
        $sql = "INSERT IGNORE INTO reservations_refusees (reservation_id, chauffeur_id)
                VALUES (?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$reservationId, $chauffeurId]);
    }

    public function cancelByClient($reservationId, $clientId)
    {
        $sql = "UPDATE reservations 
                SET statut = 'refusée'
                WHERE id = ?
                AND client_id = ?
                AND statut = 'en attente'";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$reservationId, $clientId]);
    }
}