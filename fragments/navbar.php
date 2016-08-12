<?php

$naziv = 'Dobrodošli';
$logout_link = '#';
$logout_msg = 'Odjavljeni ste';

if(isset($_SESSION['session_id']) && $_SESSION['session_id'] != '') {
    $naziv = $user->naziv;
    $logout_msg = 'Odjava';
    $logout_link = 'logout.php';
}

?>

<nav id="navbar">
    <div id="nav-frame">
        <div id="nav-btns-left">
            <ul class="nav-list" id="nav-list-left">
                <li><a class="nav-link" href="#"><?= $naziv ?></a></li>
                <li><a class="nav-link" href="index.php?showData=1">Ponude</a></li>
                <li><a class="nav-link" href="index.php?showData=2">Arhiva</a></li>
                <li><a class="nav-link" href="about.php">O nama</a></li>
                <li><a class="nav-link" href="terms.php">Opći uvjeti</a></li>
				<li><a class="nav-link" href="prices.php">Cjenik</a></li>
            </ul>
        </div>
        <div id="nav-btns-right">
            <ul class="nav-list" id="nav-list-right">
                <li><a class="nav-link" href="<?= $logout_link ?>"><?= $logout_msg ?></a></li>
                <li><a class="nav-link" href="users.php"><?php echo($user->admin == 1 ? "Korisnici":"Korisnik"); ?></a></li>
            </ul>
        </div>
    </div>
</nav>