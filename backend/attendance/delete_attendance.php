<?php
/* ==========================================================
   InBill
   Attendance Management
   Delete Attendance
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
   GET ATTENDANCE ID
========================================================== */

    $attendanceId = (int)($_POST["attendance_id"] ?? 0);

    if ($attendanceId <= 0) {

        echo json_encode([

            "success" => false,

            "message" => "Invalid Attendance ID."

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
   DELETE RECORD
========================================================== */

    $delete = $pdo->prepare("

        DELETE FROM attendance

        WHERE attendance_id = ?

    ");

    $delete->execute([$attendanceId]);

    echo json_encode([

        "success" => true,

        "message" => "Attendance deleted successfully."

    ]);

}
catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Unable to delete attendance.",

        "error" => $exception->getMessage()

    ]);

}