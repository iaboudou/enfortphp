<?php
$pdo = new PDO("pgsql:host=postgres;port=5432;dbname=renfortphp", "postgres", "ilyassdb", [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$sum = 0;
$arr = [8000, 5000, 15000, 3000, 12000];
$count = 0;

for ($i = 0; $i < count($arr); $i++) {
    $sum += $arr[$i];

    if ($arr[$i] > 7000) {
        $count++;
    }
}


// ---------------------

function formatPrix(int $centimes)
{
    return $centimes / 100;
}

// ----------------------
?>

<form method="POST">
    <input name="nom" placeholder="write...." />
    <button type="submit" name="send">click</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["send"])) {

    if ($_POST["nom"] == "sara") {
        echo "Bonjour " . $_POST["nom"];
    } else {
        echo "go away";
    }
}
?>

<!--  -->

<form method="POST">

    <input type="text" name="input" />
    <button type="submit">click</button>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["input"])) {
        if ((int) $_POST["input"] > 1000 && (int) $_POST["input"] < 5000) {
            echo "accepted";
        } else {
            echo "refused";
        }
    }
    ?>
</form>


<!-- add -->
<form method="POST">
    <div>insert:</div>
    <input type="text" name="modele" placeholder="modèle" required>
    <input type="text" name="reference" placeholder="référence" required>
    <input type="number" name="prix" placeholder="prix" required>
    <button type="submit" name="add-velo">ajouter</button>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add-velo"])) {
        $modele = $_POST["modele"];
        $reference = $_POST["reference"];
        $prix = $_POST["prix"];

        try {
            $st = $pdo->prepare("insert into velos (modele, reference, prix_jour) values (?, ?, ?)");
            $st->execute([$modele, $reference, $prix]);
            echo "vélo ajouté";
        } catch (Exception $e) {
            echo "erreur : vélo non ajouté";
        }
    }
    ?>
</form>


<!-- update -->
<form method="POST">
    <div>update:</div>
    <input type="text" name="reference" placeholder="référence" required>
    <input type="text" name="modele" placeholder="nouveau modèle" required>
    <input type="number" name="prix" placeholder="nouveau prix" required>
    <button type="submit" name="update-velo">modifier</button>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update-velo"])) {
        $reference = $_POST["reference"];
        $modele = $_POST["modele"];
        $prix = $_POST["prix"];

        try {
            $st = $pdo->prepare("update velos set modele = ?, prix_jour = ? where reference = ?");
            $st->execute([$modele, $prix, $reference]);

            if ($st->rowCount() > 0) {
                echo "vélo modifié";
            } else {
                echo "référence introuvable";
            }
        } catch (Exception $e) {
            echo "erreur : vélo non modifié";
        }
    }
    ?>
</form>

<!-- join -->

<div>
    <h3>Join</h3>
    <?php
    $stat = $pdo->query("
            select 
            locations.client,
            velos.modele,
            velos.prix_jour
            from locations
            left join velos on velos.id=locations.velo_id
            ");
    $ev = $stat ->fetchAll();

    foreach($ev as $t) {
            echo $t["client"] ."-----" .$t["modele"] ."-----" .$t["prix_jour"] ;
        echo "<br>";
    }
        ?>
</div>


<!-- list -->
 <h3>list</h3>
<div>
    <?php
    try {


        $st = $pdo->query("select * from velos;");
        $data = $st->fetchAll();


        foreach ($data as $el) {
            echo $el["modele"];
            echo " - " . $el["reference"];
            echo " - " . $el["prix_jour"];
            echo "<br>";
        }

    } catch (Exception $e) {
        echo "can't connect";
    }
    ?>
</div>