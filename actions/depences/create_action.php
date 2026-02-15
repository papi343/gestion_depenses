<?php
session_start();
require '../../database/categorie_db.php';
require '../../database/depence_db.php';

if(!isset($_SESSION['user_id'])){
    header('Location: /views/auth/login.php');
    exit();
}
if($_SERVER["REQUEST_METHOD"] === "POST") {
         //var_dump($_POST['montant'], $_POST['description'], $_POST['choix'], $_POST['date_depense'], $_SESSION['user_id']);
    if(!empty($_POST['montant']) && !empty($_POST['description']) && !empty($_POST['choix']) && !empty($_POST['date_depense'])){

    $montant = $_POST["montant"];
    $description = $_POST["description"];
    $categorie = $_POST["choix"];
    $dateDepense = $_POST["date_depense"];
    $userId = $_SESSION['user_id'];

    if($montant <= 0){
        $_SESSION['error'] = "Le montant doit être supérieur à zéro";
        header('Location: /views/depences/create.php');
        exit();
    }
    $userId = $_SESSION['user_id'];
  

    //Verification
    $result = addDepense($montant, $description, $categorie, $userId, $dateDepense);
    if($result){
        var_dump($result);
           $_SESSION['error'] = "Depense ajoutée avec succès";
        header('Location: /views/depences/index.php');
          exit();
     
      
    }else $_SESSION['error'] = "Erreur lors de l'ajout de la depense";

    } else $_SESSION['error'] = "Veuillez remplir tous les champs!";
}
header('Location: /views/depences/create.php');
exit();
