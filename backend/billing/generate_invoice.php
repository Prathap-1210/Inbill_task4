<?php

declare(strict_types=1);

/* ==========================================================
   INBILL
   GENERATE INVOICE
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
       GET LATEST INVOICE
    ========================================================== */

    $invoiceQuery = $conn->query(

        "SELECT

            invoice_number

         FROM bills

         ORDER BY bill_id DESC

         LIMIT 1"

    );

    $lastInvoice = $invoiceQuery->fetch(PDO::FETCH_ASSOC);

    if (!$lastInvoice) {

        $invoiceNumber = "INV-000001";

    } else {

        $lastNumber = (int)substr(

            $lastInvoice["invoice_number"],

            4

        );

        $invoiceNumber = sprintf(

            "INV-%06d",

            $lastNumber + 1

        );

    }

        /* ==========================================================
       VERIFY UNIQUE INVOICE
    ========================================================== */

    $checkQuery = $conn->prepare(

        "SELECT

            COUNT(*) AS total

         FROM bills

         WHERE invoice_number = ?"

    );

    $checkQuery->execute([

        $invoiceNumber

    ]);

    $exists = (int)$checkQuery->fetch(PDO::FETCH_ASSOC)["total"];

    if ($exists > 0) {

        throw new Exception(

            "Failed to generate a unique invoice number."

        );

    }

    /* ==========================================================
       SUCCESS RESPONSE
    ========================================================== */

    echo json_encode([

        "success" => true,

        "message" => "Invoice number generated successfully.",

        "data" => [

            "invoice_number" => $invoiceNumber,

            "generated_at" => date("Y-m-d H:i:s")

        ]

    ]);

}

/* ==========================================================
   DATABASE ERROR
========================================================== */

catch (PDOException $e) {

    error_log(

        "[Generate Invoice] " . $e->getMessage()

    );

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Failed to generate invoice number."

    ]);

}

/* ==========================================================
   GENERAL ERROR
========================================================== */

catch (Exception $e) {

    error_log(

        "[Generate Invoice] " . $e->getMessage()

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