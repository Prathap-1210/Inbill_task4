<?php
/* ==========================================================
   InBill
   Attendance Management
   Get Attendance List
========================================================== */

declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

try {

    $sql = "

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

        ORDER BY

            a.attendance_date DESC,

            a.attendance_id DESC

    ";

    $statement = $pdo->prepare($sql);

    $statement->execute();

    $attendance = $statement->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([

        "success" => true,

        "message" => "Attendance records retrieved successfully.",

        "count" => count($attendance),

        "data" => $attendance

    ]);

}
catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Failed to retrieve attendance records.",

        "error" => $exception->getMessage()

    ]);

}