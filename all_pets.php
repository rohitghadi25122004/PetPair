<?php
session_start();
require __DIR__ . "/config/database.php";
include("./components/header.php");

// Fetch all pets from the database

$query = "SELECT * FROM pets where img_status=2";
$result = mysqli_query($conn, $query);

?>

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
        
    }
    
</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<div class="container py-5">
    <div class="row">
        <!-- filter starts -->
        <div class="col-12 col-md-3">
            <div>
                <div class="p-3 mb-3" style="border: 1px solid #FF8400; border-radius: 10px;">
                    <div class="row gy-3">
                    <div class="filter-header">
    <span class="left">Breed</span>
    <span class="right">
        <a href='pets.php' class='clear-filter'>Clear Filter</a>
    </span>
</div>

                        <?php
$con = mysqli_connect("localhost", "root", "", "petpair",port:3306);

if (!$con) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM breeds";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<div class='filter-section'>";
  
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='filter-item'>
                <label>
                    <input type='checkbox' name='breed_filter[]' value='" . htmlspecialchars($row['breed_name']) . "'>
                    " . htmlspecialchars($row['breed_name']) . "
                </label>
              </div>";
    }

    echo "</div>";
} else {
    echo "<p>No breeds found.</p>";
}

mysqli_close($con);
?>
                    </div>

                </div>
              
                
                
                <div class=" p-3 mb-3" style="border: 1px solid #FF8400; border-radius: 10px;">
                    <div class="row gy-3">
                        <div class="d-flex justify-content-between">
                            <span style="color: #FF8400;" class="fw-bold">Coat Type</span>
                            <span style="color: #FF8400;" class="fw-bold">Clear Filter</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: #636363;">Short</span>
                            <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                    id="flexCheckDefault"></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: #636363;">Medium</span>
                            <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                    id="flexCheckDefault"></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: #636363;">Long</span>
                            <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                    id="flexCheckDefault"></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: #636363;">Curly</span>
                            <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                    id="flexCheckDefault"></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: #636363;">Hypoallergenic</span>
                            <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                    id="flexCheckDefault"></span>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        <!-- filter ends -->



        <?php while ($pet = mysqli_fetch_assoc($result)) { ?>
            
                            
                                    <div class="col-12">
                            <div class="shadow position-relative" style="border-radius: 20px;">
                            <div class="position-absolute" style="right: 30px; top: 30px">
    <a href="wishlists.php" style="text-decoration: none; color: inherit;">
    <i class="ph ph-heart fs-2" style="cursor: pointer;" onclick="addToWishlist(<?php echo $product['id']; ?>, 'pet')"></i>
    <a class="navbar-brand fw-bold fs-4" href="wishlists.php">
                        <i class="fas fa-heart" style="color:#000"></i>
                    </a>

    </a>
</div>

                                <div class="d-flex flex-column flex-md-row align-items-center">
                                    <img src="<?php echo htmlspecialchars($pet['image']); ?>" alt="Pet Image" />
                                    <div class="px-md-5 p-4">
                                        </p>
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <p class="fs-5 m-0">Breed - <span style="color: #636363;"><?php echo htmlspecialchars($pet['breed']); ?></span></p>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <p class="fs-5 m-0">Food - <span style="color: #636363;"><?php echo htmlspecialchars($pet['food']); ?></span></p>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <p class="fs-5 m-0">Environment - <span style="color: #636363;"><?php echo htmlspecialchars($pet['environment']); ?></span></p>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <p class="fs-5 m-0">Age - <span style="color: #636363;"><?php echo htmlspecialchars($pet['age']); ?> Years</span></p>
                                            </div>
                                            <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-between mt-3">
                                                <div>
                                                    <span class="fw-bold fs-3">Price - <?php echo htmlspecialchars($pet['price']); ?>/-</span>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <a href="add-to-cart.php" class="btn d-flex align-items-center" style="background-color: #252525; color: #fff;">
                                                        <i class="ph ph-shopping-cart me-2"></i> Add to Cart
                                                    </a>
                                                    <a href="orderform.php" class="btn d-flex align-items-center" style="background-color: #FF8400; color: #fff;">
                                                        <i class="ph ph-lightning me-2"></i> Buy Now

                                                        
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
        <?php } ?>

      
    </div>
</div>



