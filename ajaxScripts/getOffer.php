<?php
// PODATKE PREBACITI U json OBJEKT ( json_encode() )

require_once('../Database.php');
header('Content-type: application/json');

if(isset($_GET['id'])) {

    $database = new Database();

    $conn = $database->connectToDatabase();

    if($database->connectionStatus) {

        $id = $_GET['id'];

        // MAKE SURE THAT CHARSET IS RIGHT
        $database->insertDataIntoDB($conn, "SET NAMES 'utf8'");
        $database->insertDataIntoDB($conn, "SET CHARACTER_SET 'utf8'");

        $sql = "SELECT * FROM javni_poziv_ponude WHERE id = $id LIMIT 1";

        $result = $database->getDataFromDB($conn, $sql);

        if($result->num_rows > 0) {

            // ponuda dohvacena, prebaci u json object
            $row = mysqli_fetch_assoc($result);

            $naziv_ustanove     = $row['naziv_ustanove'];
            $adresa_poziva      = $row['adresa_poziva'];
            $broj_ponude        = $row['broj_ponude'];
            $broj_dana          = $row['broj_dana'];
            $broj_ucenika       = $row['broj_ucenika'];
            $vrijedi_do         = $row['vrijedi_do']; // dolazi u formatu yyyy-mm-dd
            $id_markera         = $row['id_markera'];
            $cilj_putovanja     = $row['cilj_putovanja'];
            $tip_ponude         = $row['tip_ponude'];
            $id_zupanije        = $row['id_zupanije'];
            $id_tipa_ustanove   = $row['id_tipa_ustanove'];

            $datumVrijediDo = substr($vrijedi_do, 8, 2).'.'.substr($vrijedi_do, 5, 2).'.'.substr($vrijedi_do, 0, 4).'.';


            $result = $database->getDataFromDB($conn, "SELECT * FROM javni_poziv_tipovi_ponuda WHERE naziv = '$tip_ponude' LIMIT 1");
            $row = mysqli_fetch_assoc($result);
            $id_tipa_ponude = $row['id'];

            $ponuda = array("success" => 1,
                            "id"=>"$id",
                            "naziv_ustanove" => "$naziv_ustanove",
                            "adresa_poziva" => "$adresa_poziva",
                            "broj_ponude" => "$broj_ponude",
                            "broj_dana" => $broj_dana,
                            "broj_ucenika" => $broj_ucenika,
                            "vrijedi_do" => "$datumVrijediDo",
                            "id_markera" => $id_markera,
                            "cilj_putovanja" => "$cilj_putovanja",
                            "tip_ponude" => "$tip_ponude",
                            "id_tipa_ponude" => $id_tipa_ponude,
                            "id_tipa_ustanove" => $id_tipa_ustanove,
                            "id_zupanije" => $id_zupanije);

            echo json_encode($ponuda);
        } else {
            echo json_encode(array("success" => 0, "error" => "Nema ponude u bazi"));
        }

        $database->closeConnection($conn);
    } else {
        echo json_encode(array("success" => 0, "error" => "Problem u spajanju s bazom"));
    }

} else {
    echo json_encode(array("success" => 0, "error" => "Neispravan GET poziv"));
}