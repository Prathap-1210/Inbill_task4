<?php

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";

$response = [
    "success" => false,
    "message" => ""
];

/* ==========================================================
   REQUEST VALIDATION
========================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    $response["message"] = "Invalid request.";

    echo json_encode($response);

    exit;

}

/* ==========================================================
   INPUT
========================================================== */

$categoryId = intval($_POST["category_id"] ?? 0);

if ($categoryId <= 0) {

    $response["message"] = "Invalid category.";

    echo json_encode($response);

    exit;

}

/* ==========================================================
   CHECK CATEGORY
========================================================== */

$stmt = $pdo->prepare("
SELECT *
FROM categories
WHERE category_id=?
");

$stmt->execute([$categoryId]);

$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {

    $response["message"] = "Category not found.";

    echo json_encode($response);

    exit;

}

/* ==========================================================
   CHECK PRODUCTS
========================================================== */

$stmt = $pdo->prepare("
SELECT COUNT(*)
FROM products
WHERE category_id=?
");

$stmt->execute([$categoryId]);

$productCount = $stmt->fetchColumn();

if ($productCount > 0) {

    $response["message"] =
        "This category contains products and cannot be deleted.";

    echo json_encode($response);

    exit;

}

/* ==========================================================
   DELETE IMAGE
========================================================== */

if (

    $category["image"] != "default-category.png"

    &&

    file_exists(

        "../../assets/images/categories/" .

        $category["image"]

    )

){

    unlink(

        "../../assets/images/categories/" .

        $category["image"]

    );

}

/* ==========================================================
   DELETE CATEGORY
========================================================== */

try{

    $stmt = $pdo->prepare("
    DELETE FROM categories
    WHERE category_id=?
    ");

    $stmt->execute([$categoryId]);

    $response["success"] = true;

    $response["message"] =
        "Category deleted successfully.";

}catch(PDOException $e){

    $response["message"] = $e->getMessage();

}

/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode($response);

exit;

?>