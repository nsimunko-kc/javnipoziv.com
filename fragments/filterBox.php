<?php
$database = $user->getDatabase();

$database->getDataFromDB($user->getConnection(), "SET NAMES 'utf8'");
$database->getDataFromDB($user->getConnection(), "SET CHARACTER_SET 'utf8'");

$sql_zupanije = "SELECT * FROM javni_poziv_zupanije";
$sql_ustanove = "SELECT * FROM javni_poziv_tipovi_ustanova";
$sql_ponude   = "SELECT * FROM javni_poziv_tipovi_ponuda";

$zupanije = $database->getDataFromDB($user->getConnection(), $sql_zupanije);
$ustanove = $database->getDataFromDB($user->getConnection(), $sql_ustanove);
$ponude   = $database->getDataFromDB($user->getConnection(), $sql_ponude);

$id_ustanova = $user->ustanovePrava;
$id_zupanija = $user->zupanijePrava;
$id_ponuda   = $user->tipoviPonudaPrava;
?>
<div id="filter-wrapper">
    <div id="filter-box">
        <select id="filter-zupanija" onchange="filterPonuda()">
            <option value="0">Odaberite županiju...</option>
            <?php
            while($zupanija = mysqli_fetch_assoc($zupanije)) {
                if(in_array($zupanija['id'], $id_zupanija)) {
                    echo '<option value="'.$zupanija['id'].'">'.$zupanija['naziv'].'</option>';
                }
            }
            ?>
        </select>
        <select id="filter-ustanova" onchange="filterPonuda()">
            <option value="0">Odaberite tip ustanove...</option>
            <?php
            while($ustanova = mysqli_fetch_assoc($ustanove)) {
                if(in_array($ustanova['id'], $id_ustanova)) {
                    echo '<option value="'.$ustanova['id'].'">'.$ustanova['naziv'].'</option>';
                }
            }
            ?>
        </select>
        <select id="filter-ponuda" onchange="filterPonuda()">
            <option value="0">Odaberite tip ponude...</option>
            <?php
            while($ponuda = mysqli_fetch_assoc($ponude)) {
                if(in_array($ponuda['id'], $id_ponuda)) {
                    echo '<option value="'.$ponuda['id'].'">'.$ponuda['naziv'].'</option>';
                }
            }
            ?>
        </select>
		<?php 
		$today = date('Y-m-d');
		$licensedUntil = date('Y-m-d', strtotime($user->vrijediDo));
		$red = false;
		if($today < $licensedUntil && date_diff(date_create($today), date_create($licensedUntil))->format('%d') <= 5) {
			$red = true;
		}
		?>
		<em style="float: right;<?php if($red)echo'color:red;font-weight:bold;'; ?>">Prava vrijede do: <?php echo substr($user->vrijediDo,8,2).'.'.substr($user->vrijediDo,5,2).'.'.substr($user->vrijediDo,0,4).'.'; ?></em>
    </div>
</div>