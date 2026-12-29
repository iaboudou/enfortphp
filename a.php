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