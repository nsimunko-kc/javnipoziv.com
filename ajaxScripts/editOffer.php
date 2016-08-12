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

        $idPonude = $_POST['id'];

        $adresaPoziva   = stripslashes(mysqli_real_escape_string($conn, $_POST['adresaPoziva']));
        $brojDana       = stripslashes(mysqli_real_escape_string($conn, $_POST['brojDana']));
        $brojPonude     = stripslashes(mysqli_real_escape_string($conn, $_POST['brojPonude']));
        $brojUcenika    = stripslashes(mysqli_real_escape_string($conn, $_POST['brojUcenika']));
        $nazivUstanove  = stripslashes(mysqli_real_escape_string($conn, $_POST['nazivUstanove']));
        $ciljPutovanja  = stripslashes(mysqli_real_escape_string($conn, $_POST['ciljPutovanja']));
        $tipUstanove    = stripslashes(mysqli_real_escape_string($conn, $_POST['tipUstanove']));
        $vrijediDo      = stripslashes(mysqli_real_escape_string($conn, $_POST['vrijediDo']));
        $tipPonude      = stripslashes(mysqli_real_escape_string($conn, $_POST['tipPonude']));
        $idZupanija       = stripslashes(mysqli_real_escape_string($conn, $_POST['idZupanija']));
        $idTipaPonude   = stripslashes(mysqli_real_escape_string($conn, $_POST['idTipaPonude']));
        $idTipaUstanove = stripslashes(mysqli_real_escape_string($conn, $_POST['idTipaUstanove']));


        // MAKE SURE THAT CHARSET IS RIGHT
        $database->insertDataIntoDB($conn, "SET NAMES 'utf8'");
        $database->insertDataIntoDB($conn, "SET CHARACTER_SET 'utf8'");

        // DATUM PREBACITI IZ FORMATA dd.mm.yyyy. U FORMAT yyyy-mm-dd
        $datumVrijediDo = substr($vrijediDo, 6, 4) . "-" . substr($vrijediDo, 3, 2) . "-" . substr($vrijediDo, 0, 2);

        // DATETIME NOW
        $uredivano = date('Y-m-d H:i:s');

        $sql = "UPDATE javni_poziv_ponude SET naziv_ustanove='$nazivUstanove', adresa_poziva='$adresaPoziva', broj_ponude='$brojPonude', broj_dana='$brojDana', broj_ucenika='$brojUcenika', vrijedi_do='$datumVrijediDo', uredivano='$uredivano', cilj_putovanja='$ciljPutovanja', tip_ponude='$tipPonude', id_zupanije=$idZupanija, id_tipa_ponude=$idTipaPonude, id_tipa_ustanove=$idTipaUstanove WHERE id = $idPonude";

        $database->insertDataIntoDB($conn, $sql);

        $database->closeConnection($conn);
    }

}

