<?php
/* ==========================================================
   InBill
   Low Stock Products API
========================================================== */

declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

try {

    $stmt = $pdo->prepare("
        SELECT
            product_id,
            product_name,
            category_id,
            stock,
            selling_price
        FROM products
        WHERE stock <= 10
        ORDER BY stock ASC, product_name ASC
    ");

    $stmt->execute();

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "message" => "Low stock products retrieved successfully.",
        "count" => count($products),
        "data" => $products
    ]);

} catch (PDOException $exception) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve low stock products.",
        "error" => $exception->getMessage()
    ]);

}