<?php

if(isset($_POST['login']) && isset($_POST['username']) && isset($_POST['password'])) {
    $korisnickoIme = htmlspecialchars(stripslashes(trim($_POST['username'])));
    $lozinka = htmlspecialchars(stripslashes(trim($_POST['password'])));

    if($user->isConnectedToDB()) {
        $_SESSION['session_id'] = $user->userLogin($korisnickoIme, sha1($lozinka));
        $_SESSION['user_id'] = $user->id;
    }
}
if(isset($_SESSION['session_id']) && $_SESSION['session_id'] != '') {
    if($user->isConnectedToDB()) {
        $_SESSION['session_id'] = $user->userLoginWithSessionId($_SESSION['session_id']);
        $_SESSION['user_id'] = $user->id;
    }
}

?>