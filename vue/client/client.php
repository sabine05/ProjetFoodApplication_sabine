<?php
session_start();
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['rôle'] !== 'client') {
    header('Location: ../connexion.php');
    exit;
}
$nom = htmlspecialchars($_SESSION['utilisateur']['nom']);
$role=htmlspecialchars($_SESSION['utilisateur']['rôle']);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace client</title>
    <link rel="stylesheet" href="../../assets/css/client.css">
</head>
<body>
<?php include '../navbarre.php'; ?>

<h1>Bienvenue <?= $nom ?> (<?= $role ?>) dans votre espace personnel</h1>
 
<ul class="boutonDesCommandes">
    <li>
    <a href="../../controllers/client_controller.php" >Voir mes commandes</a></li>
    <li>
    <a href="ajouter_commande.php" >Passer une commande</a>
    </li>
</ul>

</body>
</html>

