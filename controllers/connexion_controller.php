<?php
    session_start();
require_once '../model/utilisateur_model.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $utilisateur = getUtilisateurByEmail($email);

    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
        $_SESSION['utilisateur'] = $utilisateur;
        header('Location: routeur_rôle.php'); // redirection selon le rôle
        exit;
    } else {
        header('Location: ../connexion.php?error=1');
        exit;
    }
}


