<?php
session_start();
require_once '../../model/restaurant_model.php';

$id_restaurant = $_GET['id_restaurant'] ?? null; // on récupère l'id du restaurant

//récupère les plat du resto
if ($id_restaurant) {
    $plats = getPlatByRestaurantId($id_restaurant);
} else {
    $plats = [];
}

?>
<?php include __DIR__ . '/../navbarre.php'; ?>
<h2>Ajouter un menu</h2>


<form action="../../controllers/traitement_menu_controller.php" method="post">
    <input type="hidden" name="action" value="ajouter">
    <input type="hidden" name="id_restaurant" value="<?= htmlspecialchars($id_restaurant) ?>">
    
    <label for="nom">Nom du menu:</label>
    <input type="text" name="nom" id="nom" required><br>

    <label for="description">Description:</label>
    <textarea name="description" id="description" required></textarea><br>
    
    <label for="prix_menu">Prix (€):</label>
    <input type="number" step="0.01" name="prix_menu" id="prix_menu" required><br>

    <label>Choisissez les plats à inclure :</label><br>
    <?php foreach ($plats as $plat): ?>
        <input type="checkbox" name="plats[]" value="<?= $plat['ID_plat'] ?>">
        <?= $plat['nom'] ?><br>
    <?php endforeach; ?>


    <button type="submit">✅ Enregistrer</button>
</form>

<a href="../../controllers/restaurant_controller.php">⬅️ Retour</a>
