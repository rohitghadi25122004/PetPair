<?php
session_start();

if (isset($_GET['warning'])) {
    $warningMessage = "Last Warning! Otherwise, you will be blocked.";
}


if(!isset($_SESSION["user"])){
    header("Location:login.php");
}
if($_SESSION["Role_id"]!=3){
    $_SESSION["status"]=2;
    header("Location:login.php");
}
include("./components/header.php")


?>

<!-- hero section starts -->
<div style="background-color: rgba(255, 210, 161, 0.511);" style="border-bottom-right-radius: 50%;">
    <div class="container py-5 ">



        <div class="row gy-5 align-items-center">
            <div class="col-12 col-md-6 ">
                <p class="fw-bold display-3">Pairs With Their Ideal Owners.</p>
                <p>Welcome to PetPair Whare pet lovers can find expert care tips adoptions options and essential
                    products for their furry friends Join our comunity and gave your pets the love they deserve!</p>
                <div class="d-flex col-md-8">
                    <input type="text" style="border-color: transparent; box-shadow: none;"
                        placeholder="Search here" class="form-control py-3"><a
                        class="btn d-flex justify-content-between align-items-center"
                        style=" background-color: #FF8400; color: #fff;"><i class="ph ph-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-12 col-md-6 justify-content-between">
                <img src=" ./images/hero.png" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</div>
<!-- hero section ends -->


<!-- furry friends awaits section starts -->
<section class="mt-5" style="background-color: #FFD1A1;">
    <div class="container py-4">
        <div class="text-center">
            <h3 class="fw-bold">"Furry Friends Await!"</h3>
            <h3>Explore pets by categories to find your perfect companion.</h3>
        </div>
    </div>
</section>
<!-- furry friends awaits section ends -->

<!-- card section starts -->
<section class="container py-5">
    <div class="row gap-5 gap-md-0">
        <div class="col-12 col-md-4">
            <a class="text-decoration-none" style="color: #212529;" href="pet-category.php">

                <div class="h-100" style="border-radius: 20px;background-color: #FDE3A8;">
                    <div class="d-flex align-items-center justify-content-center flex-column">
                        <img src="./images/card-1.png" class="img-fluid" alt="">
                        <p class="fw-bold fs-1">Pets</p>
                    </div>
                </div>
            </a>

        </div>
        <div class="col-12 col-md-4">

            <a class="text-decoration-none" style="color: #212529;" href="foods.html" target="_blank">

                <div class="h-100 p-3" style="border-radius: 20px;background-color: #FEC86C;">
                    <div class="d-flex align-items-center justify-content-center flex-column">
                        <img src="./images/card-2.png" class="img-fluid" alt="">
                        <p class="fw-bold fs-1">Foods</p>
                    </div>
                </div>
            </a>

        </div>
        <div class="col-12 col-md-4">
            <a class="text-decoration-none" style="color: #212529;" href="accessories.html">

                <div class="h-100 p-3" style="border-radius: 20px;background-color: #C6F5E4;">
                    <div class="d-flex align-items-center justify-content-center flex-column">
                        <img src="./images/card-3.png" class="img-fluid" alt="">
                        <p class="fw-bold fs-1">Accessories</p>
                    </div>
                </div>
            </a>

        </div>
    </div>
</section>
<!-- card section ends -->

<?php
@include("./components/footer.php")
?>