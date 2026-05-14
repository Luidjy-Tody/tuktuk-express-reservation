<?php

class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nom, $email, $password, $role)
{
    $sql = "INSERT INTO users (nom, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$nom, $email, $password, $role]);

    return $this->pdo->lastInsertId();
}

    public function getByRole($role)
    {
        $sql = "SELECT * FROM users WHERE role = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$role]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function changeStatus($id, $statut)
    {
        $sql = "UPDATE users SET statut = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$statut, $id]);
    }
}