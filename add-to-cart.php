<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// ✅ Force JSON response
header("Content-Type: application/json");

// ✅ Buffer output to prevent PHP warnings from breaking JSON
ob_start();

$response = ["status" => "error", "message" => "Something went wrong."];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ✅ Ensure required fields exist
    if (!isset($_POST['id'], $_POST['breed'], $_POST['price'], $_POST['image'])) {
        $response["message"] = "Missing required data.";
        ob_end_clean();
        echo json_encode($response);
        exit;
    }

    // ✅ Fix: Ensure 'type' is always set (default: 'pet')
    $petType = isset($_POST['type']) ? $_POST['type'] : "pet";

    // ✅ Sanitize input
    $pet = [
        "id" => intval($_POST["id"]),
        "breed" => htmlspecialchars($_POST["breed"]),
        "price" => floatval($_POST["price"]),
        "image" => htmlspecialchars($_POST["image"]),
        "type" => htmlspecialchars($petType)
    ];

    // ✅ Initialize session cart if not set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // ✅ Check if product already in cart
    foreach ($_SESSION['cart'] as $item) {
        if ($item["id"] == $pet["id"] && $item["type"] == $pet["type"]) {
            $response = ["status" => "exists", "message" => "Product already in cart."];
            ob_end_clean();
            echo json_encode($response);
            exit;
        }
    }

    // ✅ Add product to cart
    $_SESSION['cart'][] = $pet;
    $response = ["status" => "success", "message" => "Added to cart!"];
}

// ✅ Prevent any PHP warnings from breaking JSON
ob_end_clean();
echo json_encode($response);
// ✅ Redirect to View Cart Page
exit;
?>
