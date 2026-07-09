<?php

declare(strict_types=1);

/* ==========================================================
   INBILL
   PRINT BILL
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
   BILL ID VALIDATION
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

$billId = (int) $_GET["bill_id"];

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

    /* ======================================================
       FETCH BILL DETAILS
    ====================================================== */

    $billQuery = $conn->prepare(

        "SELECT

            bill_id,
            invoice_number,
            cashier_id,
            customer_name,
            subtotal,
            discount,
            tax,
            total,
            amount_received,
            balance,
            payment_method,
            notes,
            created_at

         FROM bills

         WHERE bill_id = ?

         LIMIT 1"

    );

    $billQuery->execute([$billId]);

    $bill = $billQuery->fetch(PDO::FETCH_ASSOC);

    if (!$bill) {

        throw new Exception("Bill not found.");

    }

    /* ======================================================
       FETCH BILL ITEMS
    ====================================================== */

    $itemsQuery = $conn->prepare(

        "SELECT

            bi.item_id,
            bi.product_id,
            p.product_name,
            p.barcode,
            bi.quantity,
            bi.price,
            bi.subtotal

        FROM bill_items bi

        INNER JOIN products p

            ON bi.product_id = p.product_id

        WHERE bi.bill_id = ?

        ORDER BY bi.item_id ASC"

    );

    $itemsQuery->execute([$billId]);

    $items = $itemsQuery->fetchAll(PDO::FETCH_ASSOC);

        /* ==========================================================
       SUCCESS RESPONSE
    ========================================================== */

    echo json_encode([

        "success" => true,

        "message" => "Bill loaded successfully.",

        "bill" => [

            "bill_id" => (int)$bill["bill_id"],

            "invoice_number" => $bill["invoice_number"],

            "cashier_id" => (int)$bill["cashier_id"],

            "customer_name" => $bill["customer_name"],

            "subtotal" => (float)$bill["subtotal"],

            "discount" => (float)$bill["discount"],

            "tax" => (float)$bill["tax"],

            "total" => (float)$bill["total"],

            "amount_received" => (float)$bill["amount_received"],

            "balance" => (float)$bill["balance"],

            "payment_method" => $bill["payment_method"],

            "notes" => $bill["notes"],

            "created_at" => $bill["created_at"]

        ],

        "items" => $items

    ]);

}

/* ==========================================================
   DATABASE ERROR
========================================================== */

catch(PDOException $e){

    error_log(

        "[Print Bill] ".$e->getMessage()

    );

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Unable to load bill."

    ]);

}

/* ==========================================================
   GENERAL ERROR
========================================================== */

catch(Exception $e){

    error_log(

        "[Print Bill] ".$e->getMessage()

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
