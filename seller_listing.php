<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'petpair', 3306);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete logic for sellers
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']); // Ensure only integer values
    $delete_stmt = $conn->prepare("DELETE FROM users WHERE uid = ? AND role_id = 2");
    $delete_stmt->bind_param("i", $delete_id);
    if ($delete_stmt->execute()) {
        echo "<script>alert('Seller deleted successfully!'); window.location.href='seller_listing.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

// Fetch sellers from database
$sql = "SELECT uid, uname, email, U_number FROM users WHERE role_id=2";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Listing</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        function handlePrint() {
            document.querySelectorAll('.no-print-column').forEach(el => el.remove());
            window.print();
            location.reload(); // Refresh to restore removed columns after printing
        }
    </script>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Seller Listing</h2>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-primary">
                <tr>
                    <th>UID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th class="no-print">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['uid']; ?></td>
                        <td><?php echo $row['uname']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['U_number']; ?></td>
                        <td>
                            <a href="?delete_id=<?php echo $row['uid']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this seller?');"> Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-3">
            <button class="btn btn-success" onclick="window.print()">Print</button>
        </div>
    </div>
</body>
</html>
