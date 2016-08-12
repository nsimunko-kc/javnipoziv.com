<?php
require_once('../Database.php');

if( isset($_POST['adresaPoziva'])  && isset($_POST['brojDana']) &&
    isset($_POST['brojPonude'])    && isset($_POST['brojUcenika']) &&
    isset($_POST['nazivUstanove']) && isset($_POST['ciljPutovanja']) &&
    isset($_POST['tipUstanove'])   && isset($_POST['vrijediDo']) &&
    isset($_POST['tipPonude'])     && isset($_POST['idZupanija']))
{
    $database = new Database();

    $conn = $database->connectToDatabase();

    if($database->connectionStatus) {

        $adresaPoziva   = stripslashes(mysqli_real_escape_string($conn, $_POST['adresaPoziva']));
        $brojDana       = stripslashes(mysqli_real_escape_string($conn, $_POST['brojDana']));
        $brojPonude     = stripslashes(mysqli_real_escape_string($conn, $_POST['brojPonude']));
        $brojUcenika    = stripslashes(mysqli_real_escape_string($conn, $_POST['brojUcenika']));
        $nazivUstanove  = stripslashes(mysqli_real_escape_string($conn, $_POST['nazivUstanove']));
        $ciljPutovanja  = stripslashes(mysqli_real_escape_string($conn, $_POST['ciljPutovanja']));
        $tipUstanove    = stripslashes(mysqli_real_escape_string($conn, $_POST['tipUstanove']));
        $vrijediDo      = stripslashes(mysqli_real_escape_string($conn, $_POST['vrijediDo']));
        $tipPonude      = stripslashes(mysqli_real_escape_string($conn, $_POST['tipPonude']));
        $idZupanija     = stripslashes(mysqli_real_escape_string($conn, $_POST['idZupanija']));
        $idTipaPonude   = stripslashes(mysqli_real_escape_string($conn, $_POST['idTipaPonude']));
        $idTipaUstanove = stripslashes(mysqli_real_escape_string($conn, $_POST['idTipaUstanove']));

        // osigurati da se broj ponude break-a
        if(strstr($brojPonude, ' ') == false) {
            if(strstr($brojPonude, '/')) {
                str_replace('/', '/ ', $brojPonude);
            }
            if(strstr($brojPonude, '.')) {
                str_replace('.', '. ', $brojPonude);
            }
            if(strstr($brojPonude, '-')) {
                str_replace('-', ' - ', $brojPonude);
            }
        }

        // MAKE SURE THAT CHARSET IS RIGHT
        $database->insertDataIntoDB($conn, "SET NAMES 'utf8'");
        $database->insertDataIntoDB($conn, "SET CHARACTER_SET 'utf8'");

        // DATUM PREBACITI IZ FORMATA dd.mm.yyyy. U FORMAT yyyy-mm-dd
        $datumVrijediDo = substr($vrijediDo, 6, 4)."-".substr($vrijediDo, 3, 2)."-".substr($vrijediDo, 0, 2);

        // DATETIME NOW
        $dodano = date('Y-m-d H:i:s');

        $arhiva = 0;
        $danas = date('Y-m-d');
        if($vrijediDo < $danas) {
            $arhiva = 1;
        }

        $sql = "INSERT INTO javni_poziv_ponude (naziv_ustanove, adresa_poziva, broj_ponude, broj_dana, broj_ucenika, vrijedi_do, id_markera, arhiva, dodano, uredivano, cilj_putovanja, tip_ponude, id_zupanije, id_tipa_ponude, id_tipa_ustanove) ";
        $sql .= "VALUES ('$nazivUstanove', '$adresaPoziva', '$brojPonude', $brojDana, $brojUcenika, '$datumVrijediDo', 1, $arhiva, '$dodano', '$dodano', '$ciljPutovanja', '$tipPonude', $idZupanija, $idTipaPonude, $idTipaUstanove)";

        $database->insertDataIntoDB($conn, $sql);

        $lastId = mysqli_insert_id($conn);

        $database->closeConnection($conn);

        header('Content-type: application/json');
        echo json_encode(array("lastId" => $lastId));
    }

}

