<?php
session_start();
require_once '../../model/restaurant_model.php';

$id_user = $_SESSION['utilisateur']['ID_user'] ?? null;

if (!isset($_GET['id_menu']) || !$id_user) {
    echo "Erreur : Menu ou utilisateur non défini.";
    exit;
}

$menu = getMenuId($_GET['id_menu'], $id_user);

if (!$menu) {
    echo "Menu introuvable ou accès non autorisé.";
    exit;
}

$id_restaurant = $menu['ID_restaurant'] ?? null;//on récupère l'id du restaurant depuis le menu
$plats = $id_restaurant ? getPlatByRestaurantId($id_restaurant) : [];//récupère les plat du resto
$plats_du_menu = getPlatsParMenu($menu['ID_menu']);
$plats_selectionnes = array_map(fn($p) => $p['ID_plat'], $plats_du_menu);//on sélectionne les plat dans le menu
?>
<?php include __DIR__ . '/../navbarre.php'; ?>

<h2>Modifier le menu</h2>

<form action="/ProjetApplicationFood_sabine/controllers/traitement_menu_controller.php" method="post">
    <input type="hidden" name="action" value="modifier">
    <input type="hidden" name="id_menu" value="<?= htmlspecialchars($menu['ID_menu']) ?>">

    <label>Nom :
        <input type="text" name="nom" value="<?= htmlspecialchars($menu['nom']) ?>" required>
    </label><br>

    <label>Description :
        <input type="text" name="description" value="<?= htmlspecialchars($menu['Description']) ?>" required>
    </label><br>

    <label>Prix (€) :
        <input type="number" step="0.01" name="prix_menu" value="<?= htmlspecialchars($menu['prix_menu']) ?>" required>
    </label><br>

       <label>Choisissez les plats à inclure :</label><br>
            <?php if (!empty($plats)): ?>
                <?php foreach ($plats as $plat): ?>
                <label>
                <input type="checkbox" name="plats[]" value="<?= $plat['ID_plat'] ?>"
                <?= in_array($plat['ID_plat'], $plats_selectionnes) ? 'checked' : '' ?>>
                <?= htmlspecialchars($plat['nom']) ?>
            </label><br>
            <?php endforeach; ?>
            <?php else: ?>
                <p>Aucun plat disponible pour ce restaurant.</p>
            <?php endif; ?>


    <button type="submit">💾 Enregistrer les modifications</button>
</form>

<p><a href="restaurant.php">⬅️ Retour</a></p>
