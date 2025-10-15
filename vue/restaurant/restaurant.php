<?php

$id_restaurant = $restaurant['ID_restaurant']; // On récupère l'ID
$plats = getPlatByRestaurantId($id_restaurant);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace restaurant</title>
    <link rel="stylesheet" href="/ProjetApplicationFood_sabine/assets/css/restaurant.css">
</head>

<?php include __DIR__ . '/../navbarre.php'; ?>
<body>
<h1>Bienvenue  <?= htmlspecialchars($_SESSION['utilisateur']['nom']) ?>(<?= htmlspecialchars($_SESSION['utilisateur']['rôle']) ?>)</h1>
<h2>Votre restaurant : <?= htmlspecialchars($restaurant['nom']) ?></h2>
<p>Adresse : <?= htmlspecialchars($restaurant['adresse']) ?></p>

<h3>Menus </h3>
    <!-- ajouter un menu -->
    <form action="/ProjetApplicationFood_sabine/vue/restaurant/ajouter_menu_form.php" method="get" style="display: inline;">
        <input type="hidden" name="id_restaurant" value="<?= $restaurant['ID_restaurant'] ?>">
        <button type="submit"  class="btn-ajout">➕ Ajouter un menu</button>
    </form>

<!-- condition si le menu n'est pas vide -->
<?php if (!empty($menus)): ?>
    <table border="1">
        <tr>
            <th>Menu</th>
            <th>Plats Composés</th>
            <th>Prix (€)</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($menus as $menu): ?>
            
            <tr>
                <td><?= htmlspecialchars($menu['nom']) ?></td>
                <td>  
                    <?php
                    $plats_menu = getPlatsParMenu($menu['ID_menu']);
                    $liste_plats = implode(', ', array_column($plats_menu, 'nom')); 
                    echo htmlspecialchars($liste_plats);
                    ?>
                </td>
                <td><?= htmlspecialchars($menu['prix_menu']) ?></td>
                <td> 
                    <!-- action: modifier un menu -->
                <form action="/ProjetApplicationFood_sabine/vue/restaurant/modifier_menu_form.php" method="get" style="display:inline;">
                    <input type="hidden" name="id_menu" value="<?= $menu['ID_menu'] ?>">
                    <button type="submit"  class="btn-modif">✏️ Modifier</button>
                </form>

                <!-- action: supprimer un menu -->
                 <form action="/ProjetApplicationFood_sabine/controllers/traitement_menu_controller.php" method="post" style="display:inline;" onsubmit="return confirm('Supprimer ce menu ?');">
                    <input type="hidden" name="id_menu" value="<?= $menu['ID_menu'] ?>">
                    <input type="hidden" name="action" value="supprimer">
                    <button type="submit" class="btn-modif" >🗑️ Supprimer</button>
                </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<!-- mais si le menu est vide on affiche juste un message-->
<?php else: ?>
    <p>Aucun menu trouvé.</p>
<?php endif; ?>

<h3>Plats </h3>
<!--  ajouter un plat -->
    <form action="/ProjetApplicationFood_sabine/vue/restaurant/ajouter_plat_form.php" method="get" style="display: inline;">
        <input type="hidden" name="id_restaurant" value="<?= $restaurant['ID_restaurant'] ?>">
        <button type="submit" class="btn-ajout">➕ Ajouter un plat</button>
    </form>
<!-- condition si le plat n'est pas vide -->
<?php if (!empty($plats)): ?>
 <table border="1">
        <tr>
            <th>Plat(s)</th>
            <th>Description</th>
            <th>Prix (€)</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($plats as $plat): ?>
            <tr>
                <td><?= htmlspecialchars($plat['nom']) ?></td>
                <td><?= htmlspecialchars($plat['Description']) ?></td>
                <td><?= htmlspecialchars($plat['prix_plat']) ?></td>
                <td>
                     <!-- Modifier un plat-->
            <form action="/ProjetApplicationFood_sabine/vue/restaurant/modifier_plat_form.php" method="get" style="display:inline;">
                <input type="hidden" name="id_plat" value="<?= $plat['ID_plat'] ?>">
                <button type="submit" class="btn-modif">✏️ Modifier</button>
            </form>
             <!-- Supprimer un plat -->
            <form action="/ProjetApplicationFood_sabine/controllers/traitement_plat_controller.php" method="post" style="display:inline;" onsubmit="return confirm('Supprimer ce plat ?');">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="id_plat" value="<?= $plat['ID_plat'] ?>">
                <input type="hidden" name="id_restaurant" value="<?= $id_restaurant ?>">
                <button type="submit" class="btn-modif">🗑️ Supprimer</button>
            </form>
                </td>
            </tr>
        <?php endforeach; ?>
 </table>
 <!-- si c'est vide on met le message -->
<?php else: ?>
    <p>Aucun plats trouvé.</p>
<?php endif; ?>

<h3>Commandes des clients</h3>
<?php if (!empty($commandes)): ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Date des commandes</th>
            <th>État/statut de la commande</th>
        </tr>
        <?php foreach ($commandes as $commande): ?>
            <tr>
                <td><?= $commande['ID_commande'] ?></td>
                <td><?= htmlspecialchars($commande['nom_client']) ?></td>
                <td><?= $commande['date_commande'] ?></td>
                <td><?= $commande['état'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Aucune commande trouvée.</p>
<?php endif; ?>
<!-- Bouton de déconnexion -->
<!-- <form action="/ProjetApplicationFood_sabine/controllers/deconnexion_controller.php" method="post" style="display:inline;">
    <button type="submit" class="btn-deconnexion"> Déconnexion</button> -->
</form>
</body>
</html>
