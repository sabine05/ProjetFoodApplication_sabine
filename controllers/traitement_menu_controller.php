<?php
require_once '../model/restaurant_model.php';
session_start();
$id_user = $_SESSION['utilisateur']['ID_user'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'ajouter':
    // Ajout du menu + récupération de l'ID nouvellement créé
        $id_menu = ajouterMenu($_POST['nom'], $_POST['description'], $_POST['prix_menu'], $_POST['id_restaurant']);
        
    // Lier les plats au menu, si sélectionnés
    if (!empty($_POST['plats'])) {
        foreach ($_POST['plats'] as $id_plat) {
            lierPlatAuMenu($id_menu, $id_plat);
        }
    }
    break;
            case 'modifier':
                modifierMenu($_POST['id_menu'], $_POST['nom'], $_POST['description'], $_POST['prix_menu'], $id_user);
                break;
            case 'supprimer':
                supprimerMenu($_POST['id_menu'], $id_user);
                break;
        }
    }
}
header('Location: restaurant_controller.php');
exit;
