<?php

session_start();

include("../../model/user/utilisateurModel.php");
include("../../bdd/bdd.php");

if (isset($_POST["action"])) {

    $utilisateurController = new UtilisateurController($bdd);

    switch ($_POST["action"]) {
        case "ajouter":
            $utilisateurController->create();
            break;
        case 'connexion':
            $utilisateurController->checklogin();
            break;
        case "update":
            break;
        case "supprimer":
            break;
        
        default:
            header("Location:../../index.php?page=dashboard");
            break;
    }
}

class utilisateurController
{
    private $utilisateur;
    function __construct($bdd)
    {
        $this->utilisateur = new Utilisateur($bdd);
    }

    public function create()
    {
        $this->utilisateur->ajouterUtilisateur($_POST["prenom"],$_POST["nom"],$_POST["email"],$_POST["mdp"]);
        $_SESSION['messageSucces'] = "Veuillez vous connexter maintenant !";
        header("Location:../../index.php?page=connexion");
    }

    public function checklogin(){
        //s'assurer que le mail et le mdp sont bien entrés
         if (empty($_POST['email']) || empty($_POST['mdp'])) {
            //s'il manque les identifiants
            $login = false;
            $_SESSION['erreur'] = "il manque votre mail ou votre mot de passe";
            }else{
                $login = $this->utilisateur->checklogin($_POST['email'], $_POST['mdp']);
            }
        if (!$login){
            $_SESSION['erreur'] = "le mot de passe ou le mail est incorrect"; 
            header("Location:../../index.php?page=connexion"); //redirection à la page de connexion
            exit;
        }
        // successful login, store user data in session
        $_SESSION['user'] = $login;
        $_SESSION['messageSucces'] = "Connexion réussie!";
        header("Location:../../index.php?page=dashboard"); //redirection au tableau de board
    }


}


?>