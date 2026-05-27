<?php
// 1. SÉCURITÉ : On s'assure que l'utilisateur est bien connecté
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=connexion");
    exit();
}

// On charge les fichiers nécessaires une seule fois
require_once('bdd/bdd.php');
require_once('model/depenses/depensesModel.php');

// On crée l'objet
$modeleDepense = new Depense($bdd);

// 2. ISOLATION : On récupère l'ID de l'utilisateur depuis la session
$id_user = $_SESSION['user']['id_user'];

// 3. On récupère les catégories ET on filtre les dépenses pour CET utilisateur uniquement
$depenses = $modeleDepense->getDepenses($id_user);
$categories = $modeleDepense->getCategories($id_user);

?>
<div class="">
    <?php if (isset($_SESSION['messageSucces'])): ?>
        <p style="color: green; font-weight: bold;">
            <?php 
                echo htmlspecialchars($_SESSION['messageSucces']); 
                unset($_SESSION['messageSucces']); // On l'efface après l'affichage
            ?>
        </p>
    <?php endif; ?>
    
    <h1>Enregistrer une dépense</h1>
    <div>
        <form class="register-depense" action="controller/depenses/depensesController.php" method="POST">
            <div>
                <label for="depense">Objet de dépense</label>
                <input id="depense" name="objet" type="text" class="validate_dep" required>
            </div>
            
            <div>
                <label for="montant-dep">Montant</label>
                <input id="montant-dep" name="montant" type="number" step="0.01" class="validate_dep" required> euros
            </div>
            
            <div>
                <label for="date-dep">Date de la transaction</label>
                <input id="date-dep" name="date_transaction" type="date" class="validate_dep" required>
            </div>
            
            <div class="form-group">
                <label for="categorie-dep">Catégorie</label>
                <select name="id_cat_dep" id="categorie-dep" class="validate_dep" required>
                    <option value="" disabled selected>Choisir une catégorie</option>
                    
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['id_cat_dep']) ?>">
                            <?= htmlspecialchars($cat['nom_categorie']) ?>
                        </option>
                    <?php endforeach; ?>
                    
                </select>
                
                <a href="#" onclick="window.open('view/depenses/creer_categorie.php', 'NouvelleCategorie', 'width=500,height=400,left=200,top=200'); return false;" style="display: block; margin-top: 5px; font-size: 0.9em; color: blue;">
    + Créer une nouvelle catégorie</a>
            </div>
            
            <div>
                <label for="note-dep">Ajouter un commentaire</label>
                <input id="note-dep" name="commentaire" type="text" class="validate_dep">
            </div>
            
            <input type="hidden" name="action" value="ajouter">
            <input type="submit" name="enregistrer-depense" value="Enregistrer une dépense">
        </form>
    </div>

    <section class="depense-list">
        <h2>Dépenses enregistrées</h2>
        <?php if (!empty($depenses)): ?>
            <table style="width: 100%; text-align: left; margin-top: 20px;">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Objet</th>
                        <th>Montant</th>
                        <th>Catégorie</th>
                        <th>Commentaire</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($depenses as $depense): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($depense['date_transaction'])); ?></td>
                            <td><?php echo htmlspecialchars($depense['objet']); ?></td>
                            <td><?php echo htmlspecialchars(number_format($depense['montant'], 2, ',', ' ')); ?> €</td>
                            <td><?php echo htmlspecialchars($depense['nom_categorie'] ?? 'Non défini'); ?></td>
                            <td><?php echo htmlspecialchars($depense['commentaire'] ?? ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucune dépense enregistrée pour le moment.</p>
        <?php endif; ?>
    </section>
</div>