
<?php include __DIR__ . '/../navbarre.php'; ?>

<h1>Mes commandes</h1>

<?php if (empty($commandes)): ?>
    <p>Aucune commande trouvée.</p>
<?php else: ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Statut</th>
            <th>ID_user</th>
            <th>Menu</th>
            <th>Plat</th>
            <th>Restaurant</th>
            <th>Quantité</th>
            <th>Prix du plat</th>
            <th> Prix du menu </th>
        </tr>
        <?php foreach ($commandes as $commande): ?>
            <tr>
                <td><?= htmlspecialchars($commande['ID_commande']) ?></td>
                <td><?= htmlspecialchars($commande['date_commande']) ?></td>
                <td><?= htmlspecialchars($commande['état']) ?></td>
                <td><?= htmlspecialchars($commande['ID_user']) ?></td>
                <td><?= htmlspecialchars($commande['nom_menu']) ?></td>
                <td><?= htmlspecialchars($commande['nom_plat']) ?></td>
                <td><?= htmlspecialchars($commande['nom_restaurant']) ?></td>
                <td><?= htmlspecialchars($commande['quantité']) ?></td>
                <td><?= htmlspecialchars($commande['prix_plat']) ?>€</td> 
                <td><?= htmlspecialchars($commande['prix_menu']) ?> €</td>  
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
