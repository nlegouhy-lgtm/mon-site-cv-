
<?php

require_once 'config.php';
require 'donnees.php';
require 'fonctions.php';


$ateliersAffiches = $ateliers;


$jour = $_GET['jour'] ?? 'tous';


if ($jour == "1" || $jour == "2") {

    $ateliersAffiches = [];

    foreach ($ateliers as $atelier) {

        if ($atelier["jour"] == $jour) {
            $ateliersAffiches[] = $atelier;
        }

    }

}
elseif ($jour != "tous") {
    $message = "Le jour demandé n'existe pas.";
}


$nombreAteliers = count($ateliersAffiches);
$totalPlaces = 0;

foreach ($ateliersAffiches as $atelier) {

    $totalPlaces += placesRestantes(
        $atelier["capacite"],
        $atelier["inscrits"]
    );

}

include PROJECT_ROOT . '/fragments/header.php';

?>

<h2>Programme des ateliers</h2>

<p>
    <a href="index.php">Tous les jours</a>
    |
    <a href="index.php?jour=1">Jour 1</a>
    |
    <a href="index.php?jour=2">Jour 2</a>
</p>

<?php

if (isset($message)) {

    echo "<p>" . $message . "</p>";

}
else {

    echo "<p>" . $nombreAteliers . " atelier(s) affiché(s)</p>";

    echo "<p>" . $totalPlaces . " place(s) restante(s)</p>";

    foreach ($ateliersAffiches as $atelier) {

        $places = placesRestantes(
            $atelier["capacite"],
            $atelier["inscrits"]
        );

        $statut = statutAtelier($places);

        echo "<h3>" . htmlspecialchars($atelier["titre"]) . "</h3>";

        echo "<p>Jour : " . $atelier["jour"] . "</p>";

        echo "<p>Places restantes : " . $places . "</p>";

        echo "<p>Statut : " . $statut . "</p>";

        echo '<a href="' . BASE_URL . '/ateliers/detail.php?id='
            . $atelier["id"] . '">Voir la fiche</a>';

        echo "<hr>";

    }

  
    $i = 0;
    $atelierTrouve = false;

    while ($i < count($ateliersAffiches) && !$atelierTrouve) {

        $places = placesRestantes(
            $ateliersAffiches[$i]["capacite"],
            $ateliersAffiches[$i]["inscrits"]
        );

        if ($places > 0) {

            echo "<h3>Atelier à découvrir</h3>";

            echo htmlspecialchars($ateliersAffiches[$i]["titre"]);

            $atelierTrouve = true;

        }

        $i++;

    }

    if (!$atelierTrouve) {
        echo "<p>Aucun atelier disponible.</p>";
    }

}

include PROJECT_ROOT . '/fragments/footer.php';

?>
