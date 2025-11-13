<?php
session_start();
require __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = $_POST['order_id'] ?? null;
$payment_mode = $_POST['payment_mode'] ?? null;
$payment_details = $_POST['payment_details'] ?? null;

if (!$order_id || !$payment_mode) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Update order payment details
    $update_query = "UPDATE orders SET 
                    payment_mode = ?,
                    payment_status = ?,
                    razorpay_payment_id = ?,
                    upi_id = ?,
                    updated_at = NOW()
                    WHERE id = ? AND user_id = ?";
    
    $payment_status = 'Pending';
    $razorpay_id = null;
    $upi_id = null;

    // Handle different payment modes
    switch($payment_mode) {
        case 'UPI':
            $upi_id = $payment_details['upi_id'] ?? null;
            $payment_status = 'Processing';
            break;
        case 'Card':
            $razorpay_id = $payment_details['razorpay_payment_id'] ?? null;
            $payment_status = $razorpay_id ? 'Success' : 'Processing';
            break;
        case 'COD':
            $payment_status = 'Pending';
            break;
    }

    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "ssssii", $payment_mode, $payment_status, $razorpay_id, $upi_id, $order_id, $user_id);
    mysqli_stmt_execute($stmt);

    // If using Razorpay and payment is successful, update payment status
    if ($payment_mode === 'Card' && $razorpay_id) {
        $payment_update = "UPDATE orders SET payment_status = 'Success' WHERE id = ?";
        $stmt = mysqli_prepare($conn, $payment_update);
        mysqli_stmt_bind_param($stmt, "i", $order_id);
        mysqli_stmt_execute($stmt);
    }

    mysqli_commit($conn);
    echo json_encode(["status" => "success", "message" => "Payment processed successfully"]);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(["status" => "error", "message" => "Failed to process payment"]);
}

mysqli_close($conn);
?> 