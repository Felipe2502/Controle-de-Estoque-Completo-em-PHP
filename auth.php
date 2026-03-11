<?php

session_start(); // Iniciando a sessão

require_once __DIR__ . '/../connect.php';

if (file_exists('/caminho/absoluto/para/seu/arquivo.php')){
    require_once('/caminho/absoluto/para/seu/arquivo.php');
}

if (!isset($_SESSION["idUsuario"]) || !isset($_SESSION["usuario"])) {
    header('Location: ../login.php');
} else {
    $idUsuario = $_SESSION["idUsuario"];
    $usuario = $_SESSION["usuario"];

    $perm = $_SESSION["pera"];
}

?>
