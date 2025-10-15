<?php
session_start();
require_once '../../model/restaurant_model.php';

$id_user = $_SESSION['utilisateur']['ID_user'] ?? null;

if (!isset($_GET['id_plat']) || !$id_user) {
    echo "Erreur : plat ou utilisateur non défini.";
    exit;
}

$plat = getPlatId($_GET['id_plat'], $id_user);

if (!$plat) {
    echo "plat introuvable ou accès non autorisé.";
    exit;
}
?>
<?php include __DIR__ . '/../navbarre.php'; ?>
<h2>Modifier le Plat</h2>

<form action="/ProjetApplicationFood_sabine/controllers/traitement_plat_controller.php" method="post">
    <input type="hidden" name="action" value="modifier">
    <input type="hidden" name="id_plat" value="<?= htmlspecialchars($plat['ID_plat']) ?>">

    <label>Nom :
        <input type="text" name="nom" value="<?= htmlspecialchars($plat['nom']) ?>" required>
    </label><br>

    <label>Description :
        <input type="text" name="description" value="<?= htmlspecialchars($plat['Description']) ?>" required>
    </label><br>

    <label>Prix (€) :
        <input type="number" step="0.01" name="prix_plat" value="<?= htmlspecialchars($plat['prix_plat']) ?>" required>
    </label><br>

    <button type="submit">💾 Enregistrer les modifications</button>
</form>


