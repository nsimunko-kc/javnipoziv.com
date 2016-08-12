<?php
require_once('../Database.php');

if(isset($_POST['id'])) {

    $database = new Database();

    $conn = $database->connectToDatabase();

    if($database->connectionStatus) {

        $id = $_POST['id'];

        $sql = "DELETE FROM javni_poziv_korisnici WHERE id = $id";

        $database->insertDataIntoDB($conn, $sql);

        $sql = "DROP TABLE jp_korisnik_$id";

        $database->closeConnection($conn);
    }
}