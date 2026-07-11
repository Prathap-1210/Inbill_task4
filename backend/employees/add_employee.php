<?php
/* ==========================================================
   InBill
   Employee Management
   Add Employee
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

    $fullName = trim($_POST["full_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $joiningDate = trim($_POST["joining_date"] ?? "");
    $salary = trim($_POST["salary"] ?? "");
    $role = trim($_POST["role"] ?? "");
    $status = trim($_POST["status"] ?? "Active");

    /* ==========================================================
       VALIDATION
    ========================================================== */

    if (
        $fullName === "" ||
        $phone === "" ||
        $joiningDate === "" ||
        $salary === "" ||
        $role === ""
    ) {

        echo json_encode([
            "success" => false,
            "message" => "Please fill all required fields."
        ]);

        exit;
    }

    /* ==========================================================
       DUPLICATE PHONE
    ========================================================== */

    $checkPhone = $pdo->prepare("
        SELECT employee_id
        FROM employees
        WHERE phone = ?
        LIMIT 1
    ");

    $checkPhone->execute([$phone]);

    if ($checkPhone->fetch()) {

        echo json_encode([
            "success" => false,
            "message" => "Phone number already exists."
        ]);

        exit;
    }

    /* ==========================================================
       DUPLICATE EMAIL
    ========================================================== */

    if ($email !== "") {

        $checkEmail = $pdo->prepare("
            SELECT employee_id
            FROM employees
            WHERE email = ?
            LIMIT 1
        ");

        $checkEmail->execute([$email]);

        if ($checkEmail->fetch()) {

            echo json_encode([
                "success" => false,
                "message" => "Email already exists."
            ]);

            exit;
        }

    }

    /* ==========================================================
       INSERT
    ========================================================== */

    $insert = $pdo->prepare("
        INSERT INTO employees
        (
            full_name,
            phone,
            email,
            address,
            joining_date,
            salary,
            role,
            status
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?, ?
        )
    ");

    $insert->execute([
        $fullName,
        $phone,
        $email,
        $address,
        $joiningDate,
        $salary,
        $role,
        $status
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Employee added successfully.",
        "employee_id" => $pdo->lastInsertId()
    ]);

}
catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to add employee.",
        "error" => $exception->getMessage()
    ]);

}