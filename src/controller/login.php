<?php
session_start();



$errors = [];

if($_SERVER['REQUEST_METHOD'] === "POST"){
    require_once(MODEL_PATH . '/Login.php');

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $login = Login::getLogin($email, $password);
    
    if($login){
        $_SESSION['user'] = $login;
        header('Location: home.php');
        exit;
    } elseif(!$login) {
        $errors['login'] = "Email e/ou senha incorretos";   
    }
}

loadView('login', [
    'errors' => $errors
]);

