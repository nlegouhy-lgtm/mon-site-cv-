
<?php


function placesRestantes($capacite, $inscrits) {
    return max(0, $capacite - $inscrits);
}


function statutAtelier($places) {

    if ($places == 0) {
        return "Complet";
    }
    elseif ($places <= 2) {
        return "Dernières places";
    }
    else {
        return "Disponible";
    }

}


function rechercherAtelier($ateliers, $id) {

    foreach ($ateliers as $atelier) {

        if ($atelier["id"] == $id) {
            return $atelier;
        }

    }

    return null;
}

?>

