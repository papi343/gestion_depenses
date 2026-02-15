<?php
session_start();
$liste_depence= true;
include "../../header.php";
include "../../navbar.php";
require '../../database/depence_db.php';
require '../../database/categorie_db.php';
$categories = getAllCategories();
if(isset($_SESSION['user_id'])){
 $liste_depence = getDepensesByUser($_SESSION['user_id']) ?? [];
} 

    $total_depence = 0;
    $total_par_categorie =0;
$totalselec = 0;
$errorMessage = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>
<section class="mb-5 mt-5">

    <h1 class="text-center mt-4 mb-4">Liste des depences</h1>
    <div class="container mt-4 mb-4">
                    <?php if (empty($liste_depence)): ?>
                <tr>
                    <td colspan="4" class="text-center alert alert-danger">Aucune depence trouvée</td>
                </tr>
            <?php endif; ?>
           <?php if($errorMessage): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($errorMessage) ?>
                </div>
            <?php endif ;?>
            <form method="GET" action="/views/depences/index.php" class="mb-4">
                <div class="input-group">
                    <select name="categorie" class="form-select">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= $categorie['id_cat'] ?>" >
                                <?= htmlspecialchars($categorie['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Filtrer</button>
        
                </div>
            </form>
          
            <div>
                <?php if (isset($_GET['categorie'])): ?>
                    <h3>Depences pour la catégorie  selectionner:</h3>
                        <?php foreach ($liste_depence as $liste): ?>

                            <?php if ($liste['categorie_id'] == $_GET['categorie']): ?>
                                <?php $totalselec = $totalselec + $liste['montant'] ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <p>Total : <?= $totalselec ?> FCFA</p>
                    <?php endif; ?>

                        
                   
            </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Montant</th>
                    <th>Catégorie</th>
                </tr>
            </thead>

            <tbody>
                    <?php if (empty($liste_depence)): ?>
                        <tr>
                            <td colspan="4" class="text-center alert alert-danger">Aucune depence trouvée</td>
                        </tr>
                    <?php else: ?>
                <?php foreach ($liste_depence as $depence): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($depence['date_depence'])) ?></td>
                        <td><?= htmlspecialchars($depence['description']) ?></td>
                        <td><?= number_format($depence['montant']) ?> FCFA</td>
                        <td><?= htmlspecialchars($depence['categorie_nom']) ?></td>
                        <?php $total_depence += $depence['montant']; ?>
                        <td>
                            <form method="POST" action="/actions/depences/delete_action.php" style="display:inline;">
                                <input type="hidden" name="depence_id" value="<?= $depence['id_depence'] ?>">
                                <input type="hidden" name="user_id" value="<?= $depence['user_id'] ?>"  >
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        <h2>Total des dépenses : <?= $total_depence ?> FCFA</h2>
    </div>
<div class="container mt-4">
    <h2>Récapitulatif par catégorie</h2>

        <tbody>
            <?php 
            if (empty($liste_depence)): ?>
                <tr>
                    <td colspan="4" class="text-center alert alert-danger">Aucune depence trouvée</td>
                </tr>
            <?php else: ?>
            <?php foreach ($liste_depence as $list): ?>
          <?php  foreach ($categories as $cat): ?>
                <?php if ($list['categorie_id'] == $cat['id_cat']) : ?>
                    <tr>
                        <td><?= htmlspecialchars($cat['nom']) ?></td>
                        <td><?= $total_par_categorie = $total_par_categorie + $list['montant'] ?> FCFA</td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <p> total pour la categorie <?= htmlspecialchars($cat['nom']) ?> : <?= $total_par_categorie ?> FCFA</p>
            <?php $total_par_categorie = 0; ?>
             <?php
         endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</section>
<?php include '../../footer.php'; ?>
