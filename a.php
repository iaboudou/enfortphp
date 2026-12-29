<h3>Afficher une liste de vélos</h3>

<?php
$velos = [
    ["modele" => "VTT Rockrider", 'prix_jour' => 8000],
    ["modele" => "Vélo de ville", 'prix_jour' => 5000],
    ["modele" => "Vélo électrique", 'prix_jour' => 15000],
    ["modele" => "Vélo enfant", 'prix_jour' => 3000],
    ["modele" => 'VTT Trek', 'prix_jour' => 12000]
];

foreach($velos as $v) {
    echo "<div> " .$v['modele'] ."---"  .$v['prix_jour']  ."</div>";
}
?>

<!--  -->
<h3>2. Trouver le vélo le plus cher</h3>

<div>
<?php
    $max = -INF;
    $plusCher = "";
    foreach ($velos as $v) {
        if ($v['prix_jour'] >= $max) {
            $max = $v['prix_jour'];
            $plusCher = $v['modele'];
        }
    }
    echo $plusCher;
?>
</div>
    

<!--  -->
<h3>3. Filtrer par prix maximum</h3>
<div>
<?php
    function filtrerParPrixMax($velos, $max) {
        $t = [];
        foreach($velos as $r) {
            if ($r['prix_jour'] <= $max) {
                array_push($t, $r);
            }
        }
        return $t;
    }
    foreach(filtrerParPrixMax($velos, 8000) as $e) {
        echo $e['modele'];
        echo "<br/>";
    }
?>
</div>

<!--  -->
<h3>4. Afficher les prix en MAD</h3>
<div>
<?php

    function formatPrix($centimes){
        return (string) ($centimes /100) . "" . $centimes % 100 ." MAD"; 
    }

    
    foreach($velos as $v) {
        echo formatPrix($v['prix_jour']);
        echo "<br/>";
    }
?>
</div>