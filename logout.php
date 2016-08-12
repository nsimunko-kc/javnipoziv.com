<?php

session_start();

require_once('User.php');

$user = new User();

$userId = $_SESSION['user_id'];

$sql = "SELECT MAX(id) AS last_log FROM javni_poziv_login_data WHERE user_id = $userId";

$result = $user->getDatabase()->getDataFromDB($user->getConnection(), $sql);
$row = mysqli_fetch_assoc($result);

$sql = "UPDATE javni_poziv_login_data SET logged_out = NOW() WHERE id = ". $row['last_log'];

$user->getDatabase()->getDataFromDB($user->getConnection(), $sql);

session_destroy();
unset($_SESSION);
header('Location: index.php');