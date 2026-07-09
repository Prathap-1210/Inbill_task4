<?php

/* ==========================================================
   INBILL
   DELETE PRODUCT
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
   REQUEST METHOD
========================================================== */

if($_SERVER["REQUEST_METHOD"] !== "POST"){

    echo json_encode([
        "success"=>false,
        "message"=>"Invalid Request."
    ]);

    exit();

}

/* ==========================================================
   PRODUCT ID
========================================================== */

$productId = intval($_POST["product_id"] ?? 0);

if($productId <= 0){

    echo json_encode([
        "success"=>false,
        "message"=>"Invalid Product ID."
    ]);

    exit();

}

/* ==========================================================
   CHECK PRODUCT
========================================================== */

$check = $conn->prepare("
SELECT image
FROM products
WHERE product_id = ?
LIMIT 1
");

$check->execute([$productId]);

$product = $check->fetch(PDO::FETCH_ASSOC);

if(!$product){

    echo json_encode([
        "success"=>false,
        "message"=>"Product not found."
    ]);

    exit();

}

/* ==========================================================
   DELETE PRODUCT
========================================================== */

$stmt = $conn->prepare("
DELETE FROM products
WHERE product_id = ?
");

$result = $stmt->execute([$productId]);

/* ==========================================================
   DELETE IMAGE
========================================================== */

if(

    $result

    &&

    !empty($product["image"])

    &&

    $product["image"] !== "default-product.png"

){

    $imagePath = "../../assets/images/products/".$product["image"];

    if(file_exists($imagePath)){

        unlink($imagePath);

    }

}

/* ==========================================================
   RESPONSE
========================================================== */

if($result){

    echo json_encode([

        "success"=>true,

        "message"=>"Product Deleted Successfully."

    ]);

}else{

    echo json_encode([

        "success"=>false,

        "message"=>"Unable To Delete Product."

    ]);

}

?>