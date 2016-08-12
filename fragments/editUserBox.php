
<div id="edit-user-box-wrapper" class="popup-box-wrapper">
    <div id="edit-user-box" class="popup-box" style="margin-top: -30px">
        <div id="edit-user-title" class="popup-title">
            <h3>Uredi korisnika</h3>
            <h3 class="close-btn-edit" id="upper-close-btn">X</h3>
        </div>
        <div id="edit-user-fields">
            <form method="post" action="" name="edit-user-form">
                <table id="edit-user-table"  class="popup-table">
                    <colgroup>
                        <col width="25%">
                        <col width="25%">
                        <col width="20%">
                        <col width="30%">
                    </colgroup>
                    <tbody>
                    <tr>
                        <td colspan="2"><label for="input-korisnicko-ime">Korisničko ime</label></td>
                        <td colspan="2"><label for="input-lozinka">Lozinka</label></td>
                    </tr>
                    <tr>
                        <td colspan="2"><input type="text" name="korisnicko-ime" id="input-korisnicko-ime"></td>
                        <td colspan="2"><input type="text" name="lozinka" id="input-lozinka"></td>
                    </tr>
                    <tr>
                        <td colspan="2"><label for="input-naziv">Naziv</label></td>
                        <td colspan="2"><label for="input-email">Email adresa</label></td>
                    </tr>
                    <tr>
                        <td colspan="2"><input type="text" name="naziv" id="input-naziv"></td>
                        <td colspan="2"><input type="text" name="email" id="input-email"></td>
                    </tr>
                    <tr>
                        <td colspan="2"><label for="input-telefon">Telefon</label></td>
                        <td colspan="2"><label for="input-korisnik-vrijedi-do">Vrijedi do</label></td>
                    </tr>
                    <tr>
                        <td colspan="2"><input type="text" name="telefon" id="input-telefon"></td>
                        <td colspan="2"><input type="text" name="vrijedi-do" id="input-korisnik-vrijedi-do" class="datepicker"></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" id="zupanije-trigger"><label style="text-decoration: underline; font-weight: bold" for="zupanije-trigger"> Županije:</label></td>
                        <td><input type="checkbox" name="admin" id="input-admin"><label for="input-admin" style="font-weight: bold"> Admin</label></td>
                        <td><input type="checkbox" id="ustanove-trigger"><label style="text-decoration: underline; font-weight: bold" for="ustanove-trigger"> Ustanove:</label></td>
                        <td><input type="checkbox" id="ponude-trigger"><label style="text-decoration: underline; font-weight: bold" for="ponude-trigger"> Tipovi ponuda:</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-1" class="zupanije-checkbox" id="input-zupanije-1"><label for="input-zupanije-1"> Zagrebačka</label></td>
                        <td><input type="checkbox" name="zupanija-18" class="zupanije-checkbox" id="input-zupanije-18"><label for="input-zupanije-18"> Požeško-slavonska</label></td>
                        <td><input type="checkbox" name="ustanova-1" class="ustanove-checkbox" id="input-ustanove-1"><label for="input-ustanove-1"> Vrtić</label></td>
                        <td><input type="checkbox" name="ponuda-1" class="ponude-checkbox" id="input-ponude-1"><label for="input-ponude-1"> Poludnevna terenska nastava</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-3" class="zupanije-checkbox" id="input-zupanije-3"><label for="input-zupanije-3"> Grad Zagreb</label></td>
                        <td><input type="checkbox" name="zupanija-19" class="zupanije-checkbox" id="input-zupanije-19"><label for="input-zupanije-19"> Brodsko-posavska</label></td>
                        <td><input type="checkbox" name="ustanova-2" class="ustanove-checkbox" id="input-ustanove-2"><label for="input-ustanove-2"> Osnovna škola</label></td>
                        <td><input type="checkbox" name="ponuda-2" class="ponude-checkbox" id="input-ponude-2"><label for="input-ponude-2"> Poludnevni školski izlet</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-4" class="zupanije-checkbox" id="input-zupanije-4"><label for="input-zupanije-4"> Bjelovarsko-bilogorska</label></td>
                        <td><input type="checkbox" name="zupanija-20" class="zupanije-checkbox" id="input-zupanije-20"><label for="input-zupanije-20"> Zadarska</label></td>
                        <td><input type="checkbox" name="ustanova-3" class="ustanove-checkbox" id="input-ustanove-3"><label for="input-ustanove-3"> Srednja škola</label></td>
                        <td><input type="checkbox" name="ponuda-3" class="ponude-checkbox" id="input-ponude-3"><label for="input-ponude-3"> Jednodnevna terenska nastava</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-9" class="zupanije-checkbox" id="input-zupanije-9"><label for="input-zupanije-9"> Koprivničko-križevačka</label></td>
                        <td><input type="checkbox" name="zupanija-21" class="zupanije-checkbox" id="input-zupanije-21"><label for="input-zupanije-21"> Osječko-baranjska</label></td>
                        <td><input type="checkbox" name="ustanova-4" class="ustanove-checkbox" id="input-ustanove-4"><label for="input-ustanove-4"> Gimnazija</label></td>
                        <td><input type="checkbox" name="ponuda-4" class="ponude-checkbox" id="input-ponude-4"><label for="input-ponude-4"> Jednodnevni školski izlet</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-10" class="zupanije-checkbox" id="input-zupanije-10"><label for="input-zupanije-10"> Varaždinska</label></td>
                        <td><input type="checkbox" name="zupanija-22" class="zupanije-checkbox" id="input-zupanije-22"><label for="input-zupanije-22"> Šibensko-kninska</label></td>
                        <td><input type="checkbox" name="ustanova-5" class="ustanove-checkbox" id="input-ustanove-5"><label for="input-ustanove-5"> Fakultet</label></td>
                        <td><input type="checkbox" name="ponuda-5" class="ponude-checkbox" id="input-ponude-5"><label for="input-ponude-5"> Posjet</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-12" class="zupanije-checkbox" id="input-zupanije-12"><label for="input-zupanije-12"> Krapinsko-zagorska</label></td>
                        <td><input type="checkbox" name="zupanija-23" class="zupanije-checkbox" id="input-zupanije-23"><label for="input-zupanije-23"> Vukovarsko-srijemska</label></td>
                        <td><input type="checkbox" name="ustanova-6" class="ustanove-checkbox" id="input-ustanove-6"><label for="input-ustanove-6"> Ostalo</label></td>
                        <td><input type="checkbox" name="ponuda-6" class="ponude-checkbox" id="input-ponude-6"><label for="input-ponude-6"> Škola u prirodi</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-13" class="zupanije-checkbox" id="input-zupanije-13"><label for="input-zupanije-13"> Sisačko-moslavačka</label></td>
                        <td><input type="checkbox" name="zupanija-25" class="zupanije-checkbox" id="input-zupanije-25"><label for="input-zupanije-25"> Istarska</label></td>
                        <td></td>
                        <td><input type="checkbox" name="ponuda-7" class="ponude-checkbox" id="input-ponude-7"><label for="input-ponude-7"> Višednevna terenska nastava</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-14" class="zupanije-checkbox" id="input-zupanije-14"><label for="input-zupanije-14"> Karlovačka</label></td>
                        <td><input type="checkbox" name="zupanija-26" class="zupanije-checkbox" id="input-zupanije-26"><label for="input-zupanije-26"> Dubrovačko-neretvanska</label></td>
                        <td></td>
                        <td><input type="checkbox" name="ponuda-8" class="ponude-checkbox" id="input-ponude-8"><label for="input-ponude-8"> Školska ekskurzija</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-15" class="zupanije-checkbox" id="input-zupanije-15"><label for="input-zupanije-15"> Primorsko-goranska</label></td>
                        <td><input type="checkbox" name="zupanija-27" class="zupanije-checkbox" id="input-zupanije-27"><label for="input-zupanije-27"> Međimurska</label></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-16" class="zupanije-checkbox" id="input-zupanije-16"><label for="input-zupanije-16"> Ličko-senjska</label></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-17" class="zupanije-checkbox" id="input-zupanije-17"><label for="input-zupanije-17"> Virovitičko-podravska</label></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="zupanija-24" class="zupanije-checkbox" id="input-zupanije-24"><label for="input-zupanije-24"> Splitsko-dalmatinska</label></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td align="right" colspan="4">
                            <input type="button" name="uredi-korisnika" value="Spremi" class="save-btn">
                            <input type="button" name="obrisi-korisnika" value="Obriši" class="delete-btn">
                            <h3 class="close-btn-edit" id="lower-close-btn">Otkaži</h3>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</div>