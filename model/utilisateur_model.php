<?php
// session_start();
require_once '../config/db.php';

//on récupère l'email saisi :
function getUtilisateurByEmail($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

//on creer une fonction pour insérer des utilisateur 
function creerUtilisateur($nom, $email, $mot_de_passe, $role) {
    global $pdo;
    //stmt=statement
    $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, email, mot_de_passe, rôle) VALUES (?, ?, ?, ?)");
    if($stmt->execute([$nom,$email,$mot_de_passe,$role])){
        return $pdo->lastInsertId();
    }
    return false;
}
