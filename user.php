<?php

require_once 'koneksi.php';

class User extends database {
    public function __construct() {
        parent::__construct();
    }

    public function getAllUsers() {
        $result = $this->conn->query("SELECT * FROM users");
        $user = [];

        while ($row = $result->fetch_assoc()) {
            $user[] = $row;
        }
        return $user;
    }
    
    public function createUser($nama, $email, $password, $role) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
    $stmt->execute();
    $stmt->close();
    return $this->conn->insert_id;
}

 public function getUserByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
 }
}
$user = new User();
$user->getAllUsers();