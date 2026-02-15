<?php
require 'db_connection.php';
  function addDepense($montant, $description, $categorieId, $userId, $dateDepense)
  {
    global $connexion;
    $sql = "INSERT INTO depences (montant, description, categorie_id, user_id, date_depence) VALUES (:montant, :description, :categorie_id, :user_id, :date_depense)";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([
        ':montant' => $montant,
        ':description' => $description,
        ':categorie_id' => $categorieId,
        ':user_id' => $userId,
        ':date_depense' => $dateDepense
    ]);
    return true;
  }
  function getDepensesByUser($userId)
    {
        global $connexion;
        $sql = "SELECT d.*, c.nom AS categorie_nom FROM depences d JOIN categories c ON d.categorie_id = c.id_cat WHERE d.user_id = :user_id ORDER BY d.date_depence DESC";
        $stmt = $connexion->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
function getDepensesByUserAndCategorie($userId, $categorieId)
{
    global $connexion;
    $sql = "SELECT d.*, c.nom AS categorie_nom FROM depences d JOIN categories c ON d.categorie_id = c.id_cat WHERE d.user_id = :user_id AND d.categorie_id = :categorie_id ORDER BY d.date_depence DESC";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([':user_id' => $userId, ':categorie_id' => $categorieId]);
    return $stmt->fetchAll();
}
function deleteDepense($depenceId)
{
    global $connexion;
    $sql = "DELETE FROM depences WHERE id_depence = :id_depence";
    $stmt = $connexion->prepare($sql);
    return $stmt->execute([':id_depence' => $depenceId]);
}