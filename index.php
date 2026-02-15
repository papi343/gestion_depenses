<?php
session_start();
$index = true;
include 'header.php'; 
include 'navbar.php';
unset($_SESSION['error']);

?>
<main>
    <div class="container">
        <h1>
            Bienvenue <?= $_SESSION['user_prenom'] ?>  <?= $_SESSION['user_nom'] ?> sur L2GL  APP
        </h1>
    </div>
</main>

<?php include 'footer.php'; ?>