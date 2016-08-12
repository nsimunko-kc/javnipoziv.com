<?php
$database = $user->getDatabase();

$database->getDataFromDB($user->getConnection(), "SET NAMES 'utf8'");
$database->getDataFromDB($user->getConnection(), "SET CHARACTER_SET 'utf8'");
?>
<div id="edit-offer-box-wrapper" class="popup-box-wrapper">
    <div id="edit-offer-box" class="popup-box">
        <div id="edit-offer-title" class="popup-title">
            <h3>Uredi ponudu</h3>
            <h3 class="close-btn-edit" id="upper-close-btn">X</h3>
        </div>
        <div id="edit-offer-fields">
            <form method="post" action="" name="edit-offer-form">
                <table id="edit-offer-table" class="popup-table">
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
                        <td><input type="text" name="adresa-poziva" class="input-adresa-poziva"></td>
                        <td><input type="text" name="broj-dana" class="input-broj-dana"></td>
                    </tr>
                    <tr>
                        <td><label for="input-broj-ponude">Broj ponude</label></td>
                        <td><label for="input-broj-ucenika">Broj učenika</label></td>
                    </tr>
                    <tr>
                        <td><input type="text" name="broj-ponude" class="input-broj-ponude"></td>
                        <td><input type="text" name="broj-ucenika" class="input-broj-ucenika"></td>
                    </tr>
                    <tr>
                        <td><label for="input-naziv-ustanove">Naziv ustanove</label></td>
                        <td><label for="input-cilj-putovanja">Krajnji cilj putovanja</label></td>
                    </tr>
                    <tr>
                        <td><input type="text" name="naziv-ustanove" class="input-naziv-ustanove"></td>
                        <td><input type="text" name="cilj-putovanja" class="input-cilj-putovanja"></td>
                    </tr>
                    <tr>
                        <td><label for="select-tip-ustanove">Tip ustanove</label></td>
                        <td><label for="input-vrijedi-do">Vrijedi do</label></td>
                    </tr>
                    <tr>
                        <td>
                            <select name="tip-ustanove" class="select-tip-ustanove">
                                <?php
                                $result = $database->getDataFromDB($user->getConnection(), "SELECT * FROM javni_poziv_tipovi_ustanova;");
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="'.$row['id'].'">'.$row['naziv'].'</option>';
                                }
                                ?>
                            </select>
                        </td>
                        <td><input type="text" class="datepicker input-vrijedi-do" name="vrijedi-do"></td>
                    </tr>
                    <tr>
                        <td><label for="select-tip-ponude">Tip putovanja</label></td>
                        <td><label for="select-zupanija">Županija</label></td>
                    </tr>
                    <tr>
                        <td>
                            <select name="tip-putovanja" class="select-tip-ponude">
                                <?php
                                $result = $database->getDataFromDB($user->getConnection(), "SELECT * FROM javni_poziv_tipovi_ponuda;");
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="'.$row['id'].'">'.$row['naziv'].'</option>';
                                }
                                ?>
                            </select>
                        </td>
                        <td>
                            <select name="zupanija" class="select-zupanija">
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
                            <input type="button" name="uredi-ponudu" value="Spremi" class="save-btn" id="save-btn">
                            <input type="button" name="obrisi-ponudu" value="Obriši" class="delete-btn" id="delete-btn">
                            <h3 class="close-btn-edit" id="lower-close-btn">Otkaži</h3>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</div>