<?php

session_start();

require_once "../config/database.php";

/* ==========================================
   Allow POST Only
========================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    die("Invalid Request");

}

/* ==========================================
   Get Form Data
========================================== */

$username = trim($_POST["username"]);
$password = trim($_POST["password"]);

if ($username == "" || $password == "") {

    die("Please enter username and password.");

}

/* ==========================================
   Find User
========================================== */

$sql = "SELECT * FROM users WHERE username = ? LIMIT 1";

$stmt = $pdo->prepare($sql);

$stmt->execute([$username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    die("Invalid Username");

}

/* ==========================================
   Check Status
========================================== */

if ($user["status"] != "active") {

    die("Account Disabled");

}

/* ==========================================
   Verify Password
========================================== */

if (!password_verify($password, $user["password"])) {

    die("Wrong Password");

}

/* ==========================================
   Login Success
========================================== */

$_SESSION["user_id"]      = $user["user_id"];
$_SESSION["employee_id"]  = $user["employee_id"];
$_SESSION["username"]     = $user["username"];
$_SESSION["role"]         = $user["role"];

/* ==========================================
   Update Last Login
========================================== */

$update = $pdo->prepare("
UPDATE users
SET last_login = NOW()
WHERE user_id = ?
");

$update->execute([$user["user_id"]]);

/* ==========================================
   Redirect
========================================== */

if ($user["role"] === "manager") {

    header("Location: ../../manager/dashboard/dashboard.php");
    exit();

}

if ($user["role"] === "cashier") {

    header("Location: ../../cashier/dashboard/dashboard.php");
    exit();

}

die("Unknown User Role");

?>