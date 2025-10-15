<?php
session_start();
if (!isset($_SESSION['utilisateur'])) {
    header('Location: ../connexion.php'); // on redirige vers la page connexion
    exit;
}

$role = $_SESSION['utilisateur']['rôle'];
// var_dump($_SESSION['utilisateur']);
// exit;

//selon le role de l'utilisateur on le dirige vers une page
switch ($role) {
    case 'client':
        header('Location: ../vue/client/client.php');
        break;
    case 'livreur':
        header('Location: ../vue/livreur/livreur.php');
        break;
    case 'restaurant':
        header('Location: ../controllers/restaurant_controller.php');
        break;
    default:
        echo "Rôle inconnu.";
        break;
}
exit;
?>


