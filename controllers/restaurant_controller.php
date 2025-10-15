<?php
session_start();
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['rôle'] !== 'restaurant') {
    header('Location: ../connexion.php');
    exit;
}

require_once '../model/restaurant_model.php';

$id_user = $_SESSION['utilisateur']['ID_user'] ?? null;

if (!$id_user) {
    // si Pas d'utilisateur, on redirige
    header('Location: ../connexion.php');
    exit;
}
//on récupère le restaurant du restaurateur
$restaurant = getRestaurantByUserId($id_user);

if (!$restaurant) {
    echo "Vous n'avez pas de restaurant associé.";
    exit;
}
$id_restaurant = $restaurant['ID_restaurant']; 
$_SESSION['id_restaurant'] = $id_restaurant;  //Sauvegarder l’ID du restaurant en session

// Récupérer les menus du restaurant
$menus = getMenusByRestaurantId($id_restaurant);

// Récupérer plats du restaurant
$plats = getPlatByRestaurantId($id_restaurant);

// Récupérer les commandes clients
$commandes = getCommandesByRestaurantId($id_restaurant);


// Inclure la vue pour afficher tout ça
include '../vue/restaurant/restaurant.php';
?>
