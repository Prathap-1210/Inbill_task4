<?php
/* ==========================================================
   InBill
   Recent Bills API
========================================================== */

declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

try {

    $stmt = $pdo->prepare("
        SELECT
            bill_id,
            invoice_number,
            customer_name,
            total,
            payment_method,
            created_at
        FROM bills
        ORDER BY created_at DESC
        LIMIT 10
    ");

    $stmt->execute();

    $bills = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "message" => "Recent bills retrieved successfully.",
        "count" => count($bills),
        "data" => $bills
    ]);

} catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve recent bills.",
        "error" => $exception->getMessage()
    ]);

}