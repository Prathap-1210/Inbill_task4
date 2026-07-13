<?php
/* ==========================================================
   InBill
   Cashier Bill History
   Version : 1.0
========================================================== */

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

try {

    // TODO: Replace with logged-in cashier ID after authentication
    $cashierId = 2;

    $stmt = $pdo->prepare("
        SELECT
            b.bill_id,
            b.invoice_number,
            b.customer_name,
            b.subtotal,
            b.discount,
            b.tax,
            b.total,
            b.amount_received,
            b.balance,
            b.payment_method,
            b.created_at,
            COUNT(bi.item_id) AS total_items
        FROM bills b
        LEFT JOIN bill_items bi
            ON b.bill_id = bi.bill_id
        WHERE b.cashier_id = ?
        GROUP BY b.bill_id
        ORDER BY b.created_at DESC
    ");

    $stmt->execute([$cashierId]);

    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "message" => "Billing history loaded successfully.",
        "count" => count($history),
        "data" => $history
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load billing history.",
        "error" => $e->getMessage()
    ]);

}