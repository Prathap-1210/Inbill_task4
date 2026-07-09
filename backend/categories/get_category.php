<?php

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";

$response = [
    "success" => false,
    "message" => "",
    "category" => null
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
   CATEGORY ID
========================================================== */

$categoryId = intval($_GET["id"] ?? 0);

if ($categoryId <= 0) {

    $response["message"] = "Invalid category ID.";

    echo json_encode($response);

    exit;

}

/* ==========================================================
   FETCH CATEGORY
========================================================== */

try {

    $stmt = $pdo->prepare("
        SELECT
            category_id,
            category_name,
            description,
            image,
            status,
            created_at
        FROM categories
        WHERE category_id = ?
        LIMIT 1
    ");

    $stmt->execute([$categoryId]);

    $category = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$category) {

        $response["message"] = "Category not found.";

        echo json_encode($response);

        exit;

    }

    $response["success"] = true;

    $response["message"] = "Category fetched successfully.";

    $response["category"] = $category;

} catch (PDOException $e) {

    $response["message"] = $e->getMessage();

}

/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode($response);

exit;

?>