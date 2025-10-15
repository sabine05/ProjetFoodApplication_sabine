<?php
session_start();
require_once '../../model/menu_model.php';

if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['rôle'] !== 'client') {
    header('Location: ../../connexion.php');
    exit;
}

$restaurants = getRestaurants();
$selectedRestaurantId = $_GET['restaurant'] ?? null;
$menusPlats = $selectedRestaurantId ? getMenusEtPlatsParRestaurant($selectedRestaurantId) : [];
?>

<?php include __DIR__ . '/../navbarre.php'; ?>
<h1>Passer une commande</h1>

<!-- Étape 1 : Choix du restaurant -->
<form method="get" action="">
    <label for="restaurant">Choisir un restaurant :</label>
    <select name="restaurant" id="restaurant">
        <option value="">-- Choisissez un restaurant --</option>
        <?php foreach ($restaurants as $restaurant): ?>
            <option value="<?= $restaurant['ID_restaurant'] ?>" <?= $restaurant['ID_restaurant'] == $selectedRestaurantId ? 'selected' : '' ?>>
                <?= htmlspecialchars($restaurant['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <input type="submit" value="Voir les menus">
</form>

<!-- Étape 2 : Affichage des menus/plats si un restaurant a été sélectionné -->
<?php if ($selectedRestaurantId && $menusPlats): ?>
    <form action="../../controllers/client_commande_controller.php" method="post">
        <input type="hidden" name="ID_restaurant" value="<?= htmlspecialchars($selectedRestaurantId) ?>">

        <table border="1">
            <tr>
                <th>Choisir</th>
                <th>Menu</th>
                <th>Plat</th>
                <th>Prix du plat</th>
                <th>Prix du menu</th>
                <th>Quantité</th>
            </tr>
            <?php foreach ($menusPlats as $item): ?>
                <tr>
                    <td>
                        <input type="checkbox" name="selection[<?= $item['ID_menu'] ?>][<?= $item['ID_plat'] ?>]" value="1">
                    </td>
                    <td><?= htmlspecialchars($item['nom_menu']) ?></td>
                    <td><?= htmlspecialchars($item['nom_plat']) ?></td>
                    <td><?= htmlspecialchars($item['prix_plat']) ?> €</td>
                    <td><?= htmlspecialchars($item['prix_menu']) ?> €</td>
                    <td>
                        <input type="number" name="quantite[<?= $menu['ID_menu'] ?>][<?= $plat['ID_plat'] ?>]" min="1" value="1">
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <input type="submit" value="Passer commande">
    </form>
<?php elseif ($selectedRestaurantId): ?>
    <p>Aucun menu ou plat disponible pour ce restaurant.</p>
<?php endif; ?>