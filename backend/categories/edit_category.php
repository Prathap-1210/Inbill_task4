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
   INPUTS
========================================================== */

$categoryId   = intval($_POST["category_id"] ?? 0);
$categoryName = trim($_POST["category_name"] ?? "");
$description  = trim($_POST["description"] ?? "");
$status       = trim($_POST["status"] ?? "Active");

if ($categoryId <= 0) {

    $response["message"] = "Invalid category.";

    echo json_encode($response);

    exit;
}

if ($categoryName == "") {

    $response["message"] = "Category name is required.";

    echo json_encode($response);

    exit;
}

/* ==========================================================
   FETCH CURRENT CATEGORY
========================================================== */

$stmt = $pdo->prepare("
SELECT *
FROM categories
WHERE category_id=?
");

$stmt->execute([$categoryId]);

$current = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$current) {

    $response["message"] = "Category not found.";

    echo json_encode($response);

    exit;
}

/* ==========================================================
   CHECK DUPLICATE NAME
========================================================== */

$stmt = $pdo->prepare("
SELECT category_id
FROM categories
WHERE category_name=?
AND category_id<>?
");

$stmt->execute([
    $categoryName,
    $categoryId
]);

if ($stmt->rowCount() > 0) {

    $response["message"] = "Category name already exists.";

    echo json_encode($response);

    exit;
}

/* ==========================================================
   IMAGE
========================================================== */

$imageName = $current["image"];

if (
    isset($_FILES["category_image"]) &&
    $_FILES["category_image"]["error"] == UPLOAD_ERR_OK
) {

    $allowed = [
        "jpg",
        "jpeg",
        "png",
        "webp"
    ];

    $extension = strtolower(
        pathinfo(
            $_FILES["category_image"]["name"],
            PATHINFO_EXTENSION
        )
    );

    if (!in_array($extension, $allowed)) {

        $response["message"] = "Invalid image format.";

        echo json_encode($response);

        exit;
    }

    $imageName =
        uniqid("CAT_") .
        "." .
        $extension;

    $destination =
        "../../assets/images/categories/" .
        $imageName;

    if (
        !move_uploaded_file(
            $_FILES["category_image"]["tmp_name"],
            $destination
        )
    ) {

        $response["message"] = "Unable to upload image.";

        echo json_encode($response);

        exit;
    }

    if (
        $current["image"] != "default-category.png" &&
        file_exists(
            "../../assets/images/categories/" .
            $current["image"]
        )
    ) {

        unlink(
            "../../assets/images/categories/" .
            $current["image"]
        );

    }

}

/* ==========================================================
   UPDATE CATEGORY
========================================================== */

try {

    $stmt = $pdo->prepare("
    UPDATE categories
    SET

    category_name=?,
    description=?,
    image=?,
    status=?

    WHERE category_id=?
    ");

    $stmt->execute([

        $categoryName,

        $description,

        $imageName,

        $status,

        $categoryId

    ]);

    $response["success"] = true;

    $response["message"] = "Category updated successfully.";

} catch (PDOException $e) {

    $response["message"] = $e->getMessage();

}

/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode($response);

exit;

?>