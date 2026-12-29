<?php

require("./db.php");

// 
echo "<h3>count</h3>";

$st = db()->query("select count(*) from velos;");
$vel = $st->fetch()["count"];

echo $vel;

// 
echo "<h3>affiche</h3>";
$st = db()->query("select * from velos;");

if ($st->rowCount() != 0) {
    $v = $st->fetchAll();

    foreach ($v as $a) {
        echo $a['id'];
        echo $a['modele'];
        echo $a['reference'];
        echo $a['prix_jour'];

        echo "<br>";
    }
} else {
    echo "no row found";
}

// 
echo "<h3>4. Refuser une référence en double</h3>";
?>

<form method="post">
    <input type="text" name="modele" placeholder="modèle" required>
    <input type="text" name="reference" placeholder="référence" value="VEL-" pattern="VEL-.*" required>
    <input type="number" name="prix_jour" placeholder="prix par jour" min="1000" max="50000" required>
    <button type="submit" name="s">envoyer</button>
    <?php

    add();

    function add()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST' && !isset($_POST['s']))
            return;

        $stat = db()->prepare("select 1 from velos where reference=?");
        $stat->execute([$_POST["reference"]]);

        $vl = $stat->fetch();

        if ($vl)
            return;

        $stat = db()->prepare("insert into velos (modele, reference, prix_jour) values (?, ?, ?)");
        $stat->execute([$_POST["modele"], $_POST["reference"], $_POST["prix_jour"]]);
    }
    ?>
</form>