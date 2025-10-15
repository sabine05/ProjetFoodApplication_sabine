<?php
// config/db.php
//pdo=inter 
$host = 'localhost';         // XAMPP fonctionne sur localhost
$dbname = 'food_bd';         // le nom exact que tu vois dans phpMyAdmin
$username = 'root';          // nom d'utilisateur par défaut
$password = '';              // mot de passe vide par défaut

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
