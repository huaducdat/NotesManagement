<?php
class User
{
    private $pdo;
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($fullname, $email, $birthdate, $address)
    {
        $stmt = $this->pdo->prepare("INSERT INTO user (fullname, email, birthdate, address) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$fullname, $email, $birthdate, $address]);
    }

    public function getByEmail($email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM user WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
