<?php

declare(strict_types=1);

/* ==========================================================
   INBILL
   BILL STATISTICS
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
       TODAY'S SALES
    ========================================================== */

    $todaySalesQuery = $conn->query(

        "SELECT

            COUNT(*) AS total_bills,

            COALESCE(SUM(total),0) AS total_sales

         FROM bills

         WHERE DATE(created_at)=CURDATE()"

    );

    $todaySales = $todaySalesQuery->fetch(PDO::FETCH_ASSOC);

    /* ==========================================================
       MONTHLY SALES
    ========================================================== */

    $monthlySalesQuery = $conn->query(

        "SELECT

            COUNT(*) AS monthly_bills,

            COALESCE(SUM(total),0) AS monthly_sales

         FROM bills

         WHERE MONTH(created_at)=MONTH(CURDATE())

         AND YEAR(created_at)=YEAR(CURDATE())"

    );

    $monthlySales = $monthlySalesQuery->fetch(PDO::FETCH_ASSOC);

    /* ==========================================================
       AVERAGE BILL
    ========================================================== */

    $averageBillQuery = $conn->query(

        "SELECT

            COALESCE(AVG(total),0) AS average_bill

         FROM bills"

    );

    $averageBill = $averageBillQuery->fetch(PDO::FETCH_ASSOC);

    /* ==========================================================
       PAYMENT SUMMARY
    ========================================================== */

    $paymentQuery = $conn->query(

        "SELECT

            payment_method,

            COUNT(*) AS total_transactions,

            SUM(total) AS total_amount

         FROM bills

         GROUP BY payment_method"

    );

    $paymentSummary = $paymentQuery->fetchAll(PDO::FETCH_ASSOC);

    /* ==========================================================
   SUCCESS RESPONSE
========================================================== */

    echo json_encode([

        "success" => true,

        "data" => [

            "today" => [

                "bills" => (int)$todaySales["total_bills"],

                "sales" => round((float)$todaySales["total_sales"], 2)

            ],

            "month" => [

                "bills" => (int)$monthlySales["monthly_bills"],

                "sales" => round((float)$monthlySales["monthly_sales"], 2)

            ],

            "average_bill" => round(

                (float)$averageBill["average_bill"],

                2

            ),

            "payment_summary" => $paymentSummary

        ]

    ]);

}

/* ==========================================================
   DATABASE ERROR
========================================================== */

catch(PDOException $e){

    error_log(

        "[Bill Statistics] ".$e->getMessage()

    );

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Failed to load billing statistics."

    ]);

}

/* ==========================================================
   GENERAL ERROR
========================================================== */

catch(Exception $e){

    error_log(

        "[Bill Statistics] ".$e->getMessage()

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