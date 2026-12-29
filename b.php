<script>
    history.replaceState(null, '', location.href)
</script>

<h3>1. Recevoir un formulaire</h3>
<form method="post">
    <input type="text" name="modele" pattern="VEL-.*" placeholder="modèle" value="VEL-">
    <input type="text" name="reference" placeholder="référence">
    <input type="number" name="prix_jour" placeholder="prix par jour">
    <button type="submit" name="s">envoyer</button>
    <br>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["s"])) {
        // echo $_POST["modele"];
        // echo $_POST['reference'];
        // echo $_POST["prix_jour"];
    
        $d = ['modele' => $_POST["modele"], 'reference' => $_POST['reference'], 'prix_jour' => $_POST["prix_jour"]];
        // echo count(validerVelo($d));
    
        $er = validerVelo($d);
        if (count($er) == 0) {
            echo "c valide";
        } else {
            foreach ($er as $r) {
                echo $r;
                echo "<br/>";
            }
        }
    }

    function validerVelo($data)
    {
        $messages = [];
        if (trim($data['modele']) === '' || trim($data['reference']) === '' || trim($data['prix_jour']) === '') {
            array_push($messages, "les champs sont obligatoires");
            return $messages;
        }
        if (mb_strlen($data["modele"]) < 2 || mb_strlen($data["modele"]) > 40) {
            array_push($messages, "Le modèle doit avoir de 2 à 40 caractères");
        }
        if (!str_starts_with("VEL-", $data['modele'])) {
            array_push($messages, "modele pas valide");
        }
        try {
            $p = (float) $data['prix_jour'];
            if ($p < 1000 || $p > 50000) {
                array_push($messages, "prix n'est pas valaide");
            }
        } catch (Exception $e) {
            array_push($messages, "prix n'est pas valaide");
        }
        return $messages;
    }

    ?>
</form>