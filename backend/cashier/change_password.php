<?php
/* ==========================================================
   InBill
   Cashier Change Password
   Version : 1.0
========================================================== */

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Only POST method is allowed."
    ]);
    exit;
}

try {

    // Temporary employee id
    $employeeId = 6;

    $currentPassword = trim($_POST["current_password"] ?? "");
    $newPassword     = trim($_POST["new_password"] ?? "");
    $confirmPassword = trim($_POST["confirm_password"] ?? "");

    if (
        empty($currentPassword) ||
        empty($newPassword) ||
        empty($confirmPassword)
    ) {
        echo json_encode([
            "success" => false,
            "message" => "All fields are required."
        ]);
        exit;
    }

    if ($newPassword !== $confirmPassword) {
        echo json_encode([
            "success" => false,
            "message" => "Passwords do not match."
        ]);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT user_id,password
        FROM users
        WHERE employee_id = ?
        LIMIT 1
    ");

    $stmt->execute([$employeeId]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode([
            "success" => false,
            "message" => "User not found."
        ]);
        exit;
    }

    /*
        Current project stores plain text passwords.
        After authentication upgrade, replace with:

        password_verify()
        password_hash()
    */

    if ($user["password"] !== $currentPassword) {
        echo json_encode([
            "success" => false,
            "message" => "Current password is incorrect."
        ]);
        exit;
    }

    $update = $pdo->prepare("
        UPDATE users
        SET password = ?
        WHERE user_id = ?
    ");

    $update->execute([
        $newPassword,
        $user["user_id"]
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Password changed successfully."
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to change password.",
        "error" => $e->getMessage()
    ]);
}