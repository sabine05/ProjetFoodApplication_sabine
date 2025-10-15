<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="assets/css/inscription.css"> 
</head>
<body>
<article class="container">
    <h1>Inscription</h1>

<form method="POST" action="controllers/inscription_controller.php">
    <input type="text" name="nom" placeholder="Nom" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="adresse" placeholder="Adresse du restaurant" required>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    
    <select name="role">
        <option value="client">Client</option>
        <option value="restaurant">Restaurant</option>
        <option value="livreur">Livreur</option>
    </select>

    <button type="submit">S'inscrire</button>
    <a href="connexion.php">Déjà inscrit ? Connectez-vous</a>

</form>
</article>
</html>
</body>

<?php if (isset($_GET['success'])): ?>
    <p style="color: green;">Inscription réussie !</p>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <p style="color: red;">Une erreur est survenue. Cet email est peut-être déjà utilisé.</p>
<?php endif; ?>


