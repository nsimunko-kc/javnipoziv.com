<?php
$database = $user->getDatabase();
$conn = $user->getConnection();

$userID = $user->id;

$database->getDataFromDB($user->getConnection(), "SET NAMES 'utf8'");
$database->getDataFromDB($user->getConnection(), "SET CHARACTER_SET 'utf8'");

$sql = 'SELECT * FROM javni_poziv_ponude WHERE id_tipa_ponude IN ('.join(',', $user->tipoviPonudaPrava).') AND id_tipa_ustanove IN ('. join(',', $user->ustanovePrava) .') AND id_zupanije IN ('. join(',', $user->zupanijePrava) .') AND id > (IFNULL((SELECT MAX(id_ponude) FROM jp_korisnik_'.$userID.'), 0)) ORDER BY vrijedi_do';

$result = $database->getDataFromDB($user->getConnection(), $sql);

if($result->num_rows > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $sql = "INSERT INTO jp_korisnik_$userID (id_ponude, id_markera, vrijedi_do) VALUES (".$row['id'].", 1, '".$row['vrijedi_do']."')";
        $database->insertDataIntoDB($conn, $sql);
    }
}

?>
<div id="table-wrapper">
    <div id="table-box">
        <table id="myTable" class="table-style sortable">
            <thead>
                <tr>
                    <th class="header-element col-border col-redni-broj">Redni br.</th>
                    <th class="header-element col-border col-broj-ponude">Broj ponude</th>
                    <th class="header-element col-border col-ustanova">Naziv ustanove</th>
                    <th class="header-element col-border col-cilj-putovanja">Cilj putovanja</th>
                    <th class="header-element col-border col-broj-dana">Broj dana</th>
                    <th class="header-element col-border col-tip">Tip</th>
                    <th class="header-element col-border col-broj-ucenika">Broj učenika</th>
                    <th class="header-element col-border col-vrijedi-do">Vrijedi do</th>
                    <th class="header-element col-border col-marker">Marker</th>
                    <th class="header-element col-edit">Uredi</th>
                </tr>
            </thead>
            <tbody>
                <?php
				
                if(isset($_GET['showData']) && ($_GET['showData'] == '2') ) {
                    // arhiva
					$sql = "SELECT * FROM javni_poziv_ponude ";
					$sql .= "WHERE javni_poziv_ponude.id IN ";
					$sql .= "(SELECT jp_korisnik_$userID.id_ponude FROM jp_korisnik_$userID "; 
					$sql .= "WHERE jp_korisnik_$userID.id_markera = 1) ";
					$sql .= "AND javni_poziv_ponude.vrijedi_do < CURDATE() ORDER BY javni_poziv_ponude.vrijedi_do; ";                
				} else {
                    // ne arhiva
                    $sql = "SELECT * FROM javni_poziv_ponude ";
					$sql .= "WHERE javni_poziv_ponude.id IN ";
					$sql .= "(SELECT jp_korisnik_$userID.id_ponude FROM jp_korisnik_$userID ";
					$sql .= "WHERE jp_korisnik_$userID.id_markera = 1) ";
					$sql .= "AND javni_poziv_ponude.vrijedi_do >= CURDATE() ORDER BY javni_poziv_ponude.vrijedi_do; ";
                }

                $result = $database->getDataFromDB($conn, $sql);

                if($result->num_rows > 0)
                {
                    $i = 1;

                    while($ponuda = mysqli_fetch_assoc($result))
                    {
                        $sql_string = "SELECT id_markera FROM jp_korisnik_$userID WHERE id_ponude = ".$ponuda['id'];
                        $rezultat = $database->getDataFromDB($conn, $sql_string);
                        $r = mysqli_fetch_assoc($rezultat);

                        // vrijedi do -> prebaciti iz yyyy-mm-dd u format dd.mm.yyyy
                        $vrijediDo = substr($ponuda['vrijedi_do'],8,2).".".substr($ponuda['vrijedi_do'],5,2).".".substr($ponuda['vrijedi_do'],0,4);

                        echo '<tr data-zupanija="'.$ponuda['id_zupanije'].'" data-tipustanove="'.$ponuda['id_tipa_ustanove'].'" data-tipponude="'.$ponuda['id_tipa_ponude'].'">
                                <td class="col-border col-redni-broj">'.$i.'</td>
                                <td class="col-border col-broj-ponude">'.$ponuda['broj_ponude'].'</td>
                                <td class="col-border col-ustanova">'.$ponuda['naziv_ustanove'].'</td>
                                <td class="col-border col-cilj-putovanja"><a href="'.$ponuda['adresa_poziva'].'" target="_blank">'.$ponuda['cilj_putovanja'].'</a></td>
                                <td class="col-border col-broj-dana">'.$ponuda['broj_dana'].'</td>
                                <td class="col-border col-tip">'.$ponuda['tip_ponude'].'</td>
                                <td class="col-border col-broj-ucenika">'.$ponuda['broj_ucenika'].'</td>
                                <td class="col-border col-vrijedi-do">'.$vrijediDo.'</td>
                                <td class="col-border col-marker">
                                    <select onchange="updateRowMarker(this.value, '.$ponuda['id'].', '.$userID.')" id="'.$ponuda['id'].'">';
                        echo '<option value="1" '; echo ($r['id_markera']==1 ? 'selected>Novi poziv</option>':'>Novi poziv</option>');
                        echo '<option value="2" '; echo ($r['id_markera']==2 ? 'selected>Pregledan poziv</option>':'>Pregledan poziv</option>');
                        echo '<option value="3" '; echo ($r['id_markera']==3 ? 'selected>Za slanje ponuda</option>':'>Za slanje ponuda</option>');
                        echo '<option value="4" '; echo ($r['id_markera']==4 ? 'selected>Ponuda poslana</option>':'>Ponuda poslana</option>');
                        echo '<option value="5" '; echo ($r['id_markera']==5 ? 'selected>Ponuda potvrđena</option>':'>Ponuda potvrđena</option>');
                        echo '<option value="6" '; echo ($r['id_markera']==6 ? 'selected>Ponuda odbijena</option>':'>Ponuda odbijena</option>');
                        echo '</select></td>
                                <td class="col-edit">'.($user->admin == 1 ? '<button onclick="editOffer('.$ponuda['id'].')">Uredi</button>' : '').'</td>
                                </tr>';
                        $i++;
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>