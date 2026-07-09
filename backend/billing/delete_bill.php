<?php

declare(strict_types=1);

/* ==========================================================
   INBILL
   DELETE BILL
========================================================== */

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";

/* ==========================================================
   REQUEST METHOD
========================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([

        "success" => false,

        "message" => "Invalid request method."

    ]);

    exit;

}

/* ==========================================================
   AUTHENTICATION
========================================================== */

if (!isset($_SESSION["user_id"])) {

    http_response_code(401);

    echo json_encode([

        "success" => false,

        "message" => "Unauthorized access."

    ]);

    exit;

}

/* ==========================================================
   RECEIVE REQUEST
========================================================== */

$input = file_get_contents("php://input");

$data = json_decode($input, true);

if (!is_array($data) || !isset($data["bill_id"])) {

    http_response_code(400);

    echo json_encode([

        "success" => false,

        "message" => "Invalid request."

    ]);

    exit;

}

$billId = (int)$data["bill_id"];

if ($billId <= 0) {

    http_response_code(400);

    echo json_encode([

        "success" => false,

        "message" => "Invalid bill ID."

    ]);

    exit;

}

/* ==========================================================
   DATABASE CONNECTION
========================================================== */

try {

    $database = new Database();

    $conn = $database->connect();

    $conn->setAttribute(

        PDO::ATTR_ERRMODE,

        PDO::ERRMODE_EXCEPTION

    );

    $conn->beginTransaction();

    /* ==========================================================
       VERIFY BILL
    ========================================================== */

    $billQuery = $conn->prepare(

        "SELECT

            bill_id

        FROM bills

        WHERE bill_id = ?

        LIMIT 1"

    );

    $billQuery->execute([

        $billId

    ]);

    if (!$billQuery->fetch(PDO::FETCH_ASSOC)) {

        throw new Exception(

            "Bill not found."

        );

    }

    /* ==========================================================
       FETCH BILL ITEMS
    ========================================================== */

    $itemQuery = $conn->prepare(

        "SELECT

            product_id,

            quantity

        FROM bill_items

        WHERE bill_id = ?"

    );

    $itemQuery->execute([

        $billId

    ]);

    $items = $itemQuery->fetchAll(PDO::FETCH_ASSOC);

    if (count($items) === 0) {

        throw new Exception(

            "No bill items found."

        );

    }

    /* ==========================================================
       PREPARE QUERIES
    ========================================================== */

    $stockQuery = $conn->prepare(

        "SELECT

            stock,

            minimum_stock

        FROM products

        WHERE product_id = ?"

    );

    $updateProduct = $conn->prepare(

        "UPDATE products

        SET

            stock = ?,

            status = ?

        WHERE product_id = ?"

    );

        /* ==========================================================
       RESTORE PRODUCT STOCK
    ========================================================== */

    foreach ($items as $item) {

        $productId = (int)$item["product_id"];

        $quantity = (int)$item["quantity"];

        $stockQuery->execute([

            $productId

        ]);

        $product = $stockQuery->fetch(PDO::FETCH_ASSOC);

        if (!$product) {

            throw new Exception(

                "Product not found."

            );

        }

        $newStock =

            (int)$product["stock"] +

            $quantity;

        if ($newStock <= 0) {

            $status = "Out of Stock";

        }

        elseif ($newStock <= (int)$product["minimum_stock"]) {

            $status = "Low Stock";

        }

        else {

            $status = "In Stock";

        }

        $updateProduct->execute([

            $newStock,

            $status,

            $productId

        ]);

    }

    /* ==========================================================
       DELETE BILL ITEMS
    ========================================================== */

    $deleteItems = $conn->prepare(

        "DELETE FROM bill_items

         WHERE bill_id = ?"

    );

    $deleteItems->execute([

        $billId

    ]);

    /* ==========================================================
       DELETE BILL
    ========================================================== */

    $deleteBill = $conn->prepare(

        "DELETE FROM bills

         WHERE bill_id = ?"

    );

    $deleteBill->execute([

        $billId

    ]);

    /* ==========================================================
       COMMIT TRANSACTION
    ========================================================== */

    $conn->commit();

    /* ==========================================================
       SUCCESS RESPONSE
    ========================================================== */

    echo json_encode([

        "success" => true,

        "message" => "Bill deleted successfully."

    ]);

}

/* ==========================================================
   DATABASE ERROR
========================================================== */

catch (PDOException $e) {

    if ($conn->inTransaction()) {

        $conn->rollBack();

    }

    error_log(

        "[Delete Bill] " . $e->getMessage()

    );

    http_response_code(500);

    echo json_encode([

        "success" => false,

        "message" => "Database transaction failed."

    ]);

}

/* ==========================================================
   GENERAL ERROR
========================================================== */

catch (Exception $e) {

    if ($conn->inTransaction()) {

        $conn->rollBack();

    }

    error_log(

        "[Delete Bill] " . $e->getMessage()

    );

    http_response_code(400);

    echo json_encode([

        "success" => false,

        "message" => $e->getMessage()

    ]);

}

/* ==========================================================
   END OF FILE
========================================================== */