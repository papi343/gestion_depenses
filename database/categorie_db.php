<?php
require 'db_connection.php';

function getAllCategories() {
    global $connexion;
    $stmt = $connexion->query("SELECT * FROM categories");
    return $stmt->fetchAll();
}
