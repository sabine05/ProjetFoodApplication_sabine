
<?php
// ce fichier est le contrôleur de traitement de formulaire (création de commande)
session_start();
require_once '../config/db.php'; //connexion à la bd

//1. Vérification que l'utilisateur est bien connecté et est un client
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['rôle'] !== 'client') {
    header('Location: ../connexion.php');
    exit;
}

// 2. Récupération des données du formulaire
$ID_user = $_SESSION['utilisateur']['ID_user']; 


//récupérer la sélection et quantités
$selection= $_POST['selection'] ?? null; //car on choisi le menu dans un ckeckbox tableau [ID_menu][ID_plat] => 1
$quantites = $_POST['quantite'] ?? null; // tableau [ID_menu][ID_plat] => qté
$ID_restaurant = $_POST['ID_restaurant'] ?? null;

// 3. Vérification des données reçues
if (!$selection || !$ID_restaurant) {
    echo "Erreur : Aucun plat sélectionné ou restaurant manquant.";
    exit;
}

try {
    //Récupérer ID_restaurant:
    // $stmt = $pdo->prepare("SELECT ID_restaurant FROM menu WHERE ID_menu = ?");
    // $stmt->execute([$ID_user, $ID_restaurant, date('Y-m-d H:i:s'), 'en_préparation']);
    // $menu = $stmt->fetch(PDO::FETCH_ASSOC);
    
// 4. Création de la commande principale
    $stmt = $pdo->prepare("INSERT INTO commandes (ID_user,ID_restaurant, date_commande, état) VALUES (?, ?, ?,?)");
    $stmt->execute([$ID_user, $ID_restaurant, date('Y-m-d H:i:s'), 'en_préparation']);
    $ID_commande = $pdo->lastInsertId(); // Récupérer l'ID de la commande créée

    //5.insertion dans la commande des plats et quantités sélectionné:
    $stmtInsert = $pdo->prepare("INSERT INTO commande_plat (ID_commande, ID_plat, quantité) VALUES (?, ?, ?)");

    // 6. Parcourir tous les plats sélectionnés et insérer dans commande_plat
     foreach ($selection as $ID_menu => $plats) {
        foreach ($plats as $ID_plat => $checked) {
            // Vérifier si la quantité a été définie
            $quantite = isset($quantites[$ID_menu][$ID_plat]) ? (int)$quantites[$ID_menu][$ID_plat] : 1;
            // Exécution de l'insertion pour chaque plat
            $stmtInsert->execute([$ID_commande, $ID_plat, $quantite]);
        }
     }

    //redirection
    header('Location: client_controller.php'); // Retour à la liste des commandes mis à jour
    exit;

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}

