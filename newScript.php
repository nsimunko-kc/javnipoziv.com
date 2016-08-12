<?php 
require_once('Database.php');

$database = new Database();

$conn = $database->connectToDatabase();

if(!$database->connectionStatus) 
{
	die('Error connecting to DB!');
}

$database->getDataFromDB($conn, "SET NAMES 'utf8'");
$database->getDataFromDB($conn, "SET CHARACTER_SET 'utf8'");

$sql = 'UPDATE javni_poziv_korisnici SET vrijedi_do = "2015-04-14" WHERE admin = 0';

$result = $database->getDataFromDB($conn, $sql);

echo $result;

