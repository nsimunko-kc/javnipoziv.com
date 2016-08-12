<?php
$database = $user->getDatabase();

$database->getDataFromDB($user->getConnection(), "SET NAMES 'utf8'");
$database->getDataFromDB($user->getConnection(), "SET CHARACTER_SET 'utf8'");

?>
<div id="new-offer-box-wrapper" class="popup-box-wrapper">
    <div id="new-offer-box" class="popup-box">
        <div id="new-offer-title" class="popup-title">
            <h3>Dodaj novu ponudu</h3>
            <h3 class="close-btn-new" id="upper-close-btn">X</h3>
        </div>
        <div id="new-offer-fields">
            <form method="post" action="" name="new-offer-form">
                <table id="new-offer-table"  class="popup-table">
                    <colgroup>
                        <col width="50%">
                        <col width="50%">
                    </colgroup>
                    <tbody>
                    <tr>
                        <td><label for="input-adresa-poziva">Adresa poziva</label></td>
                        <td><label for="input-broj-dana">Broj dana</label></td>
                    </tr>
                    <tr>
                        <td><input type="text" name="adresa-poziva" id="input-adresa-poziva"></td>
                        <td><input type="text" name="broj-dana" id="input-broj-dana" value="1"></td>
                    </tr>
                    <tr>
                        <td><label for="input-broj-ponude">Broj ponude</label></td>
                        <td><label for="input-broj-ucenika">Broj učenika</label></td>
                    </tr>
                    <tr>
                        <td><input type="text" name="broj-ponude" id="input-broj-ponude"></td>
                        <td><input type="text" name="broj-ucenika" id="input-broj-ucenika"></td>
                    </tr>
                    <tr>
                        <td><label for="input-naziv-ustanove">Naziv ustanove</label></td>
                        <td><label for="input-cilj-putovanja">Krajnji cilj putovanja</label></td>
                    </tr>
                    <tr>
                        <td><input type="text" name="naziv-ustanove" id="input-naziv-ustanove"></td>
                        <td><input type="text" name="cilj-putovanja" id="input-cilj-putovanja"></td>
                    </tr>
                    <tr>
                        <td><label for="select-tip-ustanove">Tip ustanove</label></td>
                        <td><label for="input-vrijedi-do">Vrijedi do</label></td>
                    </tr>
                    <tr>
                        <td>
                            <select name="tip-ustanove" id="select-tip-ustanove">
                                <?php
                                $result = $database->getDataFromDB($user->getConnection(), "SELECT * FROM javni_poziv_tipovi_ustanova;");
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="'.$row['id'].'">'.$row['naziv'].'</option>';
                                }
                                ?>
                            </select>
                        </td>
                        <td><input type="text" class="datepicker" name="vrijedi-do" id="input-vrijedi-do"></td>
                    </tr>
                    <tr>
                        <td><label for="select-tip-ponude">Tip putovanja</label></td>
                        <td><label for="select-zupanija">Županija</label></td>
                    </tr>
                    <tr>
                        <td>
                            <select name="tip-putovanja" id="select-tip-ponude">
                                <?php
                                $result = $database->getDataFromDB($user->getConnection(), "SELECT * FROM javni_poziv_tipovi_ponuda;");
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="'.$row['id'].'">'.$row['naziv'].'</option>';
                                }
                                ?>
                            </select>
                        </td>
                        <td>
                            <select name="zupanija" id="select-zupanija">
                                <?php
                                $result = $database->getDataFromDB($user->getConnection(), "SELECT * FROM javni_poziv_zupanije;");
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="'.$row['id'].'">'.$row['naziv'].'</option>';
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td align="right" colspan="2">
                            <input type="button" name="ubaci-ponudu" value="Spremi" class="submit-btn">
                            <h3 class="close-btn-new" id="lower-close-btn">Otkaži</h3>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</div>