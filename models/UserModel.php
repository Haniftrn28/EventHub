<?php
require_once 'config/Database.php';

class UserModel extends Database {
    public function register($id, $username, $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';
        $stmt = $this->conn->prepare("INSERT INTO users (id_user, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $id, $username, $hashed, $role);
        return $stmt->execute();
    }

    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;
    }
}
?>
