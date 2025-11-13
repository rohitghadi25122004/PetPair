<?php
session_start();
require __DIR__ ."/config/database.php";
include("./components/header.php")

?>

<style>
        .form-check-input:checked {
            background-color: #FF8400;
            border-color: #FF8400;
            box-shadow: none;
        }
    </style>    
    <div class="container py-5">
        <div class="row">
            <!-- filter starts -->
            <!-- <div class="col-12 col-md-3">
                <div>
                    <div class="p-3 mb-3" style="border: 1px solid #FF8400; border-radius: 10px;">
                        <div class="row gy-3">
                            <div class="d-flex justify-content-between">
                                <span style="color: #FF8400;" class="fw-bold">Breed</span>
                                <span style="color: #FF8400;" class="fw-bold">Clear Filter</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Labrador</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Golden Retriever</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Beagle</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Bulldog</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                        </div>

                    </div>
                    <div class=" p-3 mb-3" style="border: 1px solid #FF8400; border-radius: 10px;">
                        <div class="row gy-3">
                            <div class="d-flex justify-content-between">
                                <span style="color: #FF8400;" class="fw-bold">Gender</span>
                                <span style="color: #FF8400;" class="fw-bold">Clear Filter</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Male</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Female</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>


                        </div>

                    </div>
                    <div class=" p-3 mb-3" style="border: 1px solid #FF8400; border-radius: 10px;">
                        <div class="row gy-3">
                            <div class="d-flex justify-content-between">
                                <span style="color: #FF8400;" class="fw-bold">Age</span>
                                <span style="color: #FF8400;" class="fw-bold">Clear Filter</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Puppy</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Adult</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Senior</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>

                        </div>

                    </div>
                    <div class=" p-3 mb-3" style="border: 1px solid #FF8400; border-radius: 10px;">
                        <div class="row gy-3">
                            <div class="d-flex justify-content-between">
                                <span style="color: #FF8400;" class="fw-bold">Size</span>
                                <span style="color: #FF8400;" class="fw-bold">Clear Filter</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Small</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Medium</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Large</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span style="color: #636363;">Extra Large</span>
                                <span style="color: #636363;"><input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"></span>
                            </div>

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
            </div> -->
            <!-- filter ends -->

            <!-- pets starts -->
            <div class="col-12">
                <div class="row gy-5">
                <?php
// Database query
$stmt = $conn->prepare("SELECT * FROM foods WHERE category_id = ? and img_status=2");
$stmt->bind_param("i",$_GET['id']);
if ($stmt->execute()) {
    $result = $stmt->get_result();
    $pets = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<?php if (!empty($pets)): ?>
    <?php foreach ($pets as $pet): ?>
        <div class="col-12">
            <div class="shadow position-relative" style="border-radius: 20px;">
                <div class="position-absolute" style="right: 30px; top: 30px">
                    <i class="ph ph-heart fs-2"></i>
                </div>
                <div class="d-flex flex-column flex-md-row align-items-center">
                    <img src="<?php echo htmlspecialchars($pet['image_url']); ?>" alt="Pet Image" />
                    <div class="px-md-5 p-4">
                        <p style="color: #FF8400;" class="fw-bold fs-1">Type -<?php
if ($pet['category_id'] == 2) {
    echo htmlspecialchars("Cat");
} elseif($pet['category_id'] == 3) {
    echo htmlspecialchars("Bird");
}
else{
    echo htmlspecialchars("Dog");
}
?>
                        </p>
                        <div class="row">
                            
                            <div class="col-12 col-md-6">
                                <p class="fs-5 m-0">Name - <span style="color: #636363;"><?php echo htmlspecialchars($food['name']); ?></span></p>
                                    <p class="fs-5 m-0">Description - <span style="color: #636363;"><?php echo htmlspecialchars($food['description']); ?> Years</span></p>
                            </div>
                            
                            <div class="col-12 col-md-6">
                            </div>
                            <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-between mt-3">
                                <div>
                                    <span class="fw-bold fs-3">Price - <?php echo htmlspecialchars($food['price']); ?>/-</span>
                                </div>
                                <div class="d-flex gap-2">
                                                    <button class="btn add-to-cart"
                                                        data-id="<?= $food['id'] ?>"
                                                        data-price="<?= htmlspecialchars($food['price']) ?>"
                                                        data-image="<?= htmlspecialchars($food['image']) ?>"
                                                        style="background-color: #252525; color: #fff;">
                                                        <i class="ph ph-shopping-cart me-2"></i> Add to Cart
                                                    </button>
                                    <a href="checkout.html" class="btn d-flex align-items-center" style="background-color: #FF8400; color: #fff;">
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
<?php else: ?>
    <p>No pets found.</p>
<?php endif; ?>

                  
                </div>
            </div>
            <!-- pets ends -->
        </div>
    </div>



<?php
    @include("./components/footer.php")
?>