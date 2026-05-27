<?php
class Utilisateur
{
    function __construct($bdd)
    {
        $this->bdd = $bdd;
    }
public function ajouterUtilisateur($prenom, $nom, $email, $mdp)
    {
        $req = $this->bdd->prepare("INSERT INTO utilisateur (prenom, nom, email, mdp) VALUES (:prenom, :nom, :email, :mdp)");
        $req->bindParam(":prenom", $prenom);
        $req->bindParam(":nom", $nom);
        $req->bindParam(":email", $email);
        $req->bindParam(":mdp", $mdp);

        return $req->execute();
    }


public function checklogin($email, $mdp){
    //requête sql
    $req = $this->bdd->prepare("SELECT * FROM utilisateur WHERE email= :email AND mdp= :mdp");
    $req->bindParam(":email", $email);
    $req->bindParam(":mdp", $mdp);
    //executer la requête sql
    $req->execute();

    // fetch one row; returns false if none found
    return $req->fetch(PDO::FETCH_ASSOC);
}
    
}
?>