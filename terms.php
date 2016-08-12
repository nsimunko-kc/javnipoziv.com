<?php
session_start();
require_once('User.php');

$user = new User();

if(isset($_POST['login']) && isset($_POST['username']) && isset($_POST['password'])) {
    $korisnickoIme = mysql_real_escape_string(addslashes(trim($_POST['username'])));
    $lozinka = mysql_real_escape_string(addslashes(trim($_POST['password'])));

    if($user->isConnectedToDB()) {
        $_SESSION['session_id'] = $user->userLogin($korisnickoIme, sha1($lozinka));
    }
}
if(isset($_SESSION['session_id']) && $_SESSION['session_id'] != '') {
    if($user->isConnectedToDB()) {
        $_SESSION['session_id'] = $user->userLoginWithSessionId($_SESSION['session_id']);
    }
}
?>
    <!DOCTYPE html>
    <html lang="hr">
    <head>
        <title>Javni pozivi i ponude - Uvjeti korištenja</title>
        <meta charset="UTF-8">
        <link href='http://fonts.googleapis.com/css?family=Droid+Sans' rel='stylesheet' type='text/css'>
        <link rel="stylesheet" type="text/css" href="styles/reset.css">
        <link rel="stylesheet" type="text/css" href="styles/mainStyle.css">
        <link rel="stylesheet" type="text/css" href="styles/tableStyle.css">
        <link rel="stylesheet" type="text/css" href="styles/loginStyle.css">
        <link rel="stylesheet" type="text/css" href="styles/usersStyle.css">

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
		<style>
		#expired-wrapper {
			margin-top: 50px;
		}
		p#title {
			font-size: 20pt;
			margin-bottom: 20px;
		}
		p {
			width: 700px; 
			line-height: 140%;
		}
		</style>
    </head>
    <body>
    <div id="body-wrapper">
        <?php

        /*
        if(!isset($_SESSION['session_id']) || $_SESSION['session_id'] == '') {
            require_once('fragments/loginForm.php');
        }
        else {*/
            ?>
            <?php require_once('fragments/navbar.php'); ?>
            <div id="expired-wrapper">
                <div id="expired-box">
					<p id="title"><strong>Opći uvjeti poslovanja</strong></p>
					<div>
						<p><strong>1. Općenito</strong></p><br>
						<p>
							Pružatelj usluge web portala javnipoziv.com (u daljnjem tekstu: Portal) je Knezić j.d.o.o., 
							Zavrtnica 3/1, OIB: u daljnjem tekstu: Pružatelj usluge).
						</p>
						<p>
							Korisnik je pravna ili fizička osoba koja neposredno koristi Portal na temelju dodijeljenog 
							korisničkog imena i zaporke koju je dobila od Pružatelja usluge čime se smatra da je sklopila 
							ugovorni odnos. Opći uvjeti poslovanja reguliraju uvjete korištenja Portala, način pretplate, 
							korisničku podršku, zasnivanje, trajanje i prestanak pretplatničkog odnosa. Opći uvjeti 
							poslovanja su opći uvjeti u smislu članka 295. Zakona o obveznim odnosima (Narodne 
							novine, br. 35/2005 i 41/2008), koji dopunjuju ugovorni odnos i obvezujući su kao ugovorne 
							odredbe. Svako korištenje Portala podložno je uvjetima navedenim u niže navedenom tekstu. 
							Portal javnipoziv.com pruža Korisnicima uslugu pretraživanja javnih poziva za ponude za 
							organizaciju izleta ili ekskurzija objavljenih na web stranicama javnih ustanova.
						</p>
						<br><br>
					</div>
					<div>
						<p><strong>2. Nastanak ugovornog odnosa</strong></p><br>
						<p>
							Pružatelj usluge ispostavlja ponudu ili predračun ili račun Korisniku portala.
						</p>
						<p>
							Korisnik plaća uslugu (pretplatu) za korištenje Portala na žiro-račun Pružatelja usluga u
							jednokratnom iznosu u roku od 3 dana po primitku ponude ili predračuna ili računa.
						</p>
						<p>
							Ugovorni odnos između Pružatelja usluge i Korisnika nastaje na temelju uplate
							izvršene po dostavljenoj ponudi ili predračunu ili računu Pružatelja usluge.
						</p>
						<p>
							Pružatelj usluge obvezuje se u roku od pet radnih dana po zaprimljenoj uplati na temelju
							ponude dodijeliti Korisniku korisničko ime i zaporku. Korisniku će početak korištenja Portala, 
							u pravilu, biti omogućen sljedeći radni dan nakon dana u kojem mu je Pružatelj usluge poslao 
							obavijest o dodjeli korisničkog imena i zaporke. Korisniku je na raspolaganju stalna 
							korisnička podrška, pod uvjetima i na način određen u Općim uvjetima poslovanja. Ugovorni 
							odnos moguće je otkazati u skladu s Općim uvjetima poslovanja.
						</p>
						<br><br>
					</div>
					<div>
						<p><strong>3. Trajanje ugovornog odnosa/otkaz</strong></p><br>
						<p>
							Ugovorni odnos zasniva se na određeno vrijeme trajanja sukladno odabranom paketu
							(mjesečna, polugodišnja, godišnja). Ugovorni odnos prestaje istekom roka odabrane pretplate, 
							ako u međuvremenu Korisnik ne uplati novu pretplatu. Ukoliko Korisnik uplati novu 
							pretplatu dva dana prije isteka stare pretplate, ugovorni odnos se nastavlja za vremensko 
							razdoblje sukladno plaćenom paketu. Korisnik nema pravo otkaza ugovornog odnosa za već 
							uplaćen period.
						</p>
						<p>
							Pružatelj usluge ima pravo otkazati Korisniku ugovorni odnos bez otkaznog roka ako korisnik 
							ne plati pretplatu, ako korisnik ne koristi korisničko ime i zaporku u skladu s Općim uvjetima 
							poslovanja, ako se ne pridržava ugovornih obveza iz Općih uvjeta poslovanja, ako se 
							promjene uvjeti poslovanja tj. ako objavljeni javni pozivi nisu dostupni Pružatelju usluga.
						</p>
						<br><br>
					</div>
					<div>
						<p><strong>4. Korisničko ime i zaporka za korištenje portala</strong></p><br>
						<p>
							Pružatelj usluge nakon primljene uplate dodjeljuje Korisniku korisničko ime i zaporku za 
							pristup Portalu. Korisnik ima pravo promjene zaporke putem Portala. Korisnik se obvezuje da 
							dobiveno korisničko ime i zaporku neće prenositi na treću osobu. Korisnik se obvezuje 
							dodijeljeno korisničko ime i zaporku (ili promijenjenu zaporku) čuvati kao poslovnu tajnu.
						</p>
						<p>
							Korisnik odgovara Pružatelju usluge za štetu u slučaju zloporabe korisničkog imena odnosno 
							zaporke (ili promijenjene zaporke) od strane djelatnika Korisnika odnosno trećih osoba.
						</p>
						<br><br>
					</div>
					<div>
						<p><strong>5. Prava i obveze korisnika</strong></p><br>
						<p>
							Korisnik je obvezan osigurati si računalo i internet za pristup Portalu i korištenje podataka. 
							Također se obvezuje da će pristupne podatke o Portalu koji se njemu dodjeljuju (korisničko 
							ime i zaporku) držati u tajnosti i ne dozvoliti neovlaštenim trećim osobama da se koriste s 
							njima te u slučaju da postoji sumnja odmah promijeniti zaporku.
						</p>
						<p>
							Korištenje Portala dozvoljeno je samo za osobnu upotrebu u okviru normalnog poslovanja i u
							ugovorenom opsegu te nije dozvoljeno pri korištenju Portala koristiti druge programe, 
							software koji bi mogli negativno utjecati na rad Portala.
						</p>
						<p>
							Korisnik je odgovoran za štetu nastalu korištenjem Portala koje nije u skladu s Općim 
							uvjetima i za štetu koju učini nestručnim korištenjem Portala te štete koje nastanu 
							zloupotrebom podataka od strane trećih osoba koje dođu u posjed njemu dodijeljenih 
							korisničkih podataka i zaporki.
						</p>
						<p>
							Korisnik usluge ima pravo na besplatnu korisničku podršku na temelju pismene obavijesti
							Pružatelju usluga na info@javnipoziv.com. Besplatna korisnička podrška biti će osigurana 
							najkasnije u roku od 2 radna dana nakon zaprimanja pismene obavijesti.
						</p>
						<br><br>
					</div>
					<div>
						<p><strong>6. Odgovornost za sadržaj podataka</strong></p><br>
						<p>
							Na Portalu su objavljeni javni podatci prikupljeni s web stranica javnih ustanova koje
							objavljuju javni poziv za ponude za organizaciju izleta i putovanja. Podaci su objavljeni u 
							dobroj namjeri. Pružatelj usluge će uložiti razuman napor da sve objavljene informacije budu 
							potpune i točne, ali ne preuzima odgovornost za eventualne pogreške u objavljenim 
							podatcima, kao ni obavezu objave svih javnih poziva za ponude i neće biti odgovoran za 
							eventualnu štetu ili gubitak koji je nastao zbog neobjavljivanja istih ili zbog pogreške kod 
							objavljenih. Odgovornost Pružatelja usluge za neugodnost ili štetu, koja Korisniku može 
							nastati zbog mogućih pogrešnih, manjkavih ili na drugi način neodgovarajućih podataka na 
							Portalu, u cijelosti je isključena. Odgovornost za ispravnost i potpunost podataka isključena
							je, kao i odgovornost da aplikacija i u njoj sadržani podatci odgovaraju zahtjevima ili 
							očekivanjima Korisnika. Pravo na naknadu štete Korisnika zbog zakašnjele ili izostale 
							isporuke podataka, odnosno zbog neraspoloživosti on-line službe uvjetovane poslovima 
							održavanja ili nefunkcioniranjem, isključeno je. Pružatelj usluge općenito odgovara samo za 
							namjerno djelovanje ili djelovanje uzrokovano krajnjom nepažnjom Pružatelja usluge. Ovo 
							ograničenje odgovornosti vrijedi za sve ugovorene i zakonske pravne zahtjeve.
						</p>
						<p>
							Pružatelj usluge neće biti odgovoran niti jamči, izričito ili prešutno, za točnost, pouzdanost ili
							cjelovitost bilo kojeg objavljenog podatka, kao niti za ažurnost postavljanja novih sadržaja na 
							Portal te ne odgovara za povremeno nefunkcioniranje stranica.
						</p>
						<p>
							Pružatelj usluge izričito zadržava pravo na izmjene ili ukidanje sadržaja Portala, djelomične
							izmjene sadržaja stranica ili čitave ponude, pravo nadopunjavanja ili brisanja, kao i 
							privremenog ili trajnog ukidanja Portala, i to na bilo koji način, u bilo kojem trenutku i iz bilo 
							kojeg razloga, te ne odgovara za štetu nastalu zbog takvih promjena.
						</p>
						<br><br>
					</div>
					<div>
						<p><strong>7. Zaštita podataka</strong></p><br>
						<p>
							Sukladno Zakonu o zaštiti osobnih podataka Pružatelj usluge poštuje sve odredbe koje se 
							odnose na pravo zaštite podataka. Korisnik i Pružatelj usluge se obvezuju pri korištenju 
							podataka poštivati odredbe Zakona o zaštiti osobnih podataka koji su na snazi u Republici 
							Hrvatskoj. Pružatelj usluge se obvezuje podatke o Korisniku čuvati kao poslovnu tajnu.
						</p>
						<p>
							Pružatelj usluge se obvezuje da neće proslijediti trećim osobama podatke o Korisniku koji se
							odnose na sadržaj i financijski pregled njegovog korištenja Portala.
						</p>
						<br><br>
					</div>
					<div>
						<p><strong>8. Završne odredbe</strong></p><br>
						<p>
							Na ugovorni odnos Pružatelja usluge i Korisnika za korištenje usluge Portala primjenjuju se
							isključivo Opći uvjeti poslovanja Pružatelja usluge sadržani u ovom dokumentu. Nevaljanost 
							jedne ili dijela odredbe iz ovih Općih uvjeta ne isključuje valjanost ostalih odredbi ovih Općih 
							uvjeta, a nevaljana odredba zamjenjuje se odredbom koja služi svrsi ili je barem približna 
							svrsi Uvjeta, a koja bi zadovoljila odredbe Korisnika i Pružatelja usluge da su bile upoznate s 
							nesukladnostima s odredbama zakonskih i drugih propisa.
						</p>
						<p>
							Pružatelj usluga zadržava pravo izmjene Općih uvjeta poslovanja, cijena i uvjeta naplate te 
							pristupa Portalu. O tome će pismenim putem obavijestiti Korisnika objavom na Portalu ili e-
							mailom. Korisnik ima pravo prigovora u roku od 14 dana od dana objave. Ukoliko Korisnik u 
							roku od 14 dana ne uloži prigovor, izmjene se smatraju prihvaćenima.
						</p>
						<p>
							Opći uvjeti poslovanja vrijede od 07.04.2015.
						</p>
						<br><br>
					</div>
					<div>
						<p>U Zagrebu, 07.04.2015.</p><br>
						<p>Knezić j.d.o.o.</p><br>
						<p>Zagreb, Zavrtnica 3/1</p><br>
					</div>
					<br><br>
                </div>
            </div>
        <?php
        // }
        ?>
    </div>
    </body>
    <script type="text/javascript" src="js/user_script.js"></script>
    </html>
<?php
$user->closeConnection();
?>