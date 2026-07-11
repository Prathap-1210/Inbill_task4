<?php
/* ==========================================================
   InBill
   Attendance Management
   Edit Attendance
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

    $attendanceId = (int)($_POST["attendance_id"] ?? 0);

    $employeeId = (int)($_POST["employee_id"] ?? 0);

    $attendanceDate = trim($_POST["attendance_date"] ?? "");

    $checkIn = trim($_POST["check_in"] ?? "");

    $checkOut = trim($_POST["check_out"] ?? "");

    $status = trim($_POST["status"] ?? "");

/* ==========================================================
   VALIDATION
========================================================== */

    if (

        $attendanceId <= 0 ||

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
   CHECK RECORD EXISTS
========================================================== */

    $check = $pdo->prepare("

        SELECT attendance_id

        FROM attendance

        WHERE attendance_id = ?

        LIMIT 1

    ");

    $check->execute([$attendanceId]);

    if (!$check->fetch()) {

        echo json_encode([

            "success" => false,

            "message" => "Attendance record not found."

        ]);

        exit;

    }

/* ==========================================================
   UPDATE RECORD
========================================================== */

    $update = $pdo->prepare("

        UPDATE attendance

        SET

            employee_id = ?,

            attendance_date = ?,

            check_in = ?,

            check_out = ?,

            status = ?

        WHERE attendance_id = ?

    ");

    $update->execute([

        $employeeId,

        $attendanceDate,

        $checkIn !== "" ? $checkIn : null,

        $checkOut !== "" ? $checkOut : null,

        $status,

        $attendanceId

    ]);

    echo json_encode([

        "success" => true,

        "message" => "Attendance updated successfully."

    ]);

}
catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Unable to update attendance.",

        "error" => $exception->getMessage()

    ]);

}