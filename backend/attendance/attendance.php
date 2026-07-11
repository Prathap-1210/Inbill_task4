<?php
/* ==========================================================
   InBill
   Attendance Management
   Get Single Attendance
========================================================== */

declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

/* ==========================================================
   GET ATTENDANCE ID
========================================================== */

$attendanceId = (int)($_GET["attendance_id"] ?? 0);

if ($attendanceId <= 0) {

    echo json_encode([

        "success" => false,

        "message" => "Attendance ID is required."

    ]);

    exit;

}

try {

/* ==========================================================
   FETCH ATTENDANCE
========================================================== */

    $query = $pdo->prepare("

        SELECT

            a.attendance_id,

            a.employee_id,

            e.full_name,

            e.role,

            a.attendance_date,

            a.check_in,

            a.check_out,

            a.status,

            a.created_at

        FROM attendance a

        INNER JOIN employees e

            ON a.employee_id = e.employee_id

        WHERE a.attendance_id = ?

        LIMIT 1

    ");

    $query->execute([$attendanceId]);

    $attendance = $query->fetch(PDO::FETCH_ASSOC);

    if (!$attendance) {

        echo json_encode([

            "success" => false,

            "message" => "Attendance record not found."

        ]);

        exit;

    }

    echo json_encode([

        "success" => true,

        "message" => "Attendance record retrieved successfully.",

        "data" => $attendance

    ]);

}
catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Unable to retrieve attendance record.",

        "error" => $exception->getMessage()

    ]);

}