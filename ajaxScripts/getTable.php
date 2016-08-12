<?php

require_once('../Database.php');
header('Content-type: application/json');


if(isset($_GET['marker_id']) && isset($_GET['user_id']) && isset($_GET['archive'])) {
	
	$database = new Database();

    $conn = $database->connectToDatabase();

	$markerID = $_GET['marker_id'];
	$userID   = $_GET['user_id'];
	$archive  = $_GET['archive'];
	
    if($database->connectionStatus) {
		
		// MAKE SURE THAT CHARSET IS RIGHT
        $database->insertDataIntoDB($conn, "SET NAMES 'utf8'");
        $database->insertDataIntoDB($conn, "SET CHARACTER_SET 'utf8'");

        $sql = "SELECT * FROM javni_poziv_ponude ";
		$sql .= "WHERE javni_poziv_ponude.id IN ";
		$sql .= "(SELECT jp_korisnik_$userID.id_ponude FROM jp_korisnik_$userID ";
		$sql .= "WHERE jp_korisnik_$userID.id_markera = $markerID) ";
		
		if($archive == "1")
			$sql .= "AND javni_poziv_ponude.vrijedi_do >= CURDATE(); ";
		if($archive == "2")
			$sql .= "AND javni_poziv_ponude.vrijedi_do < CURDATE(); ";

        $result = $database->getDataFromDB($conn, $sql);
		
		if($result->num_rows > 0) {
			
			$ponude = array();
			
			while($row = mysqli_fetch_assoc($result)) {
				
				$id_ponude			= $row['id'];
				$naziv_ustanove     = $row['naziv_ustanove'];
				$adresa_poziva      = $row['adresa_poziva'];
				$broj_ponude        = $row['broj_ponude'];
				$broj_dana          = $row['broj_dana'];
				$broj_ucenika       = $row['broj_ucenika'];
				$vrijedi_do         = $row['vrijedi_do']; // dolazi u formatu yyyy-mm-dd
				$id_markera         = $markerID;
				$cilj_putovanja     = $row['cilj_putovanja'];
				$tip_ponude         = $row['tip_ponude'];
				$id_zupanije        = $row['id_zupanije'];
				$id_tipa_ustanove   = $row['id_tipa_ustanove'];

				$datumVrijediDo = substr($vrijedi_do, 8, 2).'.'.substr($vrijedi_do, 5, 2).'.'.substr($vrijedi_do, 0, 4);
				
				$result2 = $database->getDataFromDB($conn, "SELECT * FROM javni_poziv_tipovi_ponuda WHERE naziv = '$tip_ponude' LIMIT 1");
				$row2 = mysqli_fetch_assoc($result2);
				$id_tipa_ponude = $row2['id'];
				
				$ponuda = array("success" => 1,
                            "id"=>"$id_ponude",
                            "naziv_ustanove" => "$naziv_ustanove",
                            "adresa_poziva" => "$adresa_poziva",
                            "broj_ponude" => "$broj_ponude",
                            "broj_dana" => $broj_dana,
                            "broj_ucenika" => $broj_ucenika,
                            "vrijedi_do" => "$datumVrijediDo",
                            "id_markera" => $id_markera,
                            "cilj_putovanja" => "$cilj_putovanja",
                            "tip_ponude" => "$tip_ponude",
                            "id_tipa_ponude" => $id_tipa_ponude,
                            "id_tipa_ustanove" => $id_tipa_ustanove,
                            "id_zupanije" => $id_zupanije);
							
				
				$ponude[] = $ponuda;
				
			}
			echo json_encode($ponude);
			
		} else {
            echo json_encode(array("success" => 0, "error" => "Nema ponude u bazi"));
        }
		
		$database->closeConnection($conn);
		
	} else {
		echo json_encode(array("success" => 0, "error" => "Problem u spajanju s bazom"));
	}
} else {
	echo json_encode(array("success" => 0, "error" => "Neispravan GET poziv"));
}

?>