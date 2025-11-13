<?php
session_start();
@include("./components/header.php")
?>
    <!-- card section starts -->
    <section class="container py-5">
    <div class="d-flex flex-row justify-content-center gap-4" style="overflow-x: auto; white-space: nowrap;">
        <!-- Dogs Card -->
        <div class="card" style="width: 18rem; display: inline-block; border-radius: 20px; background-color: #FFF4AC;">
            <a class="text-decoration-none" style="color: #212529;" href="pets.php?id=1">
                <div class="d-flex align-items-center justify-content-center flex-column">
                    <img src="./images/dogs.png" class="img-fluid" alt="">
                    <p class="fw-bold fs-1">Dogs</p>
                </div>
            </a>
        </div>
        <!-- Cats Card -->
        <div class="card" style="width: 18rem; display: inline-block; border-radius: 20px; background-color: #F4ECCE;">
            <a class="text-decoration-none" style="color: #212529;" href="pets.php?id=2">
                <div class="d-flex align-items-center justify-content-center flex-column">
                    <img src="./images/cats.png" class="img-fluid" alt="">
                    <p class="fw-bold fs-1">Cats</p>
                </div>
            </a>
        </div>
        <!-- Birds Card -->
        <div class="card" style="width: 18rem; display: inline-block; border-radius: 20px; background-color: #FBE7C6;">
            <a class="text-decoration-none" style="color: #212529;" href="pets.php?id=3">
                <div class="d-flex align-items-center justify-content-center flex-column">
                    <img src="./images/birds.png" class="img-fluid" alt="">
                    <p class="fw-bold fs-1">Birds</p>
                </div>
            </a>
        </div>
    </div>
</section>


    </section>
    <!-- card section ends -->

    <?php

@include("./components/footer.php")
?>