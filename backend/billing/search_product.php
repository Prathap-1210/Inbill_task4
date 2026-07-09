<?php

/* ==========================================================
   INBILL
   SEARCH PRODUCT
========================================================== */

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";

/* ==========================================================
   AUTHENTICATION
========================================================== */

if(!isset($_SESSION["user_id"])){

    echo json_encode([

        "success"=>false,

        "message"=>"Unauthorized Access."

    ]);

    exit;

}

/* ==========================================================
   DATABASE
========================================================== */

try{

    $database=new Database();

    $conn=$database->connect();

    $conn->setAttribute(

        PDO::ATTR_ERRMODE,

        PDO::ERRMODE_EXCEPTION

    );

}catch(PDOException $e){

    echo json_encode([

        "success"=>false,

        "message"=>"Database Connection Failed."

    ]);

    exit;

}

/* ==========================================================
   SEARCH KEYWORD
========================================================== */

$keyword="";

if(isset($_GET["q"])){

    $keyword=trim($_GET["q"]);

}

if($keyword===""){

    echo json_encode([

        "success"=>false,

        "message"=>"Search keyword missing."

    ]);

    exit;

}

/* ==========================================================
   SEARCH PRODUCTS
========================================================== */

try{

    $query=$conn->prepare(

    "SELECT

        p.product_id,

        p.product_name,

        p.barcode,

        p.selling_price,

        p.stock,

        p.minimum_stock,

        p.status,

        c.category_name

    FROM products p

    LEFT JOIN categories c

        ON c.category_id=p.category_id

    WHERE

        p.product_name LIKE ?

        OR p.barcode LIKE ?

        OR c.category_name LIKE ?

    ORDER BY p.product_name ASC

    LIMIT 25"

    );

    $search="%".$keyword."%";

    $query->execute([

        $search,

        $search,

        $search

    ]);

    $products=[];

    while($row=$query->fetch(PDO::FETCH_ASSOC)){

        $products[]=[

            "product_id"=>$row["product_id"],

            "product_name"=>$row["product_name"],

            "barcode"=>$row["barcode"],

            "category_name"=>$row["category_name"],

            "selling_price"=>$row["selling_price"],

            "stock"=>$row["stock"],

            "minimum_stock"=>$row["minimum_stock"],

            "status"=>$row["status"]

        ];

    }

    /* ==========================================================
   RESPONSE
========================================================== */

    echo json_encode([

        "success"=>true,

        "count"=>count($products),

        "products"=>$products

    ]);

}

/* ==========================================================
   ERROR HANDLING
========================================================== */

catch(PDOException $e){

    error_log(

        "[Search Product] ".$e->getMessage()

    );

    echo json_encode([

        "success"=>false,

        "message"=>"Unable to search products."

    ]);

}

catch(Exception $e){

    error_log(

        "[Search Product] ".$e->getMessage()

    );

    echo json_encode([

        "success"=>false,

        "message"=>$e->getMessage()

    ]);

}

/* ==========================================================
   END OF FILE
========================================================== */