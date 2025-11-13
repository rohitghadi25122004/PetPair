<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require __DIR__ . "/config/database.php";
include("./components/header.php");

// Initialize cart session if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


$con = mysqli_connect("localhost", "root", "", "petpair", 3306);
if (!$con) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}

// Fetch breeds for filtering
$breeds = mysqli_query($con, "SELECT * FROM breeds");

// Fetch pets based on category_id
$pets = [];
if (isset($_GET['id'])) {
    $stmt = $con->prepare("SELECT * FROM pets WHERE category_id = ? AND img_status = 2");
    $stmt->bind_param("i", $_GET['id']);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $pets = $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-check-input:checked {
            background-color: #FF8400;
            border-color: #FF8400;
            box-shadow: none;
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid orange;
            padding-bottom: 5px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .left {
            color: orange;
        }

        .clear-filter {
            color: orange;
            text-decoration: none;
            font-weight: bold;
        }

        .clear-filter:hover {
            text-decoration: underline;
        }

        .wishlist-icon {
            cursor: pointer;
        }

        .wishlist-btn {
            position: absolute;
            right: 30px;
            top: 30px;
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
        }
        .wishlist-btn i {
            font-size: 24px;
            color: #FF8400;
            transition: color 0.3s ease;
        }
        .wishlist-btn:hover i {
            color: #ff4444;
        }
    </style>
</head>

<div class="container py-5">
    <div class="row">
        <!-- Filter Section -->
        <div class="col-12 col-md-3">
            <div class="p-3 mb-3" style="border: 1px solid #FF8400; border-radius: 10px;">
                <div class="filter-header">
                    <span class="left">Breed</span>
                    <span class="right">
                        <a href="pets.php" class="clear-filter">Clear Filter</a>
                    </span>
                </div>
                <form action="pets.php" method="GET">
                    <div class="filter-section">
                        <?php while ($row = mysqli_fetch_assoc($breeds)) : ?>
                            <div class="filter-item">
                                <label>
                                    <input type="checkbox" name="breed_filter[]" value="<?= htmlspecialchars($row['breed_name']) ?>"
                                    <?php if (isset($_GET['breed_filter']) && in_array($row['breed_name'], $_GET['breed_filter'])): ?>
                                        checked
                                    <?php endif; ?>
                                    >
                                    <?= htmlspecialchars($row['breed_name']) ?>
                                </label>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3" style="width: 100%;">Search</button>
                </form>
            </div>
        </div>


        <!-- Pets Section -->
        <div class="col-12 col-md-9">

        <div class="row gy-5">
                <?php if (!empty($pets)) : ?>
                    <?php foreach ($pets as $pet) : ?>
                        <div class="col-12">
                            <div class="shadow position-relative" style="border-radius: 20px;">
                                <div class="position-absolute" style="right: 30px; top: 30px">
                                    <button class="wishlist-btn" onclick="addToWishlist(<?php echo $pet['id']; ?>, 'pet')">
                                        <i class="fas fa-heart" title="Add to Wishlist"></i>
                                    </button>
                                </div>
                                <div class="d-flex flex-column flex-md-row align-items-center">
                                    <img src="<?= htmlspecialchars($pet['image']) ?>" alt="Pet Image" />
                                    <div class="px-md-5 p-4">
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <p class="fs-5 m-0">Breed - <span style="color: #636363;"><?= htmlspecialchars($pet['breed']) ?></span></p>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <p class="fs-5 m-0">Food - <span style="color: #636363;"><?= htmlspecialchars($pet['food']) ?></span></p>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <p class="fs-5 m-0">Environment - <span style="color: #636363;"><?= htmlspecialchars($pet['environment']) ?></span></p>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <p class="fs-5 m-0">Age - <span style="color: #636363;"><?= htmlspecialchars($pet['age']) ?> Years</span></p>
                                            </div>
                                            <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-between mt-3">
                                                <div>
                                                    <span class="fw-bold fs-3">Price - <?= htmlspecialchars($pet['price']) ?>/-</span>
                                                </div>
                                                <button class="btn add-to-cart"
    data-id="<?= $pet['id'] ?>"
    data-breed="<?= htmlspecialchars($pet['breed']) ?>"
    data-price="<?= htmlspecialchars($pet['price'], ENT_QUOTES, 'UTF-8') ?>"
    data-image="<?= htmlspecialchars($pet['image'], ENT_QUOTES, 'UTF-8') ?>"
    style="background-color: #252525; color: #fff;">
    <i class="ph ph-shopping-cart me-2"></i> Add to Cart
</button>

<a href="orderform.php?id=<?= urlencode($pet['id']) ?>&price=<?= urlencode($pet['price']) ?>&image=<?= urlencode($pet['image']) ?>&seller_id=<?= urlencode($pet['seller_id']) ?>&product_type=pet"
    class="btn"
    style="background-color: #FF8400; color: #fff;">
    <i class="ph ph-lightning me-2"></i> Buy Now
</a>


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p>No pets found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function addToWishlist(productId, productType) {
    if (!confirm("Add this item to your wishlist?")) return;
    
    fetch("add_to_wishlist.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `product_id=${productId}&product_type=${productType}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            const button = event.target.closest('.wishlist-btn');
            if (button) {
                const heartIcon = button.querySelector('i');
                if (heartIcon) {
                    heartIcon.style.color = "#ff4444";
                }
            }
        }
    });
}

$(document).ready(function () {
    // Add to Cart Functionality
    $(document).on("click", ".add-to-cart", function () {
        const petId = $(this).data("id");
        const petBreed = $(this).data("breed");
        const petPrice = $(this).data("price");
        const petImage = $(this).data("image");
        const petType = "pet";

        $.ajax({
            url: "add-to-cart.php",
            type: "POST",
            data: {
                id: petId,
                breed: petBreed,
                price: petPrice,
                image: petImage,
                type: petType
            },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    alert("Product added to cart!");
                    location.reload();
                } else if (response.status === "exists") {
                    alert("Product already in cart!");
                } else {
                    alert("Failed to add product: " + response.message);
                }
            },
            error: function (xhr, status, error) {
                console.error("Error:", status, error);
                alert("Server error. Please try again.");
            }
        });
    });
});
</script>


<?php include("./components/footer.php"); ?>
