<?php
require_once('Database.php');

class User {
    private $connection = false;
    private $session_id = '';
    private $database = null;

    public $id = '';
    public $korisnickoIme = '';
    public $lozinka = '';
    public $naziv = '';
    public $email = '';
    public $admin = 0;
    public $telefon = '';
    public $vrijediDo = '';
    public $id_ustanove = '';
    public $id_tipova_ponuda = '';
    public $id_zupanija = '';

    public $ustanovePrava;
    public $tipoviPonudaPrava;
    public $zupanijePrava;

    public function __construct() {
        $this->database = new Database();
        $this->connection = $this->database->connectToDatabase();
    }

    public function isConnectedToDB() {
        return $this->database->connectionStatus;
    }

    public function closeConnection() {
        $this->database->closeConnection($this->connection);
    }

    public function getDatabase() {
        return $this->database;
    }

    public function getConnection() {
        return $this->connection;
    }

    public function userLogin($korisnickoIme, $lozinka) {

        $this->database->getDataFromDB($this->connection, "SET NAMES 'utf8'");
        $this->database->getDataFromDB($this->connection, "SET CHARACTER_SET 'utf8'");

        $sql = "SELECT * FROM javni_poziv_korisnici WHERE korisnicko_ime = '$korisnickoIme' AND lozinka = '$lozinka' LIMIT 1";

        $result = $this->database->getDataFromDB($this->connection, $sql);

        if($result->num_rows == 1) {
            $row = mysqli_fetch_assoc($result);

            $this->id = $row['id'];
            $this->korisnickoIme = $row['korisnicko_ime'];
            $this->lozinka = $row['lozinka'];
            $this->email = $row['email'];
            $this->naziv = $row['naziv'];
            $this->admin = $row['admin'];
            $this->telefon = $row['telefon'];
            $this->vrijediDo = $row['vrijedi_do'];
            $this->session_id = $row['session_id'];
            $this->id_ustanove = $row['id_tipa_ustanove'];
            $this->id_tipova_ponuda = $row['id_tipova_ponuda'];
            $this->id_zupanija = $row['id_zupanija'];

            $this->ustanovePrava = explode(",", $this->id_ustanove);
            $this->tipoviPonudaPrava = explode(",", $this->id_tipova_ponuda);
            $this->zupanijePrava = explode(",", $this->id_zupanija);

            $sqlForLogData = "INSERT INTO javni_poziv_login_data (user_id, user_ip_addr, logged_in, logged_out) VALUES ($this->id, '".$_SERVER['REMOTE_ADDR']."', NOW(), NOW())";

            $this->database->getDataFromDB($this->connection, $sqlForLogData);

            return $this->session_id;
        } else {
            return '';
        }
    }

    public function userLoginWithSessionId($sessionId) {
        $sql = "SELECT * FROM javni_poziv_korisnici WHERE session_id = '$sessionId';";

        $result = $this->database->getDataFromDB($this->connection, $sql);

        $row = mysqli_fetch_assoc($result);

        $this->id = $row['id'];
        $this->korisnickoIme = $row['korisnicko_ime'];
        $this->lozinka = $row['lozinka'];
        $this->email = $row['email'];
        $this->naziv = $row['naziv'];
        $this->admin = $row['admin'];
        $this->telefon = $row['telefon'];
        $this->vrijediDo = $row['vrijedi_do'];
        $this->session_id = $row['session_id'];
        $this->id_ustanove = $row['id_tipa_ustanove'];
        $this->id_tipova_ponuda = $row['id_tipova_ponuda'];
        $this->id_zupanija = $row['id_zupanija'];

        $this->ustanovePrava = explode(",", $this->id_ustanove);
        $this->tipoviPonudaPrava = explode(",", $this->id_tipova_ponuda);
        $this->zupanijePrava = explode(",", $this->id_zupanija);

        return $this->session_id;

    }

}