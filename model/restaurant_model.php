<?php
require_once __DIR__ . '/../config/db.php';

function getRestaurantByUserId($id_user) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM restaurant WHERE id_propriétaire = ?");
    $stmt->execute([$id_user]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function creerRestaurant($id_proprietaire, $nom_restaurant,$adresse) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO restaurant (id_propriétaire, nom,adresse) VALUES (?, ?, ?)");
    return $stmt->execute([$id_proprietaire, $nom_restaurant,$adresse]);
}

function getMenusByRestaurantId($id_restaurant) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT m.ID_menu, m.nom, m.Description, m.prix_menu, GROUP_CONCAT(p.nom SEPARATOR ', ') AS plats 
        FROM menu m 
        LEFT JOIN menu_plat c ON m.ID_menu = c.ID_menu 
        LEFT JOIN plat p ON c.ID_plat = p.ID_plat 
        WHERE m.ID_restaurant = ?
        GROUP BY m.ID_menu, m.nom, m.Description, m.prix_menu
        
    ");
    $stmt->execute([$id_restaurant]);
    return $stmt->fetchAll();
}

function getPlatByRestaurantId($id_restaurant) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT ID_plat, nom, Description, prix_plat
        FROM plat
        WHERE plat.ID_restaurant = ? ");
    $stmt->execute([$id_restaurant]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCommandesByRestaurantId($id_restaurant) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT c.ID_commande, u.nom AS nom_client, c.date_commande, c.état
        FROM commandes c
        JOIN utilisateur u ON c.ID_user = u.ID_user
        WHERE c.ID_restaurant = ?
    ");
    $stmt->execute([$id_restaurant]);
    return $stmt->fetchAll();
}

function ajouterMenu($nom, $description, $prix, $id_restaurant) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO menu (nom, Description, prix_menu, ID_restaurant) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nom, $description, $prix, $id_restaurant]);
    return $pdo->lastInsertId(); // retourne l’ID du menu ajouté
}

function modifierMenu($id_menu,$nom,$description,$prix_menu,$id_user){
    global $pdo;
    $stmt = $pdo ->prepare("
    UPDATE menu
    SET nom = ?, Description = ?, prix_menu = ?
    WHERE ID_menu = ?
    AND ID_restaurant IN(
            SELECT ID_restaurant FROM restaurant WHERE id_propriétaire = ?)
    ");
    return $stmt ->execute([$nom,$description,$prix_menu,$id_menu,$id_user]);
}

function supprimerMenu($id_menu,$id_user){
    global $pdo;
    $stmt = $pdo->prepare("
    DELETE FROM menu
    WHERE ID_menu = ?
    AND ID_restaurant IN(
    SELECT ID_restaurant FROM restaurant WHERE id_propriétaire = ?)
    ");
    return $stmt->execute([$id_menu,$id_user]);
}

function getMenuId($id_menu,$id_user){
    global $pdo;
    $stmt = $pdo ->prepare("
    SELECT * FROM menu
    WHERE ID_menu = ?
    AND ID_restaurant IN(
    SELECT ID_restaurant FROM restaurant WHERE id_propriétaire = ?
    )");
    $stmt -> execute([$id_menu, $id_user]);
    return $stmt->fetch (PDO::FETCH_ASSOC);
}

//on prend le plat par son id
function getPlatId($id_plat,$id_user){
    global $pdo;
    $stmt = $pdo ->prepare("SELECT * FROM plat WHERE ID_plat = ? AND ID_restaurant IN(SELECT ID_restaurant FROM restaurant
    WHERE id_propriétaire = ? )");
    $stmt -> execute ([$id_plat, $id_user]);
    return $stmt -> fetch (PDO::FETCH_ASSOC);
}

function lierPlatAuMenu($id_menu, $id_plat) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO menu_plat (ID_menu, ID_plat) VALUES (?, ?)");
    $stmt->execute([$id_menu, $id_plat]);
}

//pour prendre les plats dans le menu
function getPlatsParMenu($id_menu) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.ID_plat, p.nom
        FROM plat p
        INNER JOIN menu_plat mp ON mp.ID_plat = p.ID_plat
        WHERE mp.ID_menu = ?
    ");
    $stmt->execute([$id_menu]);
    return $stmt->fetchAll();
}

function ajouterPlat($nom, $description, $prix_plat, $id_restaurant) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO plat (nom, Description, prix_plat,ID_restaurant) VALUES (?, ?, ?,?)");
    $stmt->execute([$nom, $description, $prix_plat, $id_restaurant]);
    return $pdo->lastInsertId(); // renvoie l'ID du plat inséré
}

function supprimerPlat($id_plat, $id_user) {
    global $pdo;

 // Supprimer d'abord les associations commandes-plats
    $stmt = $pdo->prepare("DELETE FROM commande_plat WHERE id_plat = ?");
    $stmt->execute([$id_plat]);

     // Ensuite supprimer le plat (en vérifiant bien qu'il appartient au resto du user)
    $stmt = $pdo->prepare("
        DELETE FROM plat
        WHERE ID_plat = ?
        AND ID_restaurant IN (
            SELECT ID_restaurant FROM restaurant WHERE id_propriétaire = ?
        )
    ");
    return $stmt->execute([$id_plat, $id_user]);
}

function modifierPlat($id_plat,$nom,$description,$prix_plat,$id_user){
    global $pdo;
    $stmt = $pdo ->prepare("
    UPDATE plat
    SET nom = ?, Description = ?, prix_plat = ?
    WHERE ID_plat = ?
    AND ID_restaurant IN(
        SELECT ID_restaurant FROM restaurant WHERE id_propriétaire = ?)
    ");
    return $stmt ->execute([$nom,$description,$prix_plat,$id_plat,$id_user]);
}

?>
