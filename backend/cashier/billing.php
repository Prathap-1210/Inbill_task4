<?php
/* ==========================================================
   InBill
   Cashier Billing
   Version : 1.0
========================================================== */

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

try {

    // Fetch available products
    $productStmt = $pdo->query("
        SELECT
            product_id,
            product_name,
            barcode,
            selling_price,
            stock,
            status
        FROM products
        WHERE status != 'Out of Stock'
        ORDER BY product_name ASC
    ");

    $products = $productStmt->fetchAll(PDO::FETCH_ASSOC);

    // Payment methods
    $paymentMethods = [
        "Cash",
        "Card",
        "UPI"
    ];

    // Generate next invoice number
    $invoiceStmt = $pdo->query("
        SELECT invoice_number
        FROM bills
        ORDER BY bill_id DESC
        LIMIT 1
    ");

    $lastInvoice = $invoiceStmt->fetch(PDO::FETCH_ASSOC);

    if ($lastInvoice && !empty($lastInvoice['invoice_number'])) {

        $number = (int) preg_replace('/[^0-9]/', '', $lastInvoice['invoice_number']);
        $nextInvoice = "INV" . str_pad($number + 1, 5, "0", STR_PAD_LEFT);

    } else {

        $nextInvoice = "INV00001";

    }

    echo json_encode([
        "success" => true,
        "message" => "Billing data loaded successfully.",
        "data" => [
            "invoice_number" => $nextInvoice,
            "payment_methods" => $paymentMethods,
            "products" => $products
        ]
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load billing data.",
        "error" => $e->getMessage()
    ]);

}