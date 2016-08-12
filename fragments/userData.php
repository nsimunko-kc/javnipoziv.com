<?php
$database = $user->getDatabase();

$database->getDataFromDB($user->getConnection(), "SET NAMES 'utf8'");
$database->getDataFromDB($user->getConnection(), "SET CHARACTER_SET 'utf8'");

$userSID = $_SESSION['session_id'];

$sql = "SELECT * FROM javni_poziv_korisnici WHERE session_id = '$userSID' LIMIT 1";

$result = $database->getDataFromDB($user->getConnection(), $sql);

$row = mysqli_fetch_assoc($result);

$datum = $row['vrijedi_do'];
$vrijediDo = substr($datum, 8, 2).'.'.substr($datum, 5, 2).'.'.substr($datum, 0, 4).'.';

$promjena = false;
$spremljeno = false;

if(isset($_POST['new-password']) && isset($_POST['rep-password'])) {
    $pass = mysqli_real_escape_string($user->getConnection(), $_POST['new-password']);
    $repass = mysqli_real_escape_string($user->getConnection(), $_POST['rep-password']);

    if($pass == $repass && strlen($pass) > 3) {
        $sql = "UPDATE javni_poziv_korisnici SET lozinka = '".sha1($pass)."' WHERE korisnicko_ime = '".$row['korisnicko_ime']."'";
        $database->insertDataIntoDB($user->getConnection(), $sql);
        $promjena = true;
    }
}

if(isset($_POST['save-data']))
{
    if(isset($_POST['input-naziv']))
        $naziv = mysqli_real_escape_string($user->getConnection(), $_POST['input-naziv']);
    else
        $naziv = "N/A";

    if(isset($_POST['input-korisnicko']))
        $korisnicko = mysqli_real_escape_string($user->getConnection(), $_POST['input-korisnicko']);
    else
        $korisnicko = "N/A";

    if(isset($_POST['input-email']))
        $email = mysqli_real_escape_string($user->getConnection(), $_POST['input-email']);
    else
        $email = "N/A";

    if(isset($_POST['input-telefon']))
        $telefon = mysqli_real_escape_string($user->getConnection(), $_POST['input-telefon']);
    else
        $telefon = "N/A";

    $sql = "UPDATE javni_poziv_korisnici SET korisnicko_ime='$korisnicko', email='$email', telefon='$telefon', naziv='$naziv' WHERE session_id='$userSID'";

    $spremljeno = $database->insertDataIntoDB($user->getConnection(), $sql);
}

?>
<div id="table-wrapper" style="margin-top: 120px">
    <div style="width: 1200px; margin: 0 auto;">
        <form method="post" action="users.php">
            <table id="userDataTable">
                <colgroup>
                    <col width="35%">
                    <col width="65%">
                </colgroup>
                <tbody>
                <tr>
                    <td align="right"><label>Račun vrijedi do:</label></td>
                    <td><p id="userData-vrijediDo"><?php echo $vrijediDo ?></p></td>
                </tr>
                <tr>
                    <td align="right"><label for="userData-naziv">Naziv:</label></td>
                    <td><input type="text" id="userData-naziv" value="<?php echo $row['naziv'] ?>" name="input-naziv"></td>
                </tr>
                <tr>
                    <td align="right"><label for="userData-korisnicko">Korisničko ime:</label></td>
                    <td><input id="userData-korisnicko" type="text" value="<?php echo $row['korisnicko_ime'] ?>" name="input-korisnicko"></td>
                </tr>
                <tr>
                    <td align="right"><label for="userData-email">Email adresa:</label></td>
                    <td><input type="text" id="userData-email" value="<?php echo $row['email'] ?>" name="input-email"></td>
                </tr>
                <tr>
                    <td align="right"><label for="userData-telefon">Broj telefona:</label></td>
                    <td><input type="text" id="userData-telefon" value="<?php echo $row['telefon'] ?>" name="input-telefon"></td>
                </tr>
                <tr>
                    <td colspan="2" align="right">
                        <input type="submit" value="Spremi promjene" name="save-data">
                    </td>
                </tr>
                <?php
                if($spremljeno) {
                    echo '<tr><td colspan="2" align="right">Osobni podaci spremljeni.</td></tr>';
                }
                ?>
                <tr>
                    <td colspan="2"><hr></td>
                </tr>
                <tr>
                    <td align="right"><label for="new-password">Promjeni lozinku:</label></td>
                    <td><input type="password" id="new-password" name="new-password"></td>
                </tr>
                <tr>
                    <td align="right"><label for="repeat-password">Ponovi lozinku:</label></td>
                    <td><input type="password" id="repeat-password" name="rep-password"></td>
                </tr>
                <tr>
                    <td colspan="2" align="right">
                        <input type="submit" value="Promjeni lozinku" name="change-pass">
                    </td>
                </tr>
                <?php
                if($promjena) {
                    echo '<tr><td colspan="2" align="right">Lozinka promjenjena.</td></tr>';
                }
                ?>
                </tbody>
            </table>
        </form>
    </div>
</div>