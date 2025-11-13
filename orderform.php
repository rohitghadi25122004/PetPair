<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require __DIR__ . "/config/database.php";
include("./components/header.php");

// Create a log file for debugging
function logError($message) {
    $log_file = __DIR__ . "/order_logs.txt";
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $message\n";
    
    // Ensure directory exists and is writable
    $log_dir = dirname($log_file);
    if (!is_dir($log_dir)) {
        if (!mkdir($log_dir, 0777, true)) {
            error_log("Failed to create log directory: $log_dir");
            return false;
        }
    }
    
    // Check if file is writable
    if (file_exists($log_file) && !is_writable($log_file)) {
        error_log("Log file is not writable: $log_file");
        return false;
    }
    
    // Try to write to log file
    $result = file_put_contents($log_file, $log_message, FILE_APPEND);
    if ($result === false) {
        error_log("Failed to write to log file: $log_file");
        return false;
    }
    
    return true;
}

// Clear the log file at the start of each request
$log_file = __DIR__ . "/order_logs.txt";
if (file_exists($log_file)) {
    if (!is_writable($log_file)) {
        error_log("Cannot clear log file - not writable: $log_file");
    } else {
        file_put_contents($log_file, "");
    }
}

// Log initial request information
logError("=== NEW REQUEST STARTED ===");
logError("Script Path: " . __FILE__);
logError("Working Directory: " . getcwd());
logError("Request URI: " . $_SERVER['REQUEST_URI']);
logError("Request Method: " . $_SERVER['REQUEST_METHOD']);
logError("Session ID: " . session_id());
logError("Full Session Data: " . print_r($_SESSION, true));
logError("Full POST Data: " . print_r($_POST, true));
logError("Full GET Data: " . print_r($_GET, true));

// Check if user is logged in
if (!isset($_SESSION['uid'])) {
    logError("User not logged in - redirecting to login");
    $_SESSION['error'] = "Please login to place an order";
    header("Location: login.php");
    exit;
}

// Get pet details from URL
$pet_id = $_GET['id'] ?? null;
$pet = null;

if ($pet_id) {
    logError("Fetching pet details for ID: " . $pet_id);
    $stmt = $conn->prepare("SELECT * FROM pets WHERE id = ?");
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pet = $result->fetch_assoc();
    $stmt->close();
    
    if ($pet) {
        logError("Pet found: " . print_r($pet, true));
        // Assign pet details to variables
        $image = htmlspecialchars($pet['image']);
        $price = htmlspecialchars($pet['price']);
        $seller_id = htmlspecialchars($pet['seller_id']);
        $user_id = $_SESSION['uid'];

        logError("Pet details - Image: $image, Price: $price, Seller ID: $seller_id, User ID: $user_id");
    } else {
        logError("No pet found with ID: " . $pet_id);
        logError("Invalid pet ID - redirecting to index");
        $_SESSION['error'] = "Invalid Pet ID";
        header("Location: index.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    logError("=== POST REQUEST PROCESSING STARTED ===");
    
    // Get form data
    $name = $_POST['name'] ?? '';
    $address = $_POST['address'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $payment_mode = $_POST['payment_mode'] ?? 'COD';
    $razorpay_payment_id = $_POST['razorpay_payment_id'] ?? null;

    logError("Form data received - Name: $name, Address: $address, Phone: $phone, Payment Mode: $payment_mode, User ID: $user_id, Razorpay ID: $razorpay_payment_id");

    // Validate required fields
    if (empty($name) || empty($address) || empty($phone)) {
        logError("Validation failed - Missing required fields");
        $_SESSION['error'] = "All fields are required";
        header("Location: orderform.php?id=" . $pet_id);
        exit;
    }

    try {
        logError("Starting database transaction");
        mysqli_begin_transaction($conn);

        // Insert order - matching the database schema
        $query = "INSERT INTO orders (user_id, pet_id, product_type, product_id, seller_id, name, address, phone, payment_mode, payment_status, price, image, razorpay_payment_id) 
                 VALUES (?, ?, 'pet', ?, ?, ?, ?, ?, ?, 'Pending', ?, ?, ?)";
        
        logError("Preparing query: " . $query);
        
        $stmt = mysqli_prepare($conn, $query);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . mysqli_error($conn));
        }

        logError("Binding parameters - user_id: $user_id, pet_id: $pet_id, seller_id: $seller_id, name: $name, address: $address, phone: $phone, payment_mode: $payment_mode, price: $price, image: $image, razorpay_payment_id: $razorpay_payment_id");

        mysqli_stmt_bind_param($stmt, "iiisssssss", 
            $user_id, $pet_id, $pet_id, $seller_id, $name, $address, $phone, $payment_mode, $price, $image, $razorpay_payment_id
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Execute failed: " . mysqli_stmt_error($stmt));
        }

        $order_id = mysqli_insert_id($conn);
        logError("Order inserted successfully. Order ID: $order_id");

        mysqli_commit($conn);
        logError("Transaction committed successfully");
        
        // Handle different payment modes
        switch($payment_mode) {
            case 'UPI':
            case 'Card':
                if ($razorpay_payment_id) {
                    logError("Payment successful for order $order_id");
                    $_SESSION['success'] = "Order placed successfully!";
                    header("Location: order.php");
                } else {
                    logError("Payment failed for order $order_id");
                    $_SESSION['error'] = "Payment failed. Please try again.";
                    header("Location: orderform.php?id=" . $pet_id);
                }
                break;
            default:
                logError("Order completed with COD");
                $_SESSION['success'] = "Order placed successfully!";
                header("Location: order.php");
                break;
        }
        exit;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        logError("Error occurred: " . $e->getMessage());
        logError("MySQL Error: " . mysqli_error($conn));
        $_SESSION['error'] = "Failed to place order. Please try again.";
        header("Location: orderform.php?id=" . $pet_id);
        exit;
    }
}

logError("=== RENDERING FORM PAGE ===");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <div class="container mt-5">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <div class="order-container">
            <img src="<?= htmlspecialchars($pet['image']) ?>" alt="Pet Image" class="img-fluid mb-3" style="max-width: 300px;" />
            <div class="price-tag">
                <span class="fw-bold fs-3">Price - ₹<?php echo htmlspecialchars($price); ?>/-</span>
            </div>

            <div class="order-header">Place Your Order</div>

            <a href="index.php" class="btn btn-secondary btn-back">Back</a>

            <div class="modal-body">
                <form action="" method="POST" id="orderForm">
                    <input type="hidden" name="pet_id" value="<?php echo $pet_id; ?>">
                    <input type="hidden" name="seller_id" value="<?php echo $seller_id; ?>">
                    <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                    <input type="hidden" name="price" value="<?php echo $price; ?>">
                    <input type="hidden" name="image" value="<?php echo $image; ?>">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]{10}" required>
                    </div>

                    <div class="mb-3">
                        <label for="payment_mode" class="form-label">Payment Mode</label>
                        <select class="form-select" id="payment_mode" name="payment_mode" required>
                            <option value="" disabled selected>Select Payment Mode</option>
                            <option value="COD">Cash on Delivery</option>
                            <option value="UPI">UPI</option>
                            <option value="Card">Credit/Debit Card</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success" name="submit">Submit Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            console.log('Form submission started');
            e.preventDefault();
            
            const paymentMode = document.getElementById('payment_mode').value;
            const amount = <?php echo $price * 100; ?>;
            console.log('Payment mode:', paymentMode);
            console.log('Amount:', amount);

            if (paymentMode === 'COD') {
                console.log('Processing COD payment');
                // For COD, submit the form directly
                this.submit();
                return;
            } else {
                console.log('Processing Razorpay payment');
                // For other payment methods, handle Razorpay
                const options = {
                    key: 'rzp_test_GHuZiFm33CiFSV',
                    amount: amount,
                    currency: 'INR',
                    name: 'Pet Purchase',
                    description: 'Order Payment',
                    handler: function (response) {
                        console.log('Razorpay payment successful:', response);
                        // Add the Razorpay payment ID to the form
                        const paymentInput = document.createElement('input');
                        paymentInput.type = 'hidden';
                        paymentInput.name = 'razorpay_payment_id';
                        paymentInput.value = response.razorpay_payment_id;
                        document.getElementById('orderForm').appendChild(paymentInput);
                        
                        // Submit the form
                        console.log('Submitting form with payment ID');
                        document.getElementById('orderForm').submit();
                    },
                    prefill: {
                        name: document.getElementById('name').value,
                        contact: document.getElementById('phone').value
                    }
                };

                const rzp = new Razorpay(options);
                rzp.open();
            }
        });
    </script>
</body>
<?php include("./components/footer.php"); ?>
</html>