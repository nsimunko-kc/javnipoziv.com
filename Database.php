<?php
class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "root";
    private $dbName = 'marbis_baza';

    public $connectionStatus = false;

    public function connectToDatabase() {

        $conn = new mysqli($this->host, $this->username, $this->password, $this->dbName);

        if($conn->connect_error) {
            $this->connectionStatus = false;
        } else {
            $this->connectionStatus = true;
        }

        return $conn;
    }

    public function closeConnection($conn) {
        $conn->close();
    }

    public function getDataFromDB($conn, $sql_string) {
        return $conn->query($sql_string);
    }

    public function insertDataIntoDB($conn, $sql_string) {

        if($conn->query($sql_string) === TRUE) {
            return true;
        } else {
            return false;
        }
    }

    public function createUserTable($conn, $user_id) {

        $sql = "CREATE TABLE IF NOT EXISTS jp_korisnik_$user_id (id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY UNIQUE, id_ponude INT(11) NOT NULL UNIQUE, id_markera INT(11) NOT NULL, vrijedi_do DATE NOT NULL) CHARACTER SET utf8 COLLATE utf8_general_ci";

        if($conn->query($sql) === TRUE) {
            return true;
        } else {
            return false;
        }
    }
}