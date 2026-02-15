
<?php
session_start();
$create_depence= true;
include "../../header.php";
include "../../navbar.php";
require '../../database/categorie_db.php';
$categories = getAllCategories();
$errorMessage = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>
   <section class="mb-5 mt-5">

    <!-- Formulaire -->


     <h1 class="text-center mt-4 mb-6">Ajouter une depences</h1>
    <div class="container mt-4 mb-4">
        <?php if($errorMessage): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($errorMessage) ?>
                </div>
            <?php endif ;?>
        <form method="POST" action="/actions/depences/create_action.php" >

            <div class="mb-4">
                <label class="">montant de la depense</label>
                <input name="montant" type="number" class="form-control" placeholder="montant de la depense">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Description</label>
                <textarea name="description" class="form-control" placeholder="Description du produit"></textarea>
            </div>

            <div class="mb-3">
                                <label class="form-label">Durée de location</label>
                                <select name="choix" class="form-select">
                                    <option value="">Sélectionnez une catégorie</option>
                                    <?php foreach ($categories as $categorie): ?>
                                        <option value="<?= $categorie['id_cat'] ?>"><?= $categorie['nom'] ?></option>
                                    <?php endforeach; ?>
                                </select>
             </div>


            <div class="mb-6">
                <label class="block font-semibold mb-1">Date de la depences</label>
                <input type="date" name="date_depense" class="form-control" placeholder="Date de la depense">
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary">
                    ajouter
                </button>
            </div>

        </form>
    </div>
</section>
<?php include '../../footer.php'; ?>
