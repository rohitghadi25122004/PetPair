<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Include Header
@include("./components/header.php");

// Initialize Cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$cartMessage = isset($_SESSION['cart_message']) ? $_SESSION['cart_message'] : "";
unset($_SESSION['cart_message']); // Clear message after showing

// ✅ Handle Remove from Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove') {
    $idToRemove = $_POST['id'] ?? null;
    if ($idToRemove !== null) {
        $_SESSION['cart'] = array_filter($cart, fn($item) => $item['id'] != $idToRemove);
        echo json_encode(["status" => "success", "message" => "Item removed."]);
        exit;
    }
    echo json_encode(["status" => "error", "message" => "Item not found."]);
    exit;
}

// ✅ Handle Buy Now (Redirect to Checkout)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'buy') {
    $idToBuy = $_POST['id'] ?? null;
    if ($idToBuy !== null) {
        $_SESSION['cart'] = array_filter($cart, fn($item) => $item['id'] != $idToBuy);
        echo json_encode(["status" => "success", "redirect" => "checkout.php"]);
        exit;
    }
    echo json_encode(["status" => "error", "message" => "Unable to proceed."]);
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Cart</title>
<style>
          /* Reset Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
}

/* Header */
header {
    width: 100%;
    background: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
}

/* Main Content */
.main-content {
    display: flex;
    justify-content: center;
    align-items: center;
   
}

/* Cart Container */
/* .container {
    width: 80%;
    max-width: 900px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    text-align: center;
} */

/* Table Styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

th {
    background: #007bff;
    color: white;
}

/* Buttons */
.btn {
    padding: 8px 12px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    margin: 3px;
}

.btn-remove {
    background: red;
    color: white;
}

.btn-buy {
    background: green;
    color: white;
}

/* Empty Cart Message */
.empty-cart {
    color: gray;
    font-size: 18px;
    padding: 20px;
}

/* Ensure Footer Stays at Bottom */
html, body {
    height: auto; /* Removed 100% height to prevent flex issues */
}

/* .footer {
    width: 100%;
    background-color: #252525;
    color: white;
    text-align: center;
    padding: 20px;
    position: relative; /* Ensure footer stays in normal flow */
} */

</style>
</head>
<body>

<div class="main-content">
    <div class="container">
        <h2>Your Cart</h2>

        <!-- Display Cart Message -->
        <?php if (!empty($cartMessage)): ?>
            <div class="cart-message"><?= htmlspecialchars($cartMessage) ?></div>
        <?php endif; ?>

        <!-- Check if Cart is Empty -->
        <?php if (empty($cart)): ?>
            <p class="empty-cart">Your cart is empty.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Image</th>
                    <th>Breed</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($cart as $item): ?>
                    <tr id="cart-item-<?= $item['id'] ?>">
                        <td><img src="<?= htmlspecialchars($item['image']) ?>" alt="Pet Image"></td>
                        <td><?= htmlspecialchars($item['breed']) ?></td>
                        <td>$<?= number_format($item['price'], 2) ?></td>
                        <td>
                            <button class="btn btn-buy" onclick="buyNow(<?= $item['id'] ?>)">Buy Now</button>
                            
                            <button class="btn btn-remove" onclick="removeFromCart(<?= $item['id'] ?>)">Remove</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- Include Footer -->
<?php @include("./components/footer.php"); ?>

<script>
function removeFromCart(productId) {
    if (!confirm("Are you sure you want to remove this item from your cart?")) return;

    fetch("viewcart.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `action=remove&id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            const itemElement = document.getElementById(`cart-item-${productId}`);
            if (itemElement) {
                itemElement.remove();
                
                // Check if cart is empty after removal
                if (document.querySelectorAll('tr[id^="cart-item-"]').length === 0) {
                    document.querySelector(".container").innerHTML = `
                        <h2>Your Cart</h2>
                        <div class="empty-cart">
                            <h3>Your cart is empty</h3>
                            <p>Start adding items to your cart!</p>
                        </div>
                    `;
                }
            }
        }
    });
}

function buyNow(productId) {
    fetch("viewcart.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `action=buy&id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success" && data.redirect) {
            window.location.href = data.redirect;
        }
    });
}
</script>

</body>
</html>
