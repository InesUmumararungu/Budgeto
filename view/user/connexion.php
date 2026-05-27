  <div class="form-container">
    <h1>Se Connecter</h1>

    <?php 
      if (!empty($_SESSION['erreur'])) {
        echo '<div style="color: red; padding: 10px; background-color: #ffcccc; border-radius: 5px; margin-bottom: 20px;">' . htmlspecialchars($_SESSION['erreur']) . '</div>';
        unset($_SESSION['erreur']);
      }
    ?>

    <div class="row">
      <form class="col s12" action="controller/user/utilisateurController.php" method="POST">

        <div class="row">
          <div class="input-field col s12">
            <input id="email" type="email" name="email" class="validate">
            <label for="email">Email</label>
          </div>
        </div>

        <div class="row">
          <div class="input-field col s12">
            <input id="password" type="password" name="mdp" class="validate">
            <label for="password">Mot de passe</label>
          </div>
        </div>

        <input type="hidden" name="action" value="connexion">
        <button type="submit" name="valider" class="btn ajouter-btn">Valider</button>
      </form>
    </div>
  </div>