<?php

/* ==========================================================
   INBILL
   GET PRODUCT BY ID
========================================================== */

header("Content-Type: application/json");

require_once "../config/database.php";

/* ==========================================================
   DATABASE CONNECTION
========================================================== */

try{

    $db = new Database();
    $conn = $db->connect();

}catch(Exception $e){

    echo json_encode([
        "success"=>false,
        "message"=>"Database Connection Failed."
    ]);

    exit();

}

/* ==========================================================
   VALIDATE PRODUCT ID
========================================================== */

$productId = intval($_GET["id"] ?? 0);

if($productId <= 0){

    echo json_encode([
        "success"=>false,
        "message"=>"Invalid Product ID."
    ]);

    exit();

}

/* ==========================================================
   FETCH PRODUCT
========================================================== */

$sql = "

SELECT

    product_id,
    category_id,
    product_name,
    barcode,
    image,
    buying_price,
    selling_price,
    stock,
    minimum_stock,
    status,
    created_at

FROM products

WHERE product_id = ?

LIMIT 1

";

$stmt = $conn->prepare($sql);
$stmt->execute([$productId]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

/* ==========================================================
   RESPONSE
========================================================== */

if($product){

    echo json_encode([

        "success" => true,

        "product" => $product

    ]);

}else{

    echo json_encode([

        "success" => false,

        "message" => "Product not found."

    ]);

}