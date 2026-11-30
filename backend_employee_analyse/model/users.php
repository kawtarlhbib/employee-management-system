<?php
require_once "connecte/connecte.php";

class users {

    public function getALLusers() {
        $pdo = connectdatabase();
        $stmt = $pdo->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getuser($email) {
        $pdo = connectdatabase();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function creatuser($name, $email, $password, $role) {
        $pdo = connectdatabase();
        $password = password_hash($password,PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users(name, email, password, role) VALUES(?,?,?,?)");
        return $stmt->execute([$name, $email, $password, $role]);
    }

    public function updatuser($id, $name, $email, $password, $role) {
        $pdo = connectdatabase();
        $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password=?, role=? WHERE id=?");
        return $stmt->execute([$name, $email, $password, $role, $id]);
    }

    public function removuser($id) {
        $pdo = connectdatabase();
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function login($email) {
        $pdo = connectdatabase();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
      return $user;
        
    }
}

?>