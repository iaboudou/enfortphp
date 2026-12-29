<h3>1. Recevoir un formulaire</h3>
<form method="post">
    <input type="text" name="modele" placeholder="modèle">
    <input type="text" name="reference" placeholder="référence">
    <input type="text" name="prix_jour" placeholder="prix par jour">
    <button type="submit">envoyer</button>

<?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo $_POST["modele"];
        echo $_POST['reference'];
        echo $_POST["prix_jour"];
    }
?>

</form>
