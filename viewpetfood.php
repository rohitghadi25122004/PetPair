<?php
require __DIR__ . "/config/database.php";

// Fetch food data from the database
$sql = "SELECT * FROM foods ORDER BY category_id";
$result = $conn->query($sql);

// Organize food items by category
$food_by_category = [];
while ($row = $result->fetch_assoc()) {
    $food_by_category[$row['category_id']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pet Food Information</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Pet Food List</h2>

    <?php if (!empty($food_by_category)): ?>
        <?php foreach ($food_by_category as $category_id => $food_items): ?>
            <div class="mb-4">
                <h4 class="text-primary">seller id <?= htmlspecialchars($category_id) ?></h4>
                <div class="row">
                    <?php foreach ($food_items as $food): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card shadow-sm">
                                <img src="<?= htmlspecialchars($food['image_url']); ?>" 
                                     class="card-img-top" 
                                     alt="<?= htmlspecialchars($food['name']); ?>" 
                                     style="height: 200px; object-fit: cover;">
                                     
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($food['name']); ?></h5>
                                    <p class="card-text">Description: <?= htmlspecialchars($food['description']); ?></p>
                                    <p class="card-text">Price: $<?= htmlspecialchars($food['price']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-warning text-center">No food items found in the database.</div>
    <?php endif; ?>
</div>
</body>
</html>
