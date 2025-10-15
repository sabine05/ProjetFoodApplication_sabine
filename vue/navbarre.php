<?php
// On peut récupérer le rôle de l'utilisateur connecté
$role = $_SESSION['utilisateur']['rôle'] ;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace restaurant</title>
    <link rel="stylesheet" href="/ProjetApplicationFood_sabine/assets/css/navbar.css">
</head>
<body>
<nav class="stylenavbarre">
    <div class="titre_navbarre" >Application Food - <?= ucfirst($role) ?>
    </div>
    <div class="liens_navbarre">
       <a id="btn_retour" href="javascript:history.back()">🔙 Retour</a>

        <a id="btn_accueil" href="/ProjetApplicationFood_sabine/accueil.php" >🏠 Accueil</a>
        <a id="btn_deconnexion" href="/ProjetApplicationFood_sabine/controllers/deconnexion_controller.php">🚪 Déconnexion</a>
    </div>
</nav>
</body>
</html>