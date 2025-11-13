<?php
session_start();
@include("./components/header.php");

// Check if user is logged in
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

// Ensure the logged-in user is a seller
if ($_SESSION["Role_id"] != 2) {
    $_SESSION["status"] = 2;
    header("Location: login.php");
    exit();
}

include "config/database.php";

// Fetch seller ID from database (Corrected to match `users` table structure)
$email = $_SESSION["user"];
$sellerQuery = "SELECT uid, uname FROM users WHERE email='$email'"; // Corrected 'id' to 'user_id'
$sellerResult = mysqli_query($conn, $sellerQuery);

if (!$sellerResult) {
    die("Error fetching seller data: " . mysqli_error($conn));
}

if ($sellerData = mysqli_fetch_assoc($sellerResult)) {
    $sellerId = $sellerData['uid'];  // Corrected 'id' to 'user_id'
    $sellerName = $sellerData['uname'];
} else {
    $sellerId = 0;
    $sellerName = "Seller";
}

// Delete Order
if (isset($_GET['delete'])) {
    $order_id = intval($_GET['delete']);
    $deleteQuery = "DELETE FROM orders WHERE id = $order_id AND seller_id = $sellerId";
    if (mysqli_query($conn, $deleteQuery)) {
        echo "<script>alert('Order deleted successfully.'); window.location.href = 'vieworder.php';</script>";
    } else {
        echo "<script>alert('Failed to delete order.'); window.location.href = 'vieworder.php';</script>";
    }
}

// Fetch orders with image and price filtered by seller ID
$orderQuery = "SELECT * FROM orders WHERE seller_id = $sellerId";
$result = mysqli_query($conn, $orderQuery);

if (!$result) {
    die("Error fetching orders: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Orders</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .pet-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Orders for <?php echo htmlspecialchars($sellerName); ?></h2>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Payment Mode</th>
                    <th>Payment Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['payment_mode']) ?></td>
                    <td><?= htmlspecialchars($row['payment_status']) ?></td>
                    <td>
                        <a href="vieworder.php?delete=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this order?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="seller.php" class="btn btn-primary">Back to Seller Panel</a>
    </div>
</body>
</html>

<?php
@include("./components/footer.php");
?>
