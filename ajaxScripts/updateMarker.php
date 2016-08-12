<?php
require_once('../Database.php');

if(isset($_POST['idMarkera']) && isset($_POST['idPonude']) && isset($_POST['userID'])) {

    $database = new Database();

    $conn = $database->connectToDatabase();

    if($database->connectionStatus) {

        $idMarkera = $_POST['idMarkera'];
        $idPonude = $_POST['idPonude'];
        $userID = $_POST['userID'];

        // MAKE SURE THAT CHARSET IS RIGHT
        $database->insertDataIntoDB($conn, "SET NAMES 'utf8'");
        $database->insertDataIntoDB($conn, "SET CHARACTER_SET 'utf8'");

        $sql = "UPDATE jp_korisnik_$userID SET id_markera = $idMarkera WHERE id_ponude = $idPonude";

        $database->insertDataIntoDB($conn, $sql);
    }

    $database->closeConnection($conn);
}