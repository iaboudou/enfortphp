<?php

require("./db.php");

update();




function update()
{

    if ($_SERVER["REQUEST_METHOD"] != 'POST' || !isset($_POST["add"])) {
        return;
    }


    if (!prixvalid($_POST["prix_jour"])) {
        echo "prix pas valide";
        return;
    }

    if (!nomvalid($_POST["nom"])) {
        echo "nom pas valide";
        return;
    }

    if (!stockvalid($_POST["stock"])) {
        echo "stock pas valide";
        return;
    }

    $stat = db()->prepare("insert into accessoires (nom, prix_jour, stock) values (?, ?, ?)");
    $stat->execute([$_POST["nom"], $_POST["prix_jour"], $_POST["stock"]]);

    header("Location: ./index.php");
    exit;
}

function validerAccessoire($data)
{
    return nomvalid($data["nom"]) && prixvalid($data["prix_jour"]) && stockvalid($data["stock"]);
}


function nomvalid($nom)
{
    return preg_match("/^[a-zA-Z\s\']{2,40}$/", $nom) == 1;
}

function prixvalid($prix)
{
    try {
        $p = (int) $prix;
        return $p >= 500 && $p < 10_000;
    } catch (Exception $e) {
        return false;
    }
}

function stockvalid($stock)
{
    try {
        $s = (int) $stock;
        return $s >= 0 && $s == $stock;
    } catch (Exception $e) {
        return false;
    }
}


?>



<script>
    history.replaceState(null, "", location.href)
</script>


<h3>Ajouter :</h3>
<form method="post">
    <input type="text" name="nom" placeholder="nom">
    <input type="number" name="prix_jour" placeholder="prix par jour">
    <input type="number" name="stock" placeholder="stock">
    <button type="submit" name="add">click</button>
</form>
