<?php
session_start();
require_once('User.php');

$user = new User();

require_once('fragments/checkLogin.php');

?>
    <!DOCTYPE html>
    <html lang="hr">
    <head>
        <title>Javni pozivi i ponude - O nama</title>
        <meta charset="UTF-8">
        <link href='http://fonts.googleapis.com/css?family=Droid+Sans' rel='stylesheet' type='text/css'>
        <link rel="stylesheet" type="text/css" href="styles/reset.css">
        <link rel="stylesheet" type="text/css" href="styles/mainStyle.css">
        <link rel="stylesheet" type="text/css" href="styles/tableStyle.css">
        <link rel="stylesheet" type="text/css" href="styles/loginStyle.css">
        <link rel="stylesheet" type="text/css" href="styles/usersStyle.css">

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    </head>
    <body>
    <div id="body-wrapper">
        <?php require_once('fragments/navbar.php'); ?>
        <div id="shadow-box"></div>
        <div id="title-box">
            <div>O nama</div>
        </div>
        <div id="expired-wrapper">
            <div id="expired-box">
                <?php
                $sql = 'SELECT COUNT(*) AS broj_ponuda FROM javni_poziv_ponude';
                $result = $user->getDatabase()->getDataFromDB($user->getConnection(), $sql);
                $row = mysqli_fetch_assoc($result);
                echo '<p><strong>javnipoziv.com</strong> sadrži ukupno <strong>'.$row['broj_ponuda'].'</strong> ponuda.</p><br>';

                $sql = 'SELECT COUNT(dodano) AS broj_ponuda_danas FROM javni_poziv_ponude WHERE DATE(dodano) = CURDATE()';
                $result = $user->getDatabase()->getDataFromDB($user->getConnection(), $sql);
                $row = mysqli_fetch_assoc($result);
                echo '<p>Danas je uneseno <strong>'.$row['broj_ponuda_danas'].'</strong> ponuda.</p>';
                echo '<br /><br />';

                // load fragments here
                if($user->admin == 1) {

                    echo("This is for admins only!");

                    /*
                    SELECT user_id, javni_poziv_korisnici.korisnicko_ime, user_ip_addr, logged_in, logged_out, TIMEDIFF(logged_out, logged_in) AS log_time
                    FROM javni_poziv_login_data
                    JOIN javni_poziv_korisnici 
                    ON javni_poziv_korisnici.id = javni_poziv_login_data.user_id;
                    */

                } elseif($user->admin == 0) {

                }

                ?>
            </div>
        </div>
    </div>
    </body>
    <script type="text/javascript" src="js/user_script.js"></script>
    </html>
<?php
$user->closeConnection();
?>