<?php
session_start();
require __DIR__ . "/config/database.php";
include("./components/header.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch wishlist items with product details
$query = "SELECT w.*, 
          CASE 
              WHEN w.product_type = 'pet' THEN p.name
              WHEN w.product_type = 'food' THEN f.name
              WHEN w.product_type = 'accessory' THEN a.name
          END as product_name,
          CASE 
              WHEN w.product_type = 'pet' THEN p.image
              WHEN w.product_type = 'food' THEN f.image_url
              WHEN w.product_type = 'accessory' THEN a.image_url
          END as product_image,
          CASE 
              WHEN w.product_type = 'pet' THEN p.price
              WHEN w.product_type = 'food' THEN f.price
              WHEN w.product_type = 'accessory' THEN a.price
          END as product_price
          FROM wishlists w
          LEFT JOIN pets p ON w.product_type = 'pet' AND w.product_id = p.id
          LEFT JOIN foods f ON w.product_type = 'food' AND w.product_id = f.id
          LEFT JOIN accessories a ON w.product_type = 'accessory' AND w.product_id = a.id
          WHERE w.user_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist</title>
    <style>
        .wishlist-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .wishlist-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .wishlist-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            margin-right: 20px;
            border-radius: 5px;
        }
        .wishlist-item-info {
            flex-grow: 1;
        }
        .wishlist-item-actions {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-remove {
            background-color: #ff4444;
            color: white;
        }
        .btn-remove:hover {
            background-color: #cc0000;
        }
        .btn-add-to-cart {
            background-color: #4CAF50;
            color: white;
        }
        .btn-add-to-cart:hover {
            background-color: #45a049;
        }
        .empty-wishlist {
            text-align: center;
            padding: 40px;
            color: #666;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .wishlist-header {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="wishlist-container">
        <h2 class="wishlist-header">My Wishlist</h2>
        
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($item = mysqli_fetch_assoc($result)): ?>
                <div class="wishlist-item" id="wishlist-item-<?php echo $item['id']; ?>">
                    <img src="<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                    <div class="wishlist-item-info">
                        <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                        <p>Price: ₹<?php echo number_format($item['product_price'], 2); ?></p>
                        <p>Type: <?php echo ucfirst($item['product_type']); ?></p>
                    </div>
                    <div class="wishlist-item-actions">
                        <button class="btn btn-add-to-cart" onclick="addToCart(<?php echo $item['product_id']; ?>, '<?php echo $item['product_type']; ?>')">
                            Add to Cart
                        </button>
                        <button class="btn btn-remove" onclick="removeFromWishlist(<?php echo $item['id']; ?>)">
                            Remove
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-wishlist">
                <h3>Your wishlist is empty</h3>
                <p>Start adding items to your wishlist!</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
    function removeFromWishlist(wishlistId) {
        if (!confirm("Are you sure you want to remove this item from your wishlist?")) return;

        fetch("remove_from_wishlist.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
            },
            body: `wishlist_id=${wishlistId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                document.getElementById(`wishlist-item-${wishlistId}`).remove();
                if (document.querySelectorAll('.wishlist-item').length === 0) {
                    document.querySelector('.wishlist-container').innerHTML = `
                        <h2 class="wishlist-header">My Wishlist</h2>
                        <div class="empty-wishlist">
                            <h3>Your wishlist is empty</h3>
                            <p>Start adding items to your wishlist!</p>
                        </div>
                    `;
                }
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function addToCart(productId, productType) {
        fetch("add_to_cart.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
            },
            body: `product_id=${productId}&product_type=${productType}`
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            if (data.status === "success") {
                window.location.href = "viewcart.php";
            }
        })
        .catch(error => console.error('Error:', error));
    }
    </script>

    <?php include("./components/footer.php"); ?>
</body>
</html> 