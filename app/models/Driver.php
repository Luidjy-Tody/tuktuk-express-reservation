<?php

class Driver
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function all()
    {
        $sql = "SELECT chauffeurs.*, users.nom, users.email, users.statut
                FROM chauffeurs
                JOIN users ON users.id = chauffeurs.user_id";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createForUser($userId)
    {
        $sql = "INSERT INTO chauffeurs (user_id, disponible) VALUES (?, 1)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$userId]);
    }

    public function getByUserId($userId)
    {
        $sql = "SELECT chauffeurs.*, users.nom, users.email, users.statut
                FROM chauffeurs
                JOIN users ON users.id = chauffeurs.user_id
                WHERE chauffeurs.user_id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($userId, $telephone, $photoProfil, $photoTuktuk, $disponible)
    {
        $sql = "UPDATE chauffeurs
                SET telephone = ?, photo_profil = ?, photo_tuktuk = ?, disponible = ?
                WHERE user_id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $telephone,
            $photoProfil,
            $photoTuktuk,
            $disponible,
            $userId
        ]);
    }

    public function removePhotoProfil($userId)
    {
        $sql = "UPDATE chauffeurs SET photo_profil = NULL WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$userId]);
    }

    public function removePhotoTuktuk($userId)
    {
        $sql = "UPDATE chauffeurs SET photo_tuktuk = NULL WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$userId]);
    }
}