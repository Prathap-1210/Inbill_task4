<?php

/* ==========================================================
   INBILL
   RECENT BILLS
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
   FETCH RECENT BILLS
========================================================== */

try{

    $query=$conn->prepare(

    "SELECT

        b.bill_id,

        b.invoice_number,

        b.customer_name,

        b.total,

        b.payment_method,

        b.created_at,

        u.full_name AS cashier_name,

        COUNT(bi.item_id) AS total_items

    FROM bills b

    LEFT JOIN users u

        ON u.user_id=b.cashier_id

    LEFT JOIN bill_items bi

        ON bi.bill_id=b.bill_id

    GROUP BY

        b.bill_id

    ORDER BY

        b.created_at DESC

    LIMIT 20"

    );

    $query->execute();

    $bills=[];

    while($row=$query->fetch(PDO::FETCH_ASSOC)){

        $bills[]=[

            "bill_id"=>$row["bill_id"],

            "invoice_number"=>$row["invoice_number"],

            "customer_name"=>$row["customer_name"],

            "cashier_name"=>$row["cashier_name"],

            "total_items"=>$row["total_items"],

            "total_amount"=>$row["total"],

            "payment_method"=>$row["payment_method"],

            "created_at"=>$row["created_at"]

        ];

    }

    /* ==========================================================
   SUCCESS RESPONSE
========================================================== */

    echo json_encode([

        "success"=>true,

        "count"=>count($bills),

        "data"=>$bills

    ]);

}

/* ==========================================================
   ERROR HANDLING
========================================================== */

catch(PDOException $e){

    error_log(

        "[Recent Bills] ".$e->getMessage()

    );

    echo json_encode([

        "success"=>false,

        "message"=>"Unable to load recent bills."

    ]);

}

catch(Exception $e){

    error_log(

        "[Recent Bills] ".$e->getMessage()

    );

    echo json_encode([

        "success"=>false,

        "message"=>$e->getMessage()

    ]);

}

/* ==========================================================
   END OF FILE
========================================================== */