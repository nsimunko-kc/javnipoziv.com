<?php
session_start();
require_once('User.php');

$user = new User();

require_once('fragments/checkLogin.php');

?>
    <!DOCTYPE html>
    <html lang="hr">
    <head>
        <title>Marbis</title>
        <meta charset="UTF-8">
        <link href='http://fonts.googleapis.com/css?family=Droid+Sans' rel='stylesheet' type='text/css'>
        <link rel="stylesheet" type="text/css" href="styles/reset.css">
        <link rel="stylesheet" type="text/css" href="styles/mainStyle.css">
        <link rel="stylesheet" type="text/css" href="styles/tableStyle.css">
        <link rel="stylesheet" type="text/css" href="styles/loginStyle.css">
        <link rel="stylesheet" type="text/css" href="styles/usersStyle.css">

        <link rel="stylesheet" type="text/css" href="styles/jquery-ui.css">
        <link rel="stylesheet" type="text/css" href="styles/jquery-ui.theme.css">
        <link rel="stylesheet" type="text/css" href="styles/jquery-ui.structure.css">

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
        <script src="js/jquery.tablesorter.js"></script>
        <script src="js/jquery-ui.min.js"></script>
    </head>
    <body>
    <div id="body-wrapper">
        <?php

        if(!isset($_SESSION['session_id']) || $_SESSION['session_id'] == '') {
            require_once('fragments/navbar.php');
            require_once('fragments/loginForm.php');
        }
        else {
            ?>
            <?php require_once('fragments/navbar.php'); ?>
            <div id="shadow-box"></div>
            <div id="title-box">
                <div>
                    <?php
                    if($user->admin == 1) {
                        echo 'Korisnici';
                    } else {
                        echo 'Korisnik';
                    }
                    ?>
                </div>
            </div>
            <?php
            // load fragments here
            if($user->admin == 1) {

                // display all users here, add new user option
                require_once('fragments/userFilterBox.php');
                require_once('fragments/userTable.php');
                require_once('fragments/newUserBox.php');
                require_once('fragments/editUserBox.php');

            } elseif($user->admin == 0) {

                // display user data, change password option
                require_once('fragments/userData.php');

            }
        }
        ?>
    </div>
    </body>
    <script type="text/javascript" src="js/user_script.js"></script>
    </html>
<?php
$user->closeConnection();
?>