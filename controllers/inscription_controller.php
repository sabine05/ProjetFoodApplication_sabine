
<?php
require_once '../model/utilisateur_model.php';
require_once '../model/restaurant_model.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

 // Créer l'utilisateur et récupérer son ID_user
    $id_user = creerUtilisateur($nom, $email, $mot_de_passe, $role);

   if ($id_user) {
        // Si c'est un restaurateur, créer automatiquement un restaurant
        if ($role === 'restaurant') {
            $nom_restaurant = $nom ;
            $adresse = $_POST['adresse'] ?? null; ; 
            creerRestaurant($id_user, $nom_restaurant,$adresse);
        }

        header('Location: ../connexion.php?inscription=success');
    } else {
        header('Location: ../inscription.php?error=1');
    }
    exit;
}
