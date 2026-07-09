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

$categoryName = trim($_POST["category_name"] ?? "");
$description  = trim($_POST["description"] ?? "");
$status       = trim($_POST["status"] ?? "Active");

/* ==========================================================
   VALIDATION
========================================================== */

if ($categoryName === "") {
    $response["message"] = "Category name is required.";
    echo json_encode($response);
    exit;
}

/* ==========================================================
   CHECK DUPLICATE
========================================================== */

$check = $pdo->prepare("
    SELECT category_id
    FROM categories
    WHERE category_name = ?
");

$check->execute([$categoryName]);

if ($check->rowCount() > 0) {

    $response["message"] = "Category already exists.";

    echo json_encode($response);

    exit;
}

/* ==========================================================
   IMAGE UPLOAD
========================================================== */

$imageName = "default-category.png";

if (
    isset($_FILES["category_image"]) &&
    $_FILES["category_image"]["error"] === UPLOAD_ERR_OK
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

    $uploadPath =
        "../../assets/images/categories/" .
        $imageName;

    if (
        !move_uploaded_file(
            $_FILES["category_image"]["tmp_name"],
            $uploadPath
        )
    ) {

        $response["message"] = "Image upload failed.";

        echo json_encode($response);

        exit;
    }
}

/* ==========================================================
   INSERT CATEGORY
========================================================== */

try {

    $stmt = $pdo->prepare("
        INSERT INTO categories
        (
            category_name,
            description,
            image,
            status
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?
        )
    ");

    $stmt->execute([
        $categoryName,
        $description,
        $imageName,
        $status
    ]);

    $response["success"] = true;

    $response["message"] = "Category added successfully.";

} catch (PDOException $e) {

    $response["message"] = $e->getMessage();

}

/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode($response);

exit;

?>