<?php
/* ==========================================================
   InBill
   Employee Management
   Edit Employee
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
   GET INPUT
========================================================== */

$employeeId  = (int)($_POST["employee_id"] ?? 0);

$fullName    = trim($_POST["full_name"] ?? "");

$phone       = trim($_POST["phone"] ?? "");

$email       = trim($_POST["email"] ?? "");

$address      = trim($_POST["address"] ?? "");

$joiningDate = trim($_POST["joining_date"] ?? "");

$salary       = trim($_POST["salary"] ?? "");

$role         = trim($_POST["role"] ?? "");

$status       = trim($_POST["status"] ?? "");

/* ==========================================================
   VALIDATION
========================================================== */

if(

    $employeeId <= 0 ||

    $fullName==="" ||

    $phone==="" ||

    $joiningDate==="" ||

    $salary==="" ||

    $role==="" ||

    $status===""

){

    echo json_encode([

        "success"=>false,

        "message"=>"Please fill all required fields."

    ]);

    exit;

}

try{

/* ==========================================================
   CHECK EMPLOYEE EXISTS
========================================================== */

$check=$pdo->prepare("

SELECT employee_id

FROM employees

WHERE employee_id=?

LIMIT 1

");

$check->execute([$employeeId]);

if(!$check->fetch()){

    echo json_encode([

        "success"=>false,

        "message"=>"Employee not found."

    ]);

    exit;

}

/* ==========================================================
   DUPLICATE PHONE
========================================================== */

$phoneCheck=$pdo->prepare("

SELECT employee_id

FROM employees

WHERE phone=?

AND employee_id<>?

LIMIT 1

");

$phoneCheck->execute([

    $phone,

    $employeeId

]);

if($phoneCheck->fetch()){

    echo json_encode([

        "success"=>false,

        "message"=>"Phone number already exists."

    ]);

    exit;

}

/* ==========================================================
   DUPLICATE EMAIL
========================================================== */

if($email!==""){

$emailCheck=$pdo->prepare("

SELECT employee_id

FROM employees

WHERE email=?

AND employee_id<>?

LIMIT 1

");

$emailCheck->execute([

    $email,

    $employeeId

]);

if($emailCheck->fetch()){

    echo json_encode([

        "success"=>false,

        "message"=>"Email already exists."

    ]);

    exit;

}

}

/* ==========================================================
   UPDATE
========================================================== */

$update=$pdo->prepare("

UPDATE employees

SET

full_name=?,

phone=?,

email=?,

address=?,

joining_date=?,

salary=?,

role=?,

status=?

WHERE employee_id=?

");

$update->execute([

    $fullName,

    $phone,

    $email,

    $address,

    $joiningDate,

    $salary,

    $role,

    $status,

    $employeeId

]);

echo json_encode([

    "success"=>true,

    "message"=>"Employee updated successfully."

]);

}
catch(PDOException $exception){

http_response_code(500);

echo json_encode([

"success"=>false,

"message"=>"Unable to update employee.",

"error"=>$exception->getMessage()

]);

}