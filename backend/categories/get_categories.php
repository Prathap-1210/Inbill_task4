<?php

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";

$response = [
    "success" => false,
    "message" => "",
    "categories" => []
];

/* ==========================================================
   REQUEST VALIDATION
========================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "GET") {

    $response["message"] = "Invalid request.";

    echo json_encode($response);

    exit;

}

/* ==========================================================
   FETCH ALL CATEGORIES
========================================================== */

try {

    $stmt = $pdo->prepare("
        SELECT

            c.category_id,
            c.category_name,
            c.description,
            c.image,
            c.status,
            c.created_at,

            (
                SELECT COUNT(*)
                FROM products p
                WHERE p.category_id = c.category_id
            ) AS total_products

        FROM categories c

        ORDER BY c.category_name ASC
    ");

    $stmt->execute();

    $response["categories"] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response["success"] = true;

    $response["message"] = "Categories fetched successfully.";

} catch (PDOException $e) {

    $response["message"] = $e->getMessage();

}

/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode($response);

exit;

?>