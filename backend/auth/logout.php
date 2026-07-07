<?php
/* ==========================================================
   InBill
   Logout
   Version : 1.0
========================================================== */

session_start();

/* Clear All Session Variables */

$_SESSION = [];

/* Destroy Session */

session_destroy();

/* Remove Session Cookie */

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(

        session_name(),

        '',

        time() - 42000,

        $params["path"],

        $params["domain"],

        $params["secure"],

        $params["httponly"]

    );

}

/* Prevent Browser Cache */

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* Redirect to Login */

header("Location: ../../authentication/login/login.html");
exit();

?>