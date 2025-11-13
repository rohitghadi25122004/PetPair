<?php
require __DIR__ . "/config/database.php";

// Fetch pets grouped by seller_id
$sql = "SELECT * FROM pets ORDER BY seller_id";
$result = $conn->query($sql);

// Organize pets by seller
$pets_by_seller = [];
while ($row = $result->fetch_assoc()) {
    $pets_by_seller[$row['seller_id']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pets by Seller</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Pets Listed by Sellers</h2>

    <?php if (!empty($pets_by_seller)): ?>
        <?php foreach ($pets_by_seller as $seller_id => $pets): ?>
            <div class="mb-4">
                <h4 class="text-primary">Seller ID: <?= htmlspecialchars($seller_id) ?></h4>
                <div class="row">
                    <?php foreach ($pets as $pet): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card shadow-sm">
                                <img src="<?= htmlspecialchars($pet['image']); ?>" 
                                     class="card-img-top" 
                                     alt="<?= htmlspecialchars($pet['name']); ?>" 
                                     style="height: 200px; object-fit: cover;">
                                     
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($pet['name']); ?></h5>
                                    <p class="card-text">Breed: <?= htmlspecialchars($pet['breed']); ?></p>
                                    <p class="card-text">Price: $<?= htmlspecialchars($pet['price']); ?></p>
                                    <p class="card-text">Description: <?= htmlspecialchars($pet['description']); ?></p>
                                    <p class="card-text">Age: <?= htmlspecialchars($pet['age']); ?></p>
                                    <p class="card-text">Environment: <?= htmlspecialchars($pet['environment']); ?></p>
                                    <p class="card-text">Food: <?= htmlspecialchars($pet['food']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-warning text-center">No pets found in the database.</div>
    <?php endif; ?>
</div>
</body>
</html>
