<?php
require_once "db.php";

header("Content-Type: application/json; charset=UTF-8");

$sql = "SELECT 
            product_id,
            product_name,
            description,
            price,
            category,
            image,
            stock_quantity
        FROM products
        ORDER BY product_id DESC";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Unable to retrieve products."
    ]);
    exit();
}

$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode([
    "status" => "success",
    "products" => $products
]);

$conn->close();
?>