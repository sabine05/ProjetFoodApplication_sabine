<?php
require_once '../model/restaurant_model.php';
session_start();

$action = $_POST['action'] ?? null;
$id_user = $_SESSION['utilisateur']['ID_user'] ?? null;
$id_restaurant = $_POST['id_restaurant'] ?? $_SESSION['id_restaurant'] ?? $_GET['id_restaurant'] ?? null;
$id_plat = $_POST['id_plat'] ?? null;

// Charger les plats si ID restaurant dispo
if ($id_restaurant) {
    $plats = getPlatByRestaurantId($id_restaurant);
} else {
    echo "ID du restaurant non défini.";
}

// Récupérer les autres champs
$nom = $_POST['nom'] ?? null;
$description = $_POST['description'] ?? null;
$prix_plat = $_POST['prix_plat'] ?? null;

// Action : AJOUTER
if ($action === 'ajouter' && $nom && $description && $prix_plat && $id_restaurant) {
    ajouterPlat($nom, $description, $prix_plat, $id_restaurant);
    header('Location: restaurant_controller.php');
    exit;

// Action : MODIFIER
} elseif ($action === 'modifier' && $id_plat && $nom && $description && $prix_plat && $id_user) {
    modifierPlat($id_plat, $nom, $description, $prix_plat, $id_user);
    header('Location: restaurant_controller.php');
    exit;

// Action : SUPPRIMER
} elseif ($action === 'supprimer' && $id_plat && $id_user) {
    supprimerPlat($id_plat, $id_user);
    header('Location: restaurant_controller.php');
    exit;
var_dump($id_plat);

} else {
    echo "Données manquantes ou action non reconnue.";
}
