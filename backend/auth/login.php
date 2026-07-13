<?php
/* ==========================================================
   InBill
   Login System
   Version : 2.0
========================================================== */

session_start();

require_once "../config/database.php";

/* ==========================================
   Allow POST Requests Only
========================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid Request");
}

/* ==========================================
   Get Login Data
========================================== */

$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($username === "" || $password === "") {
    exit("Username and Password are required.");
}

/* ==========================================
   Find User
========================================== */

try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM users
        WHERE username = ?
        LIMIT 1
    ");

    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        exit("Invalid Username");
    }

    /* ==========================================
       Check Account Status
    ========================================== */

    if (strtolower($user["status"]) !== "active") {
        exit("Account Disabled");
    }

    /* ==========================================
       Verify Password
    ========================================== */

    $loginSuccess = false;

    // Supports hashed passwords
    if (password_verify($password, $user["password"])) {
        $loginSuccess = true;
    }

    // Temporary support for plain-text passwords
    elseif ($password === $user["password"]) {

        $loginSuccess = true;

        // Automatically convert plain password to hash
        $newHash = password_hash($password, PASSWORD_DEFAULT);

        $updatePassword = $pdo->prepare("
            UPDATE users
            SET password = ?
            WHERE user_id = ?
        ");

        $updatePassword->execute([
            $newHash,
            $user["user_id"]
        ]);
    }

    if (!$loginSuccess) {
        exit("Wrong Password");
    }

    /* ==========================================
       Create Session
    ========================================== */

    session_regenerate_id(true);

    $normalizedRole = strtolower(trim((string)($user["role"] ?? "")));

    $_SESSION["logged_in"] = true;
    $_SESSION["user_id"] = $user["user_id"];
    $_SESSION["employee_id"] = $user["employee_id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["role"] = $normalizedRole;

    /* ==========================================
       Update Last Login
    ========================================== */

    $update = $pdo->prepare("
        UPDATE users
        SET last_login = NOW()
        WHERE user_id = ?
    ");

    $update->execute([
        $user["user_id"]
    ]);

    /* ==========================================
       Redirect User
    ========================================== */

    switch ($normalizedRole) {

        case "manager":
            header("Location: ../../manager/dashboard/dashboard.php");
            exit();

        case "cashier":
            header("Location: ../../cashier/dashboard/dashboard.php");
            exit();

        default:
            exit("Unknown User Role");
    }

} catch (PDOException $e) {

    exit("Database Error : " . $e->getMessage());
}
?>