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

        $sql = "SELECT * FROM javni_poziv_korisnici WHERE id = $id LIMIT 1";

        $result = $database->getDataFromDB($conn, $sql);

        if($result->num_rows > 0) {

            // korisnik dohvacen, prebaci u json object
            $row = mysqli_fetch_assoc($result);

            $korisnickoIme = $row['korisnicko_ime'];
            $email         = $row['email'];
            $naziv         = $row['naziv'];
            $admin         = $row['admin'];
            $telefon       = $row['telefon'];
            $datum         = $row['vrijedi_do']; // dolazi u formatu yyyy-mm-dd
            $ustanove      = $row['id_tipa_ustanove'];
            $ponude        = $row['id_tipova_ponuda'];
            $zupanije      = $row['id_zupanija'];

            $vrijediDo = substr($datum, 8, 2).'.'.substr($datum, 5, 2).'.'.substr($datum, 0, 4).'.';

            $korisnik = array(
                "success" => 1,
                "id" => "$id",
                "korisnickoIme" => "$korisnickoIme",
                "email" => "$email",
                "naziv" => "$naziv",
                "admin" => "$admin",
                "telefon" => "$telefon",
                "vrijediDo" => "$vrijediDo",
                "ustanove" => array(explode(",", $ustanove)),
                "ponude" => array(explode(",", $ponude)),
                "zupanije" => array(explode(",", $zupanije))
            );

            echo json_encode($korisnik);
        } else {
            echo json_encode(array("success" => 0, "error" => "Nema korisnika u bazi"));
        }

        $database->closeConnection($conn);
    } else {
        echo json_encode(array("success" => 0, "error" => "Problem u spajanju s bazom"));
    }
} else {
    echo json_encode(array("success" => 0, "error" => "Neispravan GET poziv"));
}