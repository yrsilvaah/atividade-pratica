<?php
require "../app/functions.php";

$dataFile = "../app/users.json";
$usuario = loadJson($dataFile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = htmlspecialchars(trim($_POST['username'])) ?? '';
    $password = htmlspecialchars(trim($_POST['password'])) ?? '';

    if (!isset($username) || !isset($password) || empty($username)  || empty($password)) {
        $_SESSION['erro'] = "Preencha todos os campos";
        header("Location: formUsuario.php");
        exit;
    }

    $novo = [
        "username" => $username,
        "password" => password_hash($password, PASSWORD_DEFAULT)
    ];

    $usuario[] = $novo;
    saveJson($dataFile, $usuario);
    header("Location: formLogin.php");
    exit;
}