<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "mariadb";
$db   = "prueba";
$user = "usuario";
$pass = "password";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );
    echo "<h1>Conexion exitosa a MariaDB</h1>";
} catch (PDOException $e) {
    echo "<pre>";
    echo $e->getMessage();
    echo "</pre>";
}
?>