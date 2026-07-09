<?php

declare(strict_types=1);

/* ==========================================================
   INBILL
   EXPORT BILLS
========================================================== */

session_start();

require_once "../config/database.php";

/* ==========================================================
   AUTHENTICATION
========================================================== */

if (!isset($_SESSION["user_id"])) {

    http_response_code(401);

    exit("Unauthorized access.");

}

/* ==========================================================
   REQUEST METHOD
========================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "GET") {

    http_response_code(405);

    exit("Invalid request method.");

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

    /* ==========================================================
       EXPORT HEADERS
    ========================================================== */

    header("Content-Type: text/csv");

    header(

        "Content-Disposition: attachment; filename=\"Bills_" .

        date("Ymd_His") .

        ".csv\""

    );

    $output = fopen("php://output", "w");

    fputcsv($output, [

        "Bill ID",

        "Invoice",

        "Customer",

        "Cashier",

        "Subtotal",

        "Discount",

        "Tax",

        "Total",

        "Amount Received",

        "Balance",

        "Payment Method",

        "Created At"

    ]);

    /* ==========================================================
       FETCH BILLS
    ========================================================== */

    $query = $conn->query(

        "SELECT

            bill_id,

            invoice_number,

            customer_name,

            cashier_id,

            subtotal,

            discount,

            tax,

            total,

            amount_received,

            balance,

            payment_method,

            created_at

        FROM bills

        ORDER BY created_at DESC"

    );

    $bills = $query->fetchAll(PDO::FETCH_ASSOC);

    