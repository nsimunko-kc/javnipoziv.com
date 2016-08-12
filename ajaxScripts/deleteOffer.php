<?php
require_once('../Database.php');

if(isset($_POST['id'])) {

    $database = new Database();

    $conn = $database->connectToDatabase();

    if($database->connectionStatus) {

        $id = $_POST['id'];

        $sql = "DELETE FROM javni_poziv_ponude WHERE id = $id";

        $database->insertDataIntoDB($conn, $sql);

        $database->closeConnection($conn);
    }
}