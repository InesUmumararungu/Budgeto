<?php
session_start();

include("../../bdd/bdd.php"); 
include("../../model/revenus/revenusModel.php");


if (isset($_POST["action"])) {

    $revenusController = new revenusController($bdd);

    switch ($_POST["action"]) {
        case "ajouter":
            $revenusController->enregistrerRevenu();
            break;
            
        case "ajouter_categorie":
            $revenusController->ajouterCategorie();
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

class revenusController
{
    private $revenus;

    function __construct($bdd)
    {
        // On instancie la classe du modèle des revenus
        $this->revenus = new Revenu($bdd);
    }

    public function enregistrerRevenu()
    {
        $objet = $_POST["objet"];
        $montant = $_POST["montant"];
        $date = $_POST["date_transaction"];
        $categorie = $_POST["id_cat_rev"]; 
        $commentaire = $_POST["commentaire"];
        
        // On récupère l'ID de l'utilisateur connecté depuis la session
        $id_user = $_SESSION['user']['id_user']; 
        
        // On passe cet ID au modèle des revenus
        $success = $this->revenus->enregistrerRevenus($objet, $montant, $date, $categorie, $commentaire, $id_user);
        
        if ($success) {
            $_SESSION['messageSucces'] = "Revenu enregistré avec succès !";
            header("Location: ../../index.php?page=revenus"); // Redirection vers la page des revenus
            exit();
        } else {
            echo "Erreur lors de l'enregistrement du revenu.";
        }
    }

    // Méthode pour gérer l'ajout d'une nouvelle catégorie de revenu
    public function ajouterCategorie()
    {
        $nom_categorie = $_POST["nom_categorie"];
        
        // On récupère l'ID de l'utilisateur connecté depuis la session
        $id_user = $_SESSION['user']['id_user'];
        
        $success = $this->revenus->ajouterCategorie($nom_categorie, $id_user);
        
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