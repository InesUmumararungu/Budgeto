<?php
session_start();

include("../../bdd/bdd.php"); 
include("../../model/depenses/depensesModel.php");


if (isset($_POST["action"])) {

   
    $depensesController = new depensesController($bdd);

    switch ($_POST["action"]) {
        case "ajouter":
            $depensesController->enregistrerDepense();
            break;
            
        case "ajouter_categorie":
            $depensesController->ajouterCategorie();
            break;
            
        case "update":
            break;
            
        case "supprimer":
            break;
        
        default:
            header("Location: ../../index.php?page=dashboard");
            break;
    }

}


class depensesController
{
    private $depenses;

    function __construct($bdd)
    {
        $this->depenses = new depense($bdd);
    }

    public function enregistrerDepense()
    {
        $objet = $_POST["objet"];
        $montant = $_POST["montant"];
        $date = $_POST["date_transaction"];
        $categorie = $_POST["id_cat_dep"];
        $commentaire = $_POST["commentaire"];
        
        // On récupère l'ID de l'utilisateur connecté depuis la session
        $id_user = $_SESSION['user']['id_user']; 
        
        // On passe cet ID au modèle
        $success = $this->depenses->enregistrerDepense($objet, $montant, $date, $categorie, $commentaire, $id_user);
        
        if ($success) {
            $_SESSION['messageSucces'] = "Dépense enregistrée avec succès !";
            header("Location: ../../index.php?page=depenses");
            exit();
        } else {
            echo "Erreur lors de l'enregistrement de la dépense.";
        }
    }

    // Method to handle saving a new category
    public function ajouterCategorie()
    {
        $nom_categorie = $_POST["nom_categorie"];
        
        // On récupère l'ID de l'utilisateur connecté depuis la session
        $id_user = $_SESSION['user']['id_user'];
        
        $success = $this->depenses->ajouterCategorie($nom_categorie, $id_user);
        
        if ($success) {
            // Le script magique pour rafraîchir la page principale et fermer l'onglet
            echo "<script>
                if (window.opener && !window.opener.closed) {
                    window.opener.location.reload();
                }
                window.close();
            </script>";
        } else {
            echo "<div style='color: red; text-align: center; margin-top: 20px;'>
                    Erreur lors de la création de la catégorie.
                    <br><br>
                    <button onclick='window.close()'>Fermer l'onglet</button>
                  </div>";
        }
    }
}
?>