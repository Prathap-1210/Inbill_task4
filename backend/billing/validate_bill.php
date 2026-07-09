<?php

declare(strict_types=1);

/* ==========================================================
   INBILL
   VALIDATE BILL
========================================================== */

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";

/* ==========================================================
   REQUEST METHOD
========================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "GET") {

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
   VALIDATE BILL ID
========================================================== */

if (

    !isset($_GET["bill_id"]) ||

    !is_numeric($_GET["bill_id"])

) {

    http_response_code(400);

    echo json_encode([

        "success" => false,

        "message" => "Invalid bill ID."

    ]);

    exit;

}

$billId = (int)$_GET["bill_id"];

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

    /* ==========================================================
       VERIFY BILL
    ========================================================== */

    $billQuery = $conn->prepare(

        "SELECT

            bill_id,
            invoice_number,
            subtotal,
            discount,
            tax,
            total,
            amount_received,
            balance,
            payment_method,
            created_at

        FROM bills

        WHERE bill_id = ?

        LIMIT 1"

    );

    $billQuery->execute([

        $billId

    ]);

    $bill = $billQuery->fetch(PDO::FETCH_ASSOC);

    if (!$bill) {

        throw new Exception(

            "Bill not found."

        );

    }

    /* ==========================================================
       VERIFY BILL ITEMS
    ========================================================== */

    $itemQuery = $conn->prepare(

        "SELECT

            COUNT(*) AS total_items,

            COALESCE(SUM(subtotal),0) AS item_total

        FROM bill_items

        WHERE bill_id = ?"

    );

    $itemQuery->execute([

        $billId

    ]);

    $items = $itemQuery->fetch(PDO::FETCH_ASSOC);

    if ((int)$items["total_items"] === 0) {

        throw new Exception(

            "Bill contains no items."

        );

    }

    $calculatedTotal =

        (float)$items["item_total"]

        -

        (float)$bill["discount"]

        +

        (float)$bill["tax"];

            /* ==========================================================
       VALIDATE TOTAL
    ========================================================== */

    if (

        abs(

            $calculatedTotal -

            (float)$bill["total"]

        ) > 0.01

    ) {

        throw new Exception(

            "Bill total validation failed."

        );

    }

    /* ==========================================================
       SUCCESS RESPONSE
    ========================================================== */

    echo json_encode([

        "success" => true,

        "message" => "Bill validation successful.",

        "data" => [

            "bill_id" => (int)$bill["bill_id"],

            "invoice_number" => $bill["invoice_number"],

            "total_items" => (int)$items["total_items"],

            "subtotal" => round((float)$bill["subtotal"], 2),

            "discount" => round((float)$bill["discount"], 2),

            "tax" => round((float)$bill["tax"], 2),

            "calculated_total" => round($calculatedTotal, 2),

            "stored_total" => round((float)$bill["total"], 2),

            "amount_received" => round((float)$bill["amount_received"], 2),

            "balance" => round((float)$bill["balance"], 2),

            "payment_method" => $bill["payment_method"],

            "created_at" => $bill["created_at"]

        ]

    ]);

}

/* ==========================================================
   DATABASE ERROR
========================================================== */

catch (PDOException $e) {

    error_log(

        "[Validate Bill] " . $e->getMessage()

    );

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Database validation failed."

    ]);

}

/* ==========================================================
   GENERAL ERROR
========================================================== */

catch (Exception $e) {

    error_log(

        "[Validate Bill] " . $e->getMessage()

    );

    http_response_code(400);

    echo json_encode([

        "success" => false,

        "message" => $e->getMessage()

    ]);

}

/* ==========================================================
   END OF FILE
========================================================== */