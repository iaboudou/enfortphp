<h3>List :</h3>
<?php
require("./db.php");
listAcc();

function listAcc()
{
    $stat = db()->query("select * from accessoires;");
    $vals = $stat->fetchAll(PDO::FETCH_ASSOC);
    if ($vals == null) {
        echo "nothing exists";
        return;
    }
    foreach ($vals as $val) {
        foreach ($val as $k => $v) {
            echo $k . " : " . $v . " | ";
        }
        echo "<br/>";
    }
}
?>