<?php
ob_start(); // Start output buffering to prevent header errors
session_start();
require __DIR__ . "/config/database.php";
@include("./components/header.php");

// Create a log file for debugging
function logError($message) {
    $log_file = __DIR__ . "/order_logs.txt";
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $message\n";
    
    // Ensure directory exists and is writable
    if (!is_dir(dirname($log_file))) {
        mkdir(dirname($log_file), 0777, true);
    }
    
    // Try to write to log file
    if (file_put_contents($log_file, $log_message, FILE_APPEND) === false) {
        error_log("Failed to write to log file: $log_file");
    }
}

logError("=== ORDER.PHP REQUEST STARTED ===");
logError("Script Path: " . __FILE__);
logError("Working Directory: " . getcwd());
logError("Request URI: " . $_SERVER['REQUEST_URI']);
logError("Request Method: " . $_SERVER['REQUEST_METHOD']);
logError("Session ID: " . session_id());
logError("Full Session Data: " . print_r($_SESSION, true));
logError("Full GET Data: " . print_r($_GET, true));

// Check if user is logged in
if (!isset($_SESSION['uid'])) {
    logError("User not logged in - redirecting to login");
    $_SESSION['error'] = "Please login to view your orders";
    header("Location: login.php");
    exit;
}

// Automatically delete orders after 4 days
$conn->query("DELETE FROM orders WHERE delete_flag = 1 AND delete_time < NOW() - INTERVAL 4 DAY");

// Handle delete request (mark for deletion)
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    logError("Processing delete request for order ID: $delete_id");
    
    $delete_query = "UPDATE orders SET delete_flag = 1, delete_time = NOW() WHERE id = ?";
    
    if ($stmt = $conn->prepare($delete_query)) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
        logError("Order $delete_id marked for deletion");
    }

    $_SESSION['message'] = "Order is in delete process and will be deleted in 4 days.";
    header("Location: order.php");
    exit();
}

// Handle cancel delete request
if (isset($_GET['cancel_delete_id'])) {
    $cancel_delete_id = intval($_GET['cancel_delete_id']);
    logError("Processing cancel delete request for order ID: $cancel_delete_id");
    
    $cancel_delete_query = "UPDATE orders SET delete_flag = 0, delete_time = NULL WHERE id = ?";
    
    if ($stmt = $conn->prepare($cancel_delete_query)) {
        $stmt->bind_param("i", $cancel_delete_id);
        $stmt->execute();
        $stmt->close();
        logError("Order $cancel_delete_id deletion cancelled");
    }

    $_SESSION['message'] = "Order deletion has been canceled.";
    header("Location: order.php");
    exit();
}

// Handle return request
if (isset($_GET['return_id'])) {
    $return_id = intval($_GET['return_id']);
    logError("Processing return request for order ID: $return_id");

    // Get order details
    $order_query = "SELECT * FROM orders WHERE id = ?";
    if ($stmt = $conn->prepare($order_query)) {
        $stmt->bind_param("i", $return_id);
        $stmt->execute();
        $order_result = $stmt->get_result();
        $order = $order_result->fetch_assoc();
        $stmt->close();

        if ($order) {
            // Calculate the days difference from the order date
            $orderDate = new DateTime($order['created_at']);
            $currentDate = new DateTime();
            $interval = $currentDate->diff($orderDate);
            $daysDifference = $interval->days;

            // Check if the return is allowed (within 7 days)
            if ($daysDifference <= 7 && $order['return_flag'] == 0) {
                // Insert the return record into the 'returns' table
                $return_query = "INSERT INTO returns (order_id, reason, status) VALUES (?, ?, 'Pending')";
                if ($stmt = $conn->prepare($return_query)) {
                    $reason = "Requested by customer";
                    $stmt->bind_param("is", $return_id, $reason);
                    $stmt->execute();
                    $stmt->close();
                    logError("Return request created for order $return_id");

                    // Update the order with a return flag
                    $update_order_query = "UPDATE orders SET return_flag = 1 WHERE id = ?";
                    if ($stmt = $conn->prepare($update_order_query)) {
                        $stmt->bind_param("i", $return_id);
                        $stmt->execute();
                        $stmt->close();
                        logError("Order $return_id marked for return");
                    }

                    $_SESSION['message'] = "Return request has been submitted.";
                }
            } else {
                logError("Return request denied for order $return_id - Days difference: $daysDifference, Return flag: " . $order['return_flag']);
                $_SESSION['message'] = "Return request is not allowed after 7 days.";
            }
        } else {
            logError("Order not found for return request: $return_id");
            $_SESSION['message'] = "Order not found.";
        }
    }

    header("Location: order.php");
    exit();
}

$user_id = $_SESSION['uid'];
logError("Fetching orders for user ID: $user_id");

// Fetch orders with product details
$query = "SELECT o.*, 
          CASE 
              WHEN o.product_type = 'pet' THEN p.name
              WHEN o.product_type = 'food' THEN f.name
              WHEN o.product_type = 'accessory' THEN a.name
          END as product_name,
          CASE 
              WHEN o.product_type = 'pet' THEN p.image
              WHEN o.product_type = 'food' THEN f.image_url
              WHEN o.product_type = 'accessory' THEN a.image_url
          END as product_image,
          CASE 
              WHEN DATEDIFF(NOW(), o.created_at) > 2 AND o.payment_mode = 'COD' THEN 'Success'
              WHEN o.razorpay_payment_id IS NOT NULL THEN 'Success'
              WHEN o.payment_mode = 'COD' THEN 'Pending'
              ELSE 'Pending'
          END as payment_status
          FROM orders o
          LEFT JOIN pets p ON o.pet_id = p.id AND o.product_type = 'pet'
          LEFT JOIN foods f ON o.pet_id = f.id AND o.product_type = 'food'
          LEFT JOIN accessories a ON o.pet_id = a.id AND o.product_type = 'accessory'
          WHERE o.user_id = ? AND o.delete_flag = 0
          ORDER BY o.created_at DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

logError("Number of orders found: " . mysqli_num_rows($result));

ob_end_flush(); // Flush output buffer after handling requests
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetPair - Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css"> 
    <style>
        .orders-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .order-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            padding: 20px;
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .order-details {
            display: flex;
            gap: 20px;
        }
        .product-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        .order-info {
            flex-grow: 1;
        }
        .payment-status {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: bold;
        }
        .status-success {
            background-color: #e7f7ed;
            color: #1d6f42;
        }
        .status-pending {
            background-color: #fff8e7;
            color: #b77f0e;
        }
        .payment-details {
            margin-top: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <h2>My Orders</h2>

    <?php if (isset($_SESSION['message'])) : ?>
        <div class="alert alert-info">
            <?= $_SESSION['message']; ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class="orders-container">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($order = mysqli_fetch_assoc($result)): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <h3>Order #<?php echo $order['id']; ?></h3>
                            <small>Ordered on: <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></small>
                        </div>
                        <span class="payment-status <?php echo strtolower($order['payment_status']) === 'success' ? 'status-success' : 'status-pending'; ?>">
                            <?php echo $order['payment_status']; ?>
                        </span>
                    </div>
                    <div class="order-details">
                        <img src="<?php echo htmlspecialchars($order['product_image']); ?>" alt="Product" class="product-image">
                        <div class="order-info">
                            <h4><?php echo htmlspecialchars($order['product_name']); ?></h4>
                            <p>Price: ₹<?php echo number_format($order['price'], 2); ?></p>
                            <p>Payment Mode: <?php echo $order['payment_mode']; ?></p>
                            
                            <?php if ($order['payment_mode'] !== 'COD'): ?>
                            <div class="payment-details">
                                <p><strong>Payment Details:</strong></p>
                                <?php if ($order['razorpay_payment_id']): ?>
                                    <p>Transaction ID: <?php echo $order['razorpay_payment_id']; ?></p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>

                            <?php if ($order['delivered_at']): ?>
                                <p>Delivered on: <?php echo date('d M Y', strtotime($order['delivered_at'])); ?></p>
                            <?php endif; ?>

                            <?php if ($order['return_flag'] == 0 && $order['payment_status'] === 'Success'): ?>
                                <a href="order.php?return_id=<?php echo $order['id']; ?>" class="btn btn-warning btn-sm">Request Return</a>
                            <?php endif; ?>

                            <?php if ($order['delete_flag'] == 0): ?>
                                <a href="order.php?delete_id=<?php echo $order['id']; ?>" class="btn btn-danger btn-sm">Delete Order</a>
                            <?php else: ?>
                                <a href="order.php?cancel_delete_id=<?php echo $order['id']; ?>" class="btn btn-info btn-sm">Cancel Deletion</a>
                                <span class="text-muted">Will be deleted in 4 days</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-info">
                No orders found.
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php include("./components/footer.php"); ?>
</html>
