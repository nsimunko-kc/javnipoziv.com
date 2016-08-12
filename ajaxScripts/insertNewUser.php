<?php
require_once('../Database.php');

if( isset($_POST['korisnickoIme']) && isset($_POST['lozinka']) &&
    isset($_POST['naziv'])         && isset($_POST['email']) &&
    isset($_POST['telefon'])       && isset($_POST['vrijediDo']) &&
    isset($_POST['admin'])         && isset($_POST['zupanije']) &&
    isset($_POST['ustanove'])      && isset($_POST['ponude']))
{
    $database = new Database();

    $conn = $database->connectToDatabase();

    if($database->connectionStatus) {

        $korisnickoIme = stripslashes(mysqli_real_escape_string($conn, $_POST['korisnickoIme']));
        $lozinka = stripslashes(mysqli_real_escape_string($conn, $_POST['lozinka']));
        $naziv = stripslashes(mysqli_real_escape_string($conn, $_POST['naziv']));
        $email = stripslashes(mysqli_real_escape_string($conn, $_POST['email']));
        $telefon = stripslashes(mysqli_real_escape_string($conn, $_POST['telefon']));
        $vrijediDo = stripslashes(mysqli_real_escape_string($conn, $_POST['vrijediDo']));
        $admin = stripslashes(mysqli_real_escape_string($conn, $_POST['admin']));
        $zupanije = stripslashes(mysqli_real_escape_string($conn, $_POST['zupanije']));
        $ustanove = stripslashes(mysqli_real_escape_string($conn, $_POST['ustanove']));
        $ponude = stripslashes(mysqli_real_escape_string($conn, $_POST['ponude']));

        // MAKE SURE THAT CHARSET IS RIGHT
        $database->insertDataIntoDB($conn, "SET NAMES 'utf8'");
        $database->insertDataIntoDB($conn, "SET CHARACTER_SET 'utf8'");

        // DATUM PREBACITI IZ FORMATA dd.mm.yyyy. U FORMAT yyyy-mm-dd
        $datumVrijediDo = substr($vrijediDo, 6, 4) . "-" . substr($vrijediDo, 3, 2) . "-" . substr($vrijediDo, 0, 2);

        $userSID = sha1($korisnickoIme . ', ' . $naziv . ', ' . $email);
        $lozinka = sha1($lozinka);

        $prava_ustanova = implode(',', json_decode($ustanove));
        $prava_zupanija = implode(',', json_decode($zupanije));
        $prava_ponuda   = implode(',', json_decode($ponude));

        $sql = "INSERT INTO javni_poziv_korisnici (korisnicko_ime, lozinka, email, naziv, admin, telefon, vrijedi_do, session_id, id_tipa_ustanove, id_tipova_ponuda, id_zupanija) VALUES ";
        $sql .= "('$korisnickoIme', '$lozinka', '$email', '$naziv', '$admin', '$telefon', '$datumVrijediDo', '$userSID', '$prava_ustanova', '$prava_ponuda', '$prava_zupanija')";

        $database->insertDataIntoDB($conn, $sql);

        $lastId = mysqli_insert_id($conn);

        $database->createUserTable($conn, "$lastId");

        $database->closeConnection($conn);

        header('Content-type: application/json');
        echo json_encode(array("lastId" => $lastId));
    }
}