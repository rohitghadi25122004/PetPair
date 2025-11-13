<?php
session_start();
require __DIR__ . "/config/database.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Please login to add items to wishlist"]);
    exit;
}

// Get POST data
$product_id = $_POST['product_id'] ?? null;
$product_type = $_POST['product_type'] ?? null;
$user_id = $_SESSION['user_id'];

// Validate input
if (!$product_id || !$product_type) {
    echo json_encode(["status" => "error", "message" => "Invalid product data"]);
    exit;
}

// Check if item already exists in wishlist
$check_query = "SELECT id FROM wishlists WHERE user_id = ? AND product_id = ? AND product_type = ?";
$check_stmt = mysqli_prepare($conn, $check_query);
mysqli_stmt_bind_param($check_stmt, "iis", $user_id, $product_id, $product_type);
mysqli_stmt_execute($check_stmt);
$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) > 0) {
    echo json_encode(["status" => "error", "message" => "Item already in wishlist"]);
    exit;
}

// Add to wishlist
$query = "INSERT INTO wishlists (user_id, product_id, product_type) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "iis", $user_id, $product_id, $product_type);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status" => "success", "message" => "Item added to wishlist"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add item to wishlist"]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?> 