<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - FoodApp</title>
    <link rel="stylesheet" href="assets/css/accueil.css">
</head>
<body>
    <h1>Bienvenue sur <span class="highlight">FoodApplication </span></h1>
    <p>Choisissez votre espace :</p>


    <div class="btn-container">
        <a href="connexion.php?role=restaurant" class="btn">Espace Restaurant</a>
        <a href="connexion.php?role=client" class="btn">Espace Client</a>
        <a href="connexion.php?role=livreur" class="btn">Espace Livreur</a>
    </div>

</body>
</html>
