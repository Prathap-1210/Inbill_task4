<?php
/* ==========================================================
   InBill
   Employee Management
   Get Single Employee
========================================================== */

declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

/* ==========================================================
   VALIDATE ID
========================================================== */

if (!isset($_GET["employee_id"])) {

    echo json_encode([

        "success" => false,

        "message" => "Employee ID is required."

    ]);

    exit;

}

$employeeId = (int)$_GET["employee_id"];

if ($employeeId <= 0) {

    echo json_encode([

        "success" => false,

        "message" => "Invalid Employee ID."

    ]);

    exit;

}

try {

    $sql = "

        SELECT

            employee_id,

            full_name,

            phone,

            email,

            address,

            joining_date,

            salary,

            role,

            status,

            photo,

            created_at

        FROM employees

        WHERE employee_id = ?

        LIMIT 1

    ";

    $statement = $pdo->prepare($sql);

    $statement->execute([$employeeId]);

    $employee = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$employee) {

        echo json_encode([

            "success" => false,

            "message" => "Employee not found."

        ]);

        exit;

    }

    echo json_encode([

        "success" => true,

        "message" => "Employee retrieved successfully.",

        "data" => $employee

    ]);

}
catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Database error.",

        "error" => $exception->getMessage()

    ]);

}