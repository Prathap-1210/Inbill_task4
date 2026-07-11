<?php
/* ==========================================================
   InBill
   Attendance Management
   Mark Attendance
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

try {

    /* ==========================================================
       GET INPUT
    ========================================================== */

    $employeeId = (int)($_POST["employee_id"] ?? 0);

    $attendanceDate = trim($_POST["attendance_date"] ?? "");

    $checkIn = trim($_POST["check_in"] ?? "");

    $checkOut = trim($_POST["check_out"] ?? "");

    $status = trim($_POST["status"] ?? "");

    /* ==========================================================
       VALIDATION
    ========================================================== */

    if (

        $employeeId <= 0 ||

        $attendanceDate === "" ||

        $status === ""

    ) {

        echo json_encode([

            "success" => false,

            "message" => "Please fill all required fields."

        ]);

        exit;

    }

    /* ==========================================================
       CHECK EMPLOYEE EXISTS
    ========================================================== */

    $employee = $pdo->prepare("

        SELECT employee_id

        FROM employees

        WHERE employee_id = ?

        LIMIT 1

    ");

    $employee->execute([$employeeId]);

    if (!$employee->fetch()) {

        echo json_encode([

            "success" => false,

            "message" => "Employee not found."

        ]);

        exit;

    }

    /* ==========================================================
       DUPLICATE ATTENDANCE
    ========================================================== */

    $duplicate = $pdo->prepare("

        SELECT attendance_id

        FROM attendance

        WHERE employee_id = ?

        AND attendance_date = ?

        LIMIT 1

    ");

    $duplicate->execute([

        $employeeId,

        $attendanceDate

    ]);

    if ($duplicate->fetch()) {

        echo json_encode([

            "success" => false,

            "message" => "Attendance already marked."

        ]);

        exit;

    }

    /* ==========================================================
       INSERT
    ========================================================== */

    $insert = $pdo->prepare("

        INSERT INTO attendance

        (

            employee_id,

            attendance_date,

            check_in,

            check_out,

            status

        )

        VALUES

        (

            ?, ?, ?, ?, ?

        )

    ");

    $insert->execute([

        $employeeId,

        $attendanceDate,

        $checkIn !== "" ? $checkIn : null,

        $checkOut !== "" ? $checkOut : null,

        $status

    ]);

    echo json_encode([

        "success" => true,

        "message" => "Attendance marked successfully.",

        "attendance_id" => $pdo->lastInsertId()

    ]);

}
catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Unable to mark attendance.",

        "error" => $exception->getMessage()

    ]);

}