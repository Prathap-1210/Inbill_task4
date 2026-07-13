<?php
/* ==========================================================
   InBill
   Cashier Profile
   Version : 1.0
========================================================== */

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

try {

    // Temporary until login session is implemented
    $employeeId = 6;

    $stmt = $pdo->prepare("
        SELECT
            e.employee_id,
            e.full_name,
            e.phone,
            e.email,
            e.address,
            e.joining_date,
            e.salary,
            e.role,
            e.status,
            e.photo,
            u.username,
            u.last_login
        FROM employees AS e
        INNER JOIN users AS u
            ON e.employee_id = u.employee_id
        WHERE e.employee_id = ?
        LIMIT 1
    ");

    $stmt->execute([$employeeId]);

    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($profile === false) {
        echo json_encode([
            "success" => false,
            "message" => "Cashier profile not found."
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "message" => "Cashier profile loaded successfully.",
        "data" => $profile
    ]);

} catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load cashier profile.",
        "error" => $exception->getMessage()
    ]);
}