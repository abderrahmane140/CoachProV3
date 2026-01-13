<?php

require_once  __DIR__ . "/../core/Database.php";

class UserRepository {
    private PDO $db;


    public function __construct()
    {
        $this->db = Database::getConnection();
    }


    public function create(User $user) : bool{
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password, role ) VALUES (:username, :email, :password, :role )");
        return $stmt->execute([
            ':username' => $user->getUsername(),
            ':email' => $user->getEmail(),
            ':password' => $user->getPassword(),
            ':role' => $user->getRole(),
        ]);
    }

    public function findByEmail(string $email) : array|false {
        $stmt = $this->db->prepare("SELECT * FROM users where email = :email");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById(int $id) : array|false {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ? ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findCoaches(): array {
        $stmt = $this->db->prepare(
            "SELECT id, name, email FROM users WHERE role = 'coach'"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

}