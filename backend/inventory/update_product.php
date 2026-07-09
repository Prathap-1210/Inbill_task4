<?php

/* ==========================================================
   INBILL
   UPDATE PRODUCT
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
   RECEIVE DATA
========================================================== */

$productId = intval($_POST["product_id"] ?? 0);
$productName = trim($_POST["product_name"] ?? "");
$categoryId = intval($_POST["category_id"] ?? 0);
$barcode = trim($_POST["barcode"] ?? "");
$buyingPrice = floatval($_POST["buying_price"] ?? 0);
$sellingPrice = floatval($_POST["selling_price"] ?? 0);
$stock = intval($_POST["stock"] ?? 0);
$minimumStock = intval($_POST["minimum_stock"] ?? 0);

/* ==========================================================
   VALIDATION
========================================================== */

if($productId <= 0){

    echo json_encode([
        "success"=>false,
        "message"=>"Invalid Product ID."
    ]);

    exit();

}

if($productName==""){

    echo json_encode([
        "success"=>false,
        "message"=>"Product name is required."
    ]);

    exit();

}

if($categoryId<=0){

    echo json_encode([
        "success"=>false,
        "message"=>"Please select a category."
    ]);

    exit();

}

/* ==========================================================
   DUPLICATE BARCODE CHECK
========================================================== */

if($barcode!=""){

    $check = $conn->prepare("
        SELECT product_id
        FROM products
        WHERE barcode=?
        AND product_id!=?
    ");

    $check->execute([$barcode,$productId]);

    if($check->rowCount()>0){

        echo json_encode([
            "success"=>false,
            "message"=>"Barcode already exists."
        ]);

        exit();

    }

}

/* ==========================================================
   AUTO STATUS
========================================================== */

$status = "In Stock";

if($stock == 0){

    $status = "Out Of Stock";

}
elseif($stock <= $minimumStock){

    $status = "Low Stock";

}

/* ==========================================================
   UPDATE
========================================================== */

$sql = "

UPDATE products

SET

category_id=?,

product_name=?,

barcode=?,

buying_price=?,

selling_price=?,

stock=?,

minimum_stock=?,

status=?

WHERE product_id=?

";

$stmt = $conn->prepare($sql);

$result = $stmt->execute([

$categoryId,

$productName,

$barcode,

$buyingPrice,

$sellingPrice,

$stock,

$minimumStock,

$status,

$productId

]);

/* ==========================================================
   RESPONSE
========================================================== */

if($result){

    echo json_encode([

        "success"=>true,

        "message"=>"Product Updated Successfully."

    ]);

}else{

    echo json_encode([

        "success"=>false,

        "message"=>"Unable To Update Product."

    ]);

}