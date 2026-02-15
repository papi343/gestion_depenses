<?php
session_start();
require '../../database/depence_db.php';
if($_SERVER["REQUEST_METHOD"] === "POST") {
    if(!empty($_POST['depence_id']) ){
        if($_POST['user_id'] != $_SESSION['user_id']){
            $_SESSION['error'] = "Vous n'avez pas le droit de supprimer cette depense!";
            header('Location: /views/depences/index.php');
            exit();
        }
        $depenceId = $_POST['depence_id'];
        $result = deleteDepense($depenceId);
        if($result){
            $_SESSION['error'] = "Depense supprimée avec succès";
        }else $_SESSION['error'] = "Erreur lors de la suppression de la depense";
    } 
}
header('Location: /views/depences/index.php');
exit();