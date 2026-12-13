/*https://stackoverflow.com/questions/3512507/proper-way-to-logout-from-a-session-in-php*/
<?php
    session_start();

    $_SESSION = [];

    if(ini_get("session.use_cookies")){
        $p = session_get_cookie_params();
        setcookie(session_name(), "", time() - 42000,
            $p["path"], $s["domain"], $p["secure"], $p["httponly"]    
        );
    }

    session_destroy();

    header("Location: ../pages/loginScreen.php");
    exit();
?>