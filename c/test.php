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
?>