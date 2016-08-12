<?php
session_start();
require_once('User.php');

$user = new User();

require_once('fragments/checkLogin.php');

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <title>Javne ponude i pozivi</title>
    <meta charset="UTF-8">
    <link href='http://fonts.googleapis.com/css?family=Droid+Sans' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="styles/reset.css">
    <link rel="stylesheet" type="text/css" href="styles/mainStyle.css">
    <link rel="stylesheet" type="text/css" href="styles/tableStyle.css">
    <link rel="stylesheet" type="text/css" href="styles/loginStyle.css">
    <link rel="stylesheet" type="text/css" href="styles/jquery-ui.structure.css">
    <link rel="stylesheet" type="text/css" href="styles/jquery-ui.theme.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.tablesorter.js"></script>

</head>
<body>
<div id="body-wrapper">
    <?php
    require_once('fragments/navbar.php');

    if(!isset($_SESSION['session_id']) || $_SESSION['session_id'] == '') {
        require_once('fragments/loginForm.php');
    }
    else
    {
        if($user->vrijediDo >= date('Y-m-d'))
        {
            ?>
            
            <?php if($user->admin) echo '<div id="shadow-box"></div>'; ?>
            <div id="title-box">
                <div><?php if (isset($_GET['showData'])) {
                        switch ($_GET['showData']) {
                            case '1':
                                echo 'Ponude';
                                break;
                            case '2':
                                echo 'Arhiva';
                                break;
                            default:
                                echo 'Ponude';
                        }
                    } else {
                        echo 'Ponude';
                    }?>
                </div>
            </div>
            <?php
            require_once('fragments/filterBox.php');
            require_once('fragments/markerBox.php');

            require_once('fragments/fixedTable.php');

			if($user->admin)  {
				require_once('fragments/newOfferBox.php');
				require_once('fragments/editOfferBox.php');
			}
        } else {
            require_once('fragments/navbar.php');
            require_once('fragments/userExpired.php');
        }
    }
    ?>
</div>
</body>
<script src="js/sorttable.js"></script>
<script type="text/javascript" src="js/script.js"></script>
</html>
<?php
$user->closeConnection();
?>