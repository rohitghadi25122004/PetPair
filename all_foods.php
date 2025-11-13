<?php
session_start();
require __DIR__ . "/config/database.php";
include("./components/header.php");

// Fetch all pets from the database
$query = "SELECT * FROM foods where  img_status=2";
$result = mysqli_query($conn, $query);

?>

<style>
    .pet-card {
        border: 1px solid #FF8400;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
        text-align: center;
        background-color: #fff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease-in-out;
    }
    .pet-card:hover {
        transform: scale(1.05);
    }
    .pet-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
    }
    .container {
        max-width: 1200px;
    }
</style>


        <?php while ($foods = mysqli_fetch_assoc($result)) { ?>
            <div class="col-12">
            <div class="shadow position-relative" style="border-radius: 20px;">
                <div class="position-absolute" style="right: 30px; top: 30px">
                <a href="wishlists.php" style="text-decoration: none; color: inherit;">
                <i class="ph ph-heart fs-2" style="cursor: pointer;" onclick="addToWishlist(<?php echo $food['id']; ?>, 'food')"></i>

    </a>
                </div>
                <div class="d-flex flex-column flex-md-row align-items-center">
                    <img src="<?php echo htmlspecialchars($foods['image_url']); ?>" alt="Pet food Image" />
            
            </p>
            <div class="row">
    <div class="col-12 col-md-6">
        <p class="fs-5 m-0">Name - <span style="color: #636363;"><?php echo htmlspecialchars($foods['name']); ?></span></p>
        <p class="fs-5 m-0">Description - <span style="color: #636363;"><?php echo htmlspecialchars($foods['description']); ?></span></p>
    </div>

    <div class="col-12 col-md-6">
    </div>

    <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-between mt-3">
        <div>
            <span class="fw-bold fs-3">Price - ₹<?php echo htmlspecialchars($foods['price']); ?>/-</span>
        </div>

        <!-- Form to send data to add-to-cart.php -->
        <form method="post" action="add-to-cart.php">
            <!-- Hidden fields to send product details -->
            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($foods['id']); ?>">
            <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($foods['name']); ?>">
            <input type="hidden" name="product_description" value="<?php echo htmlspecialchars($foods['description']); ?>">
            <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($foods['price']); ?>">
            
            <label for="quantity" class="d-none">Quantity:</label>
            <input type="number" name="quantity" value="1" min="1" class="d-none">  <!-- Default quantity as 1 -->

            <!-- Submit button to send data to add-to-cart.php -->
            <a href="add-to-cart.php?action=add_to_cart&product_id=11&product_type=pet" 
   class="btn d-flex align-items-center" 
   style="background-color: #252525; color: #fff;">
    <i class="ph ph-shopping-cart me-2"></i> Add to Cart
</a>

<a href="orderform.php?data=<?php echo htmlspecialchars($foods['id']); ?>" class="btn d-flex align-items-center" style="background-color: #FF8400; color: #fff;">
                                                        <i class="ph ph-lightning me-2"></i> Buy Now
                                                    </a>
                                                    <form action="orderform.php" method="GET">
                                                
                                                <input type="hidden" name="price" value="<?php echo htmlspecialchars($foods['price']); ?>">
                                            </form>
    </div>
</div>

        </div>

        <?php } ?>
    </div>
</div>

<?php include("./components/footer.php"); ?>
