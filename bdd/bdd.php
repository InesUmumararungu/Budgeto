<?php
try{

    $user = "Ines";
    $pass = "helloNene123";
    $bdd = new PDO('mysql:host=localhost;dbname=budgeto;charset=utf8mb4', $user, $pass);

}catch(PDOException $e){
        print "erreur! :" .$e->getmessage() .
        "<br>";
        die();
}

?>