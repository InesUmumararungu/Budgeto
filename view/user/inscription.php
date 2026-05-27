
<div class= "form-container">
    <h1>Inscription</h1>
    
  <div class="row">
    <form class="col s12" action="controller/user/utilisateurController.php" method="POST">
      <div class="row">
        <div class="input-field col s6">
          <input id="prenom" name="prenom" type="text" class="validate">
          <label for="prenom">Prenom</label>
        </div>
        <div class="input-field col s6">
          <input id="nom" name="nom" type="text" class="validate">
          <label for="nom">nom</label>
        </div>
      </div>
      <div class="row">
        <div class="input-field col s12">
          <input id="email" name="email" type="email" class="validate">
          <label for="email">Email</label>
        </div>
      </div>
      <div class="row">
        <div class="input-field col s12">
          <input id="mdp" name="mdp" type="password" class="validate">
          <label for="password">Mot de passe</label>
        </div>
      </div>
    </div>

      <input type="hidden" name="action" value="ajouter">
      <input type="submit" name="valider" value="valider">
    </form>
  </div>
</div>