<?php
/* ==========================================================
   InBill
   Employee Management
   Get All Employees
========================================================== */

declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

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
        ORDER BY employee_id DESC
    ";

    $statement = $pdo->prepare($sql);

    $statement->execute();

    $employees = $statement->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([

        "success" => true,

        "message" => "Employees retrieved successfully.",

        "count" => count($employees),

        "data" => $employees

    ]);

}
catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Failed to retrieve employees.",

        "error" => $exception->getMessage()

    ]);

}