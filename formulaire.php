<form action=action.php method=post>
    <label for="login">Login</label>
    <input type="text" name="login" id="login">
    <label for="password">Mot de passe</label>
    <input type="password" name="password" id="password">
    <input type="submit" name="Valider" value="Valider">
</form>
<?php
if(isset($_GET["error"])){
    echo "<p>Erreur</p>";
}
?>