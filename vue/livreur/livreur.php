<?php
session_start();
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['rôle'] !== 'livreur') {
    header('Location: ../connexion.php');
    exit;
}

require_once '../../model/livraison_model.php';

$id_user = $_SESSION['utilisateur']['ID_user'];
$commandes = getToutesLesCommandes();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace livreur</title>
    <link rel="stylesheet" href="/ProjetApplicationFood_sabine/assets/css/livreur.css">
</head>
<body>
<?php include '../navbarre.php'; ?>

<h1>Bienvenue <?= htmlspecialchars($_SESSION['utilisateur']['nom']) ?></h1>

<h2>Toutes les commandes</h2>

<?php if(empty($commandes)): ?>
    <p>Aucune commande trouvée.</p>
<?php else: ?>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID Commande</th>
            <th>Date</th>
            <th>État</th>
            <th>Client</th>
            <th>Restaurant</th>
            <th>Adresse Restaurant</th>
        </tr>
        <?php foreach($commandes as $c): ?>
            <tr>
                <td><?= $c['ID_commande'] ?></td>
                <td><?= $c['date_commande'] ?></td>
                <td><?= $c['état'] ?></td>
                <td><?= $c['client'] ?></td>
                <td><?= $c['restaurant'] ?></td>
                <td><?= $c['adresse_restaurant'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>