<?php
class Login {
    public static function getLogin($email, $password){
        $pdo = Database::getConnection();
        $sql = "SELECT email, password FROM users WHERE email = ? AND password = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $password]);

        $user = $stmt->fetch();
        return $user;
    }
}