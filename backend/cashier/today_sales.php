<?php
/* ==========================================================
   InBill
   Today's Sales API
========================================================== */

declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

try {

    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) AS total_bills,
            IFNULL(SUM(total),0) AS total_sales,
            IFNULL(SUM(discount),0) AS total_discount,
            IFNULL(SUM(tax),0) AS total_tax
        FROM bills
        WHERE DATE(created_at)=CURDATE()
    ");

    $stmt->execute();

    $sales = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "message" => "Today's sales retrieved successfully.",
        "data" => [
            "total_bills"     => (int)$sales["total_bills"],
            "total_sales"     => (float)$sales["total_sales"],
            "total_discount"  => (float)$sales["total_discount"],
            "total_tax"       => (float)$sales["total_tax"]
        ]
    ]);

} catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve today's sales.",
        "error" => $exception->getMessage()
    ]);

}