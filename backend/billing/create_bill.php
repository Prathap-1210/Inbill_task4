<?php

declare(strict_types=1);

/* ==========================================================
   INBILL
   CREATE BILL
========================================================== */

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";

/* ==========================================================
   REQUEST VALIDATION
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
   DATABASE CONNECTION
========================================================== */

try {

    $database = new Database();

    $conn = $database->connect();

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);

    exit;
}

/* ==========================================================
   RECEIVE REQUEST
========================================================== */

$input = file_get_contents("php://input");

$data = json_decode($input, true);

if (!is_array($data)) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request payload."
    ]);

    exit;
}

/* ==========================================================
   REQUIRED FIELDS
========================================================== */

$required = [

    "payment_method",
    "discount",
    "gst",
    "amount_received",
    "items"

];

foreach ($required as $field) {

    if (!array_key_exists($field, $data)) {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Missing field: {$field}"
        ]);

        exit;
    }
}

/* ==========================================================
   VARIABLES
========================================================== */

$cashierId = (int) $_SESSION["user_id"];

$customerName = "Walk-in Customer";

$discount = (float) $data["discount"];

$tax = (float) $data["gst"];

$amountReceived = (float) $data["amount_received"];

$paymentMethod = trim($data["payment_method"]);

$notes = trim($data["notes"] ?? "");

$items = $data["items"];

/* ==========================================================
   BASIC VALIDATION
========================================================== */

if (!is_array($items) || count($items) === 0) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Cart is empty."
    ]);

    exit;
}

$allowedPayments = [

    "Cash",
    "Card",
    "UPI",
    "Mixed"

];

if (!in_array($paymentMethod, $allowedPayments, true)) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid payment method."
    ]);

    exit;
}

/* ==========================================================
   START TRANSACTION
========================================================== */

$conn->beginTransaction();

/* ==========================================================
   GENERATE INVOICE NUMBER
========================================================== */

$invoiceNumber =
    "INV-" .
    date("YmdHis") .
    "-" .
    random_int(1000, 9999);

/* ==========================================================
   VERIFY PRODUCTS
========================================================== */

$subtotal = 0;

$verifiedProducts = [];

$productQuery = $conn->prepare(

    "SELECT

        product_id,
        product_name,
        selling_price,
        stock,
        minimum_stock

     FROM products

     WHERE product_id = ?"

);

foreach ($items as $item) {

    if (
        !isset($item["id"]) ||
        !isset($item["quantity"])
    ) {

        throw new Exception("Invalid product data.");
    }

    $productId = (int) $item["id"];

    $quantity = (int) $item["quantity"];

    if ($quantity <= 0) {

        throw new Exception("Invalid product quantity.");
    }

    $productQuery->execute([$productId]);

    $product = $productQuery->fetch(PDO::FETCH_ASSOC);

    if (!$product) {

        throw new Exception("Product not found.");
    }

    if ($quantity > (int) $product["stock"]) {

        throw new Exception(
            $product["product_name"] . " has insufficient stock."
        );
    }

    $price = (float) $product["selling_price"];

    $lineSubtotal = $price * $quantity;

    $subtotal += $lineSubtotal;

    $verifiedProducts[] = [

        "product_id"     => $productId,
        "quantity"       => $quantity,
        "price"          => $price,
        "subtotal"       => $lineSubtotal,
        "stock"          => (int) $product["stock"],
        "minimum_stock"  => (int) $product["minimum_stock"]

    ];
}

$total = ($subtotal - $discount) + $tax;

if ($total <= 0) {

    throw new Exception("Invalid bill total.");
}

if ($amountReceived < $total) {

    throw new Exception("Insufficient payment.");
}

$balance = $amountReceived - $total;

/* ==========================================================
   INSERT BILL
========================================================== */

$insertBill = $conn->prepare(

    "INSERT INTO bills(

        invoice_number,
        cashier_id,
        customer_name,
        subtotal,
        discount,
        tax,
        total,
        amount_received,
        balance,
        payment_method,
        notes

    )

    VALUES(

        ?,?,?,?,?,?,?,?,?,?,?

    )"

);

$insertBill->execute([

    $invoiceNumber,
    $cashierId,
    $customerName,
    $subtotal,
    $discount,
    $tax,
    $total,
    $amountReceived,
    $balance,
    $paymentMethod,
    $notes

]);

$billId = (int)$conn->lastInsertId();

/* ==========================================================
   PREPARED STATEMENTS
========================================================== */

$insertItem = $conn->prepare(

    "INSERT INTO bill_items(

        bill_id,
        product_id,
        quantity,
        price,
        subtotal

    )

    VALUES(

        ?,?,?,?,?

    )"

);

$updateProduct = $conn->prepare(

    "UPDATE products

     SET

        stock=?,
        status=?

     WHERE product_id=?"

);

/* ==========================================================
   SAVE BILL ITEMS
========================================================== */

foreach ($verifiedProducts as $product) {

    $insertItem->execute([

        $billId,
        $product["product_id"],
        $product["quantity"],
        $product["price"],
        $product["subtotal"]

    ]);

    $newStock =

        $product["stock"] -

        $product["quantity"];

    if ($newStock <= 0) {

        $status = "Out of Stock";

    }

    elseif ($newStock <= $product["minimum_stock"]) {

        $status = "Low Stock";

    }

    else {

        $status = "In Stock";

    }

    $updateProduct->execute([

        $newStock,
        $status,
        $product["product_id"]

    ]);

}

/* ==========================================================
   COMMIT TRANSACTION
========================================================== */

$conn->commit();

/* ==========================================================
   SUCCESS RESPONSE
========================================================== */

echo json_encode([

    "success" => true,

    "message" => "Bill generated successfully.",

    "data" => [

        "bill_id" => $billId,

        "invoice_number" => $invoiceNumber,

        "subtotal" => round($subtotal, 2),

        "discount" => round($discount, 2),

        "tax" => round($tax, 2),

        "total" => round($total, 2),

        "amount_received" => round($amountReceived, 2),

        "balance" => round($balance, 2),

        "created_at" => date("Y-m-d H:i:s")

    ]

]);
    

/* ==========================================================
   ERROR HANDLING
========================================================== */

catch (Throwable $e) {

    if ($conn->inTransaction()) {

        $conn->rollBack();

    }

    http_response_code(400);

    error_log("[Billing Error] " . $e->getMessage());

    echo json_encode([

        "success" => false,

        "message" => $e->getMessage()

    ]);

}

/* ==========================================================
   END OF FILE
========================================================== */