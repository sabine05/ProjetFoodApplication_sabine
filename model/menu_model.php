<?php
require_once __DIR__ . '/../config/db.php';

//cette fonction permet de récupérer les valeurs de la base de donnée de la table menu
// function getMenusDisponibles() {
//     global $pdo;
//     $sql = "SELECT ID_menu, nom, prix_menu FROM menu";
//     $stmt = $pdo->query($sql);
//     return $stmt->fetchAll(PDO::FETCH_ASSOC);
// }

//on ajout une fonction pour récupérer les restaurants, menus, plats
function getRestaurants(){
    global $pdo;
    $stmt = $pdo->query("SELECT ID_restaurant, nom FROM restaurant");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getMenusEtPlatsParRestaurant($id_restaurant){
    global $pdo;
    $sql = "SELECT m.ID_menu, m.nom AS nom_menu, m.prix_menu, p.ID_plat, p.nom AS nom_plat, p.prix_plat
            FROM menu m
            JOIN menu_plat mp ON m.ID_menu = mp.ID_menu
            JOIN plat p ON mp.ID_plat = p.ID_plat
            WHERE m.ID_restaurant = ?";
    
    $stmt = $pdo ->prepare($sql);
    $stmt->execute([$id_restaurant]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}