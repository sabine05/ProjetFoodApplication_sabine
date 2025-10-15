<?php
require_once __DIR__ . '/../config/db.php';
function getCommandesByClientId($id_utilisateur) {
    global $pdo;
    $sql = "SELECT  m.nom AS nom_menu,
    p.nom AS nom_plat,
    r.nom AS nom_restaurant,
    cp.quantité,
    p.prix_plat, m.prix_menu, c.ID_commande , c.ID_user, c.date_commande, c.état
FROM commandes c
JOIN commande_plat cp ON c.ID_commande = cp.ID_commande
JOIN plat p ON cp.ID_plat = p.ID_plat
JOIN menu_plat mp ON p.ID_plat = mp.ID_plat
JOIN menu m ON mp.ID_menu = m.ID_menu
JOIN restaurant r ON m.ID_restaurant = r.ID_restaurant
WHERE c.ID_user = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_utilisateur]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
