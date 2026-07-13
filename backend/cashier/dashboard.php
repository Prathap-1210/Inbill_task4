<?php
/* ==========================================================
   InBill
   Cashier Dashboard API
========================================================== */

declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

try {

    /* ==========================================================
       TODAY'S SALES
    ========================================================== */

    $salesQuery = $pdo->query("
        SELECT IFNULL(SUM(total),0) AS today_sales
        FROM bills
        WHERE DATE(created_at)=CURDATE()
    ");

    $todaySales = $salesQuery->fetch(PDO::FETCH_ASSOC);

    /* ==========================================================
       TODAY'S BILLS
    ========================================================== */

    $billsQuery = $pdo->query("
        SELECT COUNT(*) AS today_bills
        FROM bills
        WHERE DATE(created_at)=CURDATE()
    ");

    $todayBills = $billsQuery->fetch(PDO::FETCH_ASSOC);

    /* ==========================================================
       PRODUCTS SOLD TODAY
    ========================================================== */

    $productsQuery = $pdo->query("
        SELECT IFNULL(SUM(quantity),0) AS products_sold
        FROM bill_items
        WHERE DATE(created_at)=CURDATE()
    ");

    $productsSold = $productsQuery->fetch(PDO::FETCH_ASSOC);

    /* ==========================================================
       ACTIVE CASHIERS
    ========================================================== */

    $cashierQuery = $pdo->query("
        SELECT COUNT(*) AS active_cashiers
        FROM users
        WHERE role='cashier'
        AND status='active'
    ");

    $cashiers = $cashierQuery->fetch(PDO::FETCH_ASSOC);

    /* ==========================================================
       RESPONSE
    ========================================================== */

    echo json_encode([
        "success" => true,
        "message" => "Cashier dashboard loaded successfully.",
        "data" => [
            "today_sales" => (float)$todaySales["today_sales"],
            "today_bills" => (int)$todayBills["today_bills"],
            "products_sold" => (int)$productsSold["products_sold"],
            "active_cashiers" => (int)$cashiers["active_cashiers"]
        ]
    ]);

} catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load dashboard.",
        "error" => $exception->getMessage()
    ]);

}