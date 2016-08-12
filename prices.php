<?php
session_start();
require_once('User.php');

$user = new User();

require_once('fragments/checkLogin.php');

?>
    <!DOCTYPE html>
    <html lang="hr">
    <head>
        <title>Javni pozivi i ponude - Cjenik</title>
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
		table {
			width: 700px;
			border-collapse: collapse;
		}
		table, td {
			border: 2px solid black;
		}
		td {
			padding: 2px;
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
        else {
        	*/
            ?>
            <?php require_once('fragments/navbar.php'); ?>
            
            <div id="expired-wrapper">
                <div id="expired-box">
					<p id="title"><strong>Cjenik</strong></p>
					<table>
						<caption style="text-align: left; padding-left: 20%; border: 2px solid white;">Individualna cijena</caption>
						<colgroup>
							<col width="20%">
							<col width="40%">
							<col width="25%">
							<col width="15%">
						</colgroup>
						<tr>
							<td>&nbsp;</td>
							<td>naziv usluge</td>
							<td>cijena s popustom</td>
							<td>ušteda</td>
						</tr>
						<tr>
							<td rowspan="5" style="text-align:center; vertical-align: middle;">sve županije</td>
							<td>mjesečna pretplata</td>
							<td style="text-align:right">290 kn</td>
							<td style="text-align:right">0 kn</td>
						</tr>
						<tr>
							<td>tromjesečna pretplata</td>
							<td style="text-align:right">830 kn</td>
							<td style="text-align:right">40 kn</td>
						</tr>
						<tr>
							<td>polugodišnja pretplata</td>
							<td style="text-align:right">1.600 kn</td>
							<td style="text-align:right">140 kn</td>
						</tr>
						<tr>
							<td>devet-mjesečna pretplata</td>
							<td style="text-align:right">2.350 kn</td>
							<td style="text-align:right">260 kn</td>
						</tr>
						<tr>
							<td>godišnja pretplata</td>
							<td style="text-align:right">3.100 kn</td>
							<td style="text-align:right">380 kn</td>
						</tr>
					</table>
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