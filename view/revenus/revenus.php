<?php
// 1. SÉCURITÉ : On s'assure que l'utilisateur est bien connecté
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=connexion");
    exit();
}

// On charge les fichiers nécessaires une seule fois
require_once('bdd/bdd.php');
require_once('model/revenus/revenusModel.php');

// On crée l'objet
$modeleRevenu = new Revenu($bdd);

// 2. ISOLATION : On récupère l'ID de l'utilisateur depuis la session
$id_user = $_SESSION['user']['id_user'];

// 3. On récupère les catégories ET on filtre les dépenses pour CET utilisateur uniquement
$Revenus = $modeleRevenu->getRevenus($id_user);
$categories = $modeleRevenu->getCategories($id_user);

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
   <h1>Enregistrer une source de revenu</h1>
    <div>
        <form class="register-revenue" action="controller/revenus/revenusController.php" method="POST">
            <div>
                <label for="revenu">Objet de revenu</label>
                <input id="revenu" name="objet" type="text" class="validate_rev" required>
            </div>
            
            <div>
                <label for="montant-rev">Montant</label>
                <input id="montant-rev" name="montant" type="number" step="0.01" class="validate_rev" required> euros
            </div>
            
            <div>
                <label for="date-rev">Date de la transaction</label>
                <input id="date-rev" name="date_transaction" type="date" class="validate_rev" required>
            </div>
            
            <div class="form-group">
                <label for="categorie-rev">Catégorie</label>
                <select name="id_cat_rev" id="categorie-rev" class="validate_rev" required>
                    <option value="" disabled selected>Choisir une catégorie</option>
                    
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['id_cat_rev']) ?>">
                            <?= htmlspecialchars($cat['nom_categorie']) ?>
                        </option>
                    <?php endforeach; ?>
                    
                </select>
                
                <a href="#" onclick="window.open('view/revenus/creer_categorie.php', 'NouvelleCategorie', 'width=500,height=400,left=200,top=200'); return false;" style="display: block; margin-top: 5px; font-size: 0.9em; color: blue;">
    + Créer une nouvelle catégorie</a>
            </div>
            
            <div>
                <label for="note-rev">Ajouter un commentaire</label>
                <input id="note-rev" name="commentaire" type="text" class="validate_rev">
            </div>
            
            <input type="hidden" name="action" value="ajouter">
            <input type="submit" name="enregistrer-revenu" value="Enregistrer un revenu">
        </form>
    </div>
    <h2>Revenus enregistrés</h2>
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
            <?php foreach ($Revenus as $rev): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($rev['date_transaction'])) ?></td>
                <td><?= htmlspecialchars($rev['objet']) ?></td>
                <td><?= number_format($rev['montant'], 2, ',', ' ') ?> €</td>
                <td><?= htmlspecialchars($rev['nom_categorie']) ?></td>
                <td><?= htmlspecialchars($rev['commentaire']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>