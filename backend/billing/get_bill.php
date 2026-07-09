<?php

/* ==========================================================
   INBILL
   GET BILL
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
   VALIDATE BILL ID
========================================================== */

if(

    !isset($_GET["id"])

){

    echo json_encode([

        "success"=>false,

        "message"=>"Bill ID Missing."

    ]);

    exit;

}

$billId=(int)$_GET["id"];

if($billId<=0){

    echo json_encode([

        "success"=>false,

        "message"=>"Invalid Bill ID."

    ]);

    exit;

}

/* ==========================================================
   FETCH BILL
========================================================== */

try{

    $billQuery=$conn->prepare(

    "SELECT

        b.*,

        u.full_name AS cashier_name

    FROM bills b

    LEFT JOIN users u

    ON u.user_id=b.cashier_id

    WHERE b.bill_id=?"

    );

    $billQuery->execute([

        $billId

    ]);

    if(

        $billQuery->rowCount()==0

    ){

        echo json_encode([

            "success"=>false,

            "message"=>"Bill Not Found."

        ]);

        exit;

    }

    $bill=$billQuery->fetch(

        PDO::FETCH_ASSOC

    );

    /* ==========================================================
   FETCH BILL ITEMS
========================================================== */

    $itemsQuery=$conn->prepare(

    "SELECT

        bi.item_id,

        bi.product_id,

        p.product_name,

        p.barcode,

        bi.quantity,

        bi.price,

        bi.subtotal

    FROM bill_items bi

    INNER JOIN products p

        ON p.product_id=bi.product_id

    WHERE bi.bill_id=?

    ORDER BY bi.item_id ASC"

    );

    $itemsQuery->execute([

        $billId

    ]);

    $items=[];

    while(

        $row=$itemsQuery->fetch(PDO::FETCH_ASSOC)

    ){

        $items[]=[

            "item_id"=>$row["item_id"],

            "product_id"=>$row["product_id"],

            "product_name"=>$row["product_name"],

            "barcode"=>$row["barcode"],

            "quantity"=>$row["quantity"],

            "price"=>$row["price"],

            "subtotal"=>$row["subtotal"]

        ];

    }

/* ==========================================================
   BUILD RESPONSE
========================================================== */

    $response=[

        "success"=>true,

        "bill"=>[

            "bill_id"=>$bill["bill_id"],

            "invoice_number"=>$bill["invoice_number"],

            "cashier_id"=>$bill["cashier_id"],

            "cashier_name"=>$bill["cashier_name"],

            "customer_name"=>$bill["customer_name"],

            "subtotal"=>$bill["subtotal"],

            "discount"=>$bill["discount"],

            "tax"=>$bill["tax"],

            "total"=>$bill["total"],

            "amount_received"=>$bill["amount_received"],

            "balance"=>$bill["balance"],

            "payment_method"=>$bill["payment_method"],

            "notes"=>$bill["notes"],

            "created_at"=>$bill["created_at"]

        ],

        "items"=>$items

    ];

    echo json_encode(

        $response,

        JSON_PRETTY_PRINT

    );

}

/* ==========================================================
   ERROR HANDLING
========================================================== */

catch(PDOException $e){

    error_log(

        "[Get Bill] ".$e->getMessage()

    );

    echo json_encode([

        "success"=>false,

        "message"=>"Unable to retrieve bill."

    ]);

}

catch(Exception $e){

    error_log(

        "[Get Bill] ".$e->getMessage()

    );

    echo json_encode([

        "success"=>false,

        "message"=>$e->getMessage()

    ]);

}

/* ==========================================================
   END OF FILE
========================================================== */