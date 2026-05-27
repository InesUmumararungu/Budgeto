<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle Catégorie</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        input[type="text"] { width: 90%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; }
        input[type="submit"] { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button { background-color: #f44336; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Créer une catégorie</h2>
        
        <form action="../../controller/depenses/depensesController.php" method="POST">
            
            <div>
                <label for="nom_categorie" style="display:block; margin-bottom:10px;">Nom de la nouvelle catégorie :</label>
                <input type="text" id="nom_categorie" name="nom_categorie" placeholder="Ex: Abonnements" required>
            </div>
            
            <input type="hidden" name="action" value="ajouter_categorie">
            <input type="submit" value="Enregistrer">
            
        </form>
        
        <button type="button" onclick="window.close()">Annuler et Fermer</button>
        
    </div>

</body>
</html>