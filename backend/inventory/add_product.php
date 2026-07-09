<?php

/* ==========================================================
   INBILL
   ADD PRODUCT
========================================================== */

header("Content-Type: application/json");

require_once "../config/database.php";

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

if($_SERVER["REQUEST_METHOD"]!=="POST"){

    echo json_encode([
        "success"=>false,
        "message"=>"Invalid Request."
    ]);

    exit();

}

/* ==========================================================
   RECEIVE DATA
========================================================== */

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

if($sellingPrice<=0){

    echo json_encode([
        "success"=>false,
        "message"=>"Selling price is invalid."
    ]);

    exit();

}

if($buyingPrice<0){

    echo json_encode([
        "success"=>false,
        "message"=>"Buying price is invalid."
    ]);

    exit();

}

if($stock<0){

    echo json_encode([
        "success"=>false,
        "message"=>"Stock cannot be negative."
    ]);

    exit();

}

/* ==========================================================
   CHECK DUPLICATE BARCODE
========================================================== */

if($barcode!=""){

    $check = $conn->prepare("
    SELECT product_id
    FROM products
    WHERE barcode=?
    ");

    $check->execute([$barcode]);

    if($check->rowCount()>0){

        echo json_encode([
            "success"=>false,
            "message"=>"Barcode already exists."
        ]);

        exit();

    }

}

/* ==========================================================
   STATUS
========================================================== */

$status = "In Stock";

if($stock==0){

    $status="Out Of Stock";

}

elseif($stock<=$minimumStock){

    $status="Low Stock";

}

/* ==========================================================
   IMAGE
========================================================== */

$image="default-product.png";

/* ==========================================================
   INSERT
========================================================== */

$sql = "

INSERT INTO products(

category_id,

product_name,

barcode,

image,

buying_price,

selling_price,

stock,

minimum_stock,

status

)

VALUES(

?,?,?,?,?,?,?,?,?

)

";

$stmt = $conn->prepare($sql);

$result = $stmt->execute([

$categoryId,

$productName,

$barcode,

$image,

$buyingPrice,

$sellingPrice,

$stock,

$minimumStock,

$status

]);

/* ==========================================================
   RESPONSE
========================================================== */

if($result){

    echo json_encode([

        "success"=>true,

        "message"=>"Product Added Successfully."

    ]);

}else{

    echo json_encode([

        "success"=>false,

        "message"=>"Unable To Add Product."

    ]);

}