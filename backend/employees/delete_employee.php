<?php
/* ==========================================================
   InBill
   Employee Management
   Delete Employee
========================================================== */

declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

/* ==========================================================
   ALLOW ONLY POST
========================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([

        "success" => false,

        "message" => "Only POST method is allowed."

    ]);

    exit;

}

/* ==========================================================
   GET EMPLOYEE ID
========================================================== */

$employeeId = (int)($_POST["employee_id"] ?? 0);

if ($employeeId <= 0) {

    echo json_encode([

        "success" => false,

        "message" => "Invalid Employee ID."

    ]);

    exit;

}

try {

/* ==========================================================
   GET EMPLOYEE PHOTO
========================================================== */

$photoQuery = $pdo->prepare("

SELECT photo

FROM employees

WHERE employee_id = ?

LIMIT 1

");

$photoQuery->execute([$employeeId]);

$employee = $photoQuery->fetch(PDO::FETCH_ASSOC);

if (!$employee) {

    echo json_encode([

        "success" => false,

        "message" => "Employee not found."

    ]);

    exit;

}

/* ==========================================================
   DELETE EMPLOYEE
========================================================== */

$delete = $pdo->prepare("

DELETE FROM employees

WHERE employee_id = ?

");

$delete->execute([$employeeId]);

/* ==========================================================
   DELETE PHOTO
========================================================== */

if (

    !empty($employee["photo"]) &&

    file_exists("../../" . $employee["photo"])

) {

    unlink("../../" . $employee["photo"]);

}

echo json_encode([

    "success" => true,

    "message" => "Employee deleted successfully."

]);

}
catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Unable to delete employee.",

        "error" => $exception->getMessage()

    ]);

}