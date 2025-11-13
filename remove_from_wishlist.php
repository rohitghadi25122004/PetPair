<?php
session_start();
require __DIR__ . "/config/database.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Please login to manage wishlist"]);
    exit;
}

// Get POST data
$wishlist_id = $_POST['wishlist_id'] ?? null;
$user_id = $_SESSION['user_id'];

// Validate input
if (!$wishlist_id) {
    echo json_encode(["status" => "error", "message" => "Invalid wishlist item"]);
    exit;
}

// Delete from wishlist
$query = "DELETE FROM wishlists WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $wishlist_id, $user_id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status" => "success", "message" => "Item removed from wishlist"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to remove item from wishlist"]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?> 