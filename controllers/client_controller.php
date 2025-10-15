<?php
session_start();
// ICI je consulte mes commandes existantes

require_once '../model/commande_model.php';
require_once '../config/db.php';

if(!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['rôle']!='client'){
    header('Location: ../connexion.php');
    exit;
}

$commandes = getCommandesByClientId($_SESSION['utilisateur']['ID_user']);
require '../vue/client/mes_commandes.php';//redirection vers l'affichage de la liste des commandes