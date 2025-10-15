<?php
session_start();
require_once '../../model/restaurant_model.php';
$id_restaurant = $_SESSION['id_restaurant'] ??$_GET['id_restaurant'] ?? null;
?>

<?php include __DIR__ . '/../navbarre.php'; ?>
<h2>Ajouter un plat</h2>

<form action="../../controllers/traitement_plat_controller.php" method="post">
    <input type="hidden" name="action" value="ajouter">
    <input type="hidden" name="id_restaurant" value="<?= htmlspecialchars($id_restaurant) ?>">

    <label for="nom">Nom du plat:</label>
    <input type="text" name="nom" id="nom" required><br>

    <label for="description">Description:</label>
    <textarea name="description" id="description" required></textarea><br>

    <label for="prix_plat">Prix (€):</label>
    <input type="number" step="0.01" name="prix_plat" id="prix_plat" required><br>

    <button type="submit">✅ Enregistrer le plat</button>
</form>


