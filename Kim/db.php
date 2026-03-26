<?php
$host = 'localhost';
$db = 'simple_login';
$user = 'root';
$pass = '';

try{
    $pdo = new PDO("msyql:host=$;dbname=$db;charset=utf8mb4", 
    $user, $pass)    
    $pdo->setAttribute(PDO: :ATTR_ERRMODE,
    PDO: :ERRMODE_EXEPTION);
}Catch (PDOException $e){
    die("Connection failed: ", $e->get_message());
}
?>
