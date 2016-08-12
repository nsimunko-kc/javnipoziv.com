<?php
$database = $user->getDatabase();

$database->getDataFromDB($user->getConnection(), "SET NAMES 'utf8'");
$database->getDataFromDB($user->getConnection(), "SET CHARACTER_SET 'utf8'");
?>
<div id="table-wrapper" style="margin-top: 120px">
    <div id="table-box">
        <table id="myTable" class="table-style sortable">
            <thead style="top: 120px">
            <tr>
                <th class="header-element col-border col-id">ID</th>
                <th class="header-element col-border col-korisnicko-ime">Korisničko ime</th>
                <th class="header-element col-border col-naziv-ustanove">Naziv ustanove</th>
                <th class="header-element col-border col-email">Email</th>
                <th class="header-element col-border col-vrijedi-do">Vrijedi do</th>
                <th class="header-element col-border col-admin">Admin</th>
                <th class="header-element col-edit">Uredi</th>
            </tr>
            </thead>
            <tbody>
            <?php
			$novi = true;
			if(isset($_GET['showData'])) {
				if($_GET['showData'] == '2')
					$novi = false;
				else 
					$novi = true;
			}
			
			if($novi)
				$sql_string = 'SELECT * FROM javni_poziv_korisnici WHERE vrijedi_do >= CURDATE() ORDER BY vrijedi_do ASC';
			else 
				$sql_string = 'SELECT * FROM javni_poziv_korisnici WHERE vrijedi_do < CURDATE() ORDER BY vrijedi_do ASC';
			
            //$sql_string = 'SELECT * FROM javni_poziv_korisnici ORDER BY vrijedi_do';

            $result = $database->getDataFromDB($user->getConnection(), $sql_string);
            if($result->num_rows > 0)
            {
                while($row = mysqli_fetch_assoc($result))
                {
                    // vrijedi do -> prebaciti iz yyyy-mm-dd u format dd.mm.yyyy.
                    $vrijediDo = substr($row['vrijedi_do'],8,2).".".substr($row['vrijedi_do'],5,2).".".substr($row['vrijedi_do'],0,4);

                    echo '<tr>
                        <td class="col-border col-id">'.$row['id'].'</td>
                        <td class="col-border col-korisnicko-ime">'.$row['korisnicko_ime'].'</td>
                        <td class="col-border col-naziv-ustanove">'.$row['naziv'].'</td>
                        <td class="col-border col-email">'.$row['email'].'</td>
                        <td class="col-border col-vrijedi-do">'.$vrijediDo.'</td>
                        <td class="col-border col-admin">'.($row['admin'] == 1 ? 'Da' : 'Ne').'</td>
                        <td class="col-edit"><button onclick="editUser('.$row['id'].')">Uredi</button></td>
                    </tr>';
                }
            }
            ?>
            </tbody>
        </table>
    </div>
</div>