<?php if (isset($_GET['inscription']) && $_GET['inscription'] === 'success'): ?>
    <p style="color: white;">Inscription réussie ! Vous pouvez maintenant vous connecter.</p>
<?php endif; ?>

 <?php if (isset($_GET['error'])): ?>
    <p style="color: red;">Email ou mot de passe incorrect!!.</p>
<?php endif; ?> 

<?php
$roleCible = $_GET['role'] ?? null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="assets/css/connexion.css"> 
</head>
<body>
<a id="btn_accueil" href="/ProjetApplicationFood_sabine/accueil.php" >🏠 Accueil</a>
<article class="container">

<h1>Connexion <?= $roleCible ? "à l'espace " . ucfirst($roleCible) : "" ?></h1>

<form method="POST" action="controllers/connexion_controller.php">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
    <a href="inscription.php">Pas encore inscrit ? Créez un compte</a>

</form>
 </article>
</html>
</body>