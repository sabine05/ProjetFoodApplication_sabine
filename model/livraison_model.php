<?php
require_once __DIR__ . '/../config/db.php';

// get_livraisons.php (exécuté si rôle == 'livreur')
function getToutesLesCommandes() {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT 
            c.ID_commande,
            c.date_commande,
            c.état,
            u.nom AS client,
            r.nom AS restaurant,
            r.adresse AS adresse_restaurant
        FROM commandes c
        JOIN utilisateur u ON c.ID_user = u.ID_user
        JOIN restaurant r ON c.ID_restaurant = r.ID_restaurant
        ORDER BY c.date_commande DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

