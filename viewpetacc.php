<?php
require __DIR__ . "/config/database.php";

// Ensure database connection is successful
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch accessories for up to 10 distinct sellers
$sql = "SELECT * FROM accessories ORDER BY category_id";
$result = $conn->query($sql);

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error fetching accessories: " . mysqli_error($conn)); // Debugging info
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Accessories</title>
    <style>
        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            padding: 20px;
        }
        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            width: 200px;
            background: #f9f9f9;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
        }
        .card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        .no-data {
            text-align: center;
            font-size: 18px;
            color: #888;
            padding: 20px;
        }
    </style>
</head>
<body>

<h2 style="text-align: center;"> Pet Accessories</h2>

<div class="container">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="card">
                <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                <h3><?= htmlspecialchars($row['name']) ?></h3>
                <p><?= htmlspecialchars($row['description']) ?></p>
                <p><strong>Price: $<?= htmlspecialchars($row['price']) ?></strong></p>
            </div>
            <?php
        }
    } else {
        echo "<p class='no-data'>No accessories found.</p>";
    }
    ?>
</div>

</body>
</html>
