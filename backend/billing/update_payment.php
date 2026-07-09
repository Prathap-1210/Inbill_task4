<?php

declare(strict_types=1);

/* ==========================================================
   INBILL
   UPDATE PAYMENT
========================================================== */

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";

/* ==========================================================
   REQUEST METHOD
========================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([

        "success" => false,

        "message" => "Invalid request method."

    ]);

    exit;

}

/* ==========================================================
   AUTHENTICATION
========================================================== */

if (!isset($_SESSION["user_id"])) {

    http_response_code(401);

    echo json_encode([

        "success" => false,

        "message" => "Unauthorized access."

    ]);

    exit;

}

/* ==========================================================
   DATABASE CONNECTION
========================================================== */

try {

    $database = new Database();

    $conn = $database->connect();

    $conn->setAttribute(

        PDO::ATTR_ERRMODE,

        PDO::ERRMODE_EXCEPTION

    );

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Database connection failed."

    ]);

    exit;

}

/* ==========================================================
   RECEIVE REQUEST
========================================================== */

$input = file_get_contents("php://input");

$data = json_decode($input, true);

if (!is_array($data)) {

    http_response_code(400);

    echo json_encode([

        "success" => false,

        "message" => "Invalid request."

    ]);

    exit;

}

/* ==========================================================
   REQUIRED FIELDS
========================================================== */

$required = [

    "bill_id",

    "amount_received",

    "payment_method"

];

foreach ($required as $field) {

    if (!isset($data[$field])) {

        http_response_code(400);

        echo json_encode([

            "success" => false,

            "message" => "Missing field: " . $field

        ]);

        exit;

    }

}

/* ==========================================================
   VARIABLES
========================================================== */

$billId = (int)$data["bill_id"];

$amountReceived = (float)$data["amount_received"];

$paymentMethod = trim($data["payment_method"]);

$allowedMethods = [

    "Cash",

    "Card",

    "UPI",

    "Mixed"

];

if (!in_array($paymentMethod, $allowedMethods, true)) {

    throw new Exception("Invalid payment method.");

}

if ($billId <= 0) {

    throw new Exception("Invalid bill ID.");

}

if ($amountReceived < 0) {

    throw new Exception("Invalid payment amount.");

}

/* ==========================================================
   START TRANSACTION
========================================================== */

$conn->beginTransaction();

/* ==========================================================
   FETCH BILL
========================================================== */

$billQuery = $conn->prepare(

    "SELECT

        bill_id,

        total,

        amount_received,

        balance

     FROM bills

     WHERE bill_id = ?

     LIMIT 1"

);

$billQuery->execute([

    $billId

]);

$bill = $billQuery->fetch(PDO::FETCH_ASSOC);

if (!$bill) {

    throw new Exception("Bill not found.");

}

$total = (float)$bill["total"];

/* ==========================================================
   CALCULATE BALANCE
========================================================== */

$balance = $amountReceived - $total;

/* ==========================================================
   UPDATE PAYMENT
========================================================== */

$updateQuery = $conn->prepare(

    "UPDATE bills

     SET

        amount_received = ?,

        balance = ?,

        payment_method = ?

     WHERE bill_id = ?"

);

$updateQuery->execute([

    $amountReceived,

    $balance,

    $paymentMethod,

    $billId

]);

/* ==========================================================
   COMMIT TRANSACTION
========================================================== */

$conn->commit();

/* ==========================================================
   SUCCESS RESPONSE
========================================================== */

echo json_encode([

    "success" => true,

    "message" => "Payment updated successfully.",

    "data" => [

        "bill_id" => $billId,

        "total" => round($total, 2),

        "amount_received" => round($amountReceived, 2),

        "balance" => round($balance, 2),

        "payment_method" => $paymentMethod

    ]

]);

}

/* ==========================================================
   GENERAL ERROR
========================================================== */

catch (Exception $e) {

    if ($conn->inTransaction()) {

        $conn->rollBack();

    }

    error_log(

        "[Update Payment] " . $e->getMessage()

    );

    http_response_code(400);

    echo json_encode([

        "success" => false,

        "message" => $e->getMessage()

    ]);

}

/* ==========================================================
   DATABASE ERROR
========================================================== */

catch (PDOException $e) {

    if ($conn->inTransaction()) {

        $conn->rollBack();

    }

    error_log(

        "[Update Payment] " . $e->getMessage()

    );

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Database transaction failed."

    ]);

}

/* ==========================================================
   END OF FILE
========================================================== */