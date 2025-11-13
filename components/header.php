<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Bootstrap JS for Dropdown Fix -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>

    
    <title>Pet Project</title>
    
    <style>
        /* Navbar Styling */
        .navbar {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar .nav-link {
            font-size: 16px;
            font-weight: 500;
            color: #333;
            transition: color 0.3s ease-in-out;
        }

        .navbar .nav-link:hover, 
        .navbar .nav-link.active {
            color: #F25025;
        }

        /* Dropdown Menu */
        .dropdown-menu {
            border-radius: 8px;
            border: none;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            font-size: 15px;
            padding: 10px 20px;
            transition: background 0.3s;
        }

        .dropdown-item:hover {
            background: #F25025;
            color: #fff;
        }

        /* Profile Image */
        .profile-dropdown {
            position: relative;
            display: inline-block;
        }

        .profile-img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.3s ease-in-out;
            object-fit: cover;
        }

        .profile-img:hover {
            transform: scale(1.1);
        }

        /* Show dropdown on hover */
        .profile-dropdown:hover .dropdown-menu {
            display: block;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            position: absolute;
            z-index: 1000;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center fw-bold fs-4" style="color: #F25025;" href="/pet-project-new/index.php">
                <img src="./images/logo.png" alt="PetPair Logo"> <span class="ms-2">PetPair</span>
            </a>
            
            <!-- Navbar Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
                aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarScroll">
                <ul class="navbar-nav mx-auto my-2 my-lg-0 navbar-nav-scroll">
                    <li class="nav-item me-4"><a class="nav-link active" href="index.php">Home</a></li>

                    <!-- Food Dropdown -->
                    <li class="nav-item dropdown me-4">
                        <a class="nav-link dropdown-toggle" href="#" id="foodDropdown" role="button" data-bs-toggle="dropdown">
                            Food
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="getFood.php?id=1">Dog Food</a></li>
                            <li><a class="dropdown-item" href="getFood.php?id=2">Cat Food</a></li>
                            <li><a class="dropdown-item" href="getFood.php?id=3">Bird Food</a></li>
                            <li><a class="dropdown-item" href="all_foods.php">All</a></li>
                        </ul>
                    </li>

                    <!-- Pets Dropdown -->
                    <li class="nav-item dropdown me-4">
                        <a class="nav-link dropdown-toggle" href="#" id="petsDropdown" role="button" data-bs-toggle="dropdown">
                            Pets
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="pets.php?id=1">Dog</a></li>
                            <li><a class="dropdown-item" href="pets.php?id=2">Cat</a></li>
                            <li><a class="dropdown-item" href="pets.php?id=3">Bird</a></li>
                            <li><a class="dropdown-item" href="all_pets.php">All</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown me-4">
                        <a class="nav-link dropdown-toggle" href="#" id="petsDropdown" role="button" data-bs-toggle="dropdown">
                          Acessories
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="getacessories.php?id=1">Belt</a></li>
                            <li><a class="dropdown-item" href="getacessories.php?id=2">food bowl</a></li>
                            <li><a class="dropdown-item" href="getacessories.php?id=3">dog bed</a></li>
                            <li><a class="dropdown-item" href="all_accessories.php">All</a></li>
                        </ul>
                    </li>

                    <li class="nav-item me-4"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item me-4"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item me-4"><a class="nav-link" href="order.php">My orders</a></li>
                </ul>

                <!-- Icons -->
                <div class="d-flex align-items-center gap-3">
                    <a class="navbar-brand fw-bold fs-4" href="viewcart.php" title="View Cart">
                        <i class="fas fa-shopping-cart"></i>
                    </a>
                    <a class="navbar-brand fw-bold fs-4" href="view_wishlist.php" title="View Wishlist">
                        <i class="fas fa-heart"></i>
                    </a>

                    <!-- Profile Dropdown -->
                    <?php if (isset($_SESSION['user_id'])): 
                        $userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User';
                        $avatarURL = "https://ui-avatars.com/api/?name=" . urlencode($userName) . "&background=random";
                    ?>
                        <div class="profile-dropdown">
                            <img class="profile-img" src="<?= $avatarURL; ?>" alt="Profile">
                            <ul class="dropdown-menu text-center">
                                <li><a class="dropdown-item" href="edit_p.php">Edit Profile</a></li>
                                <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="profile-dropdown">
                            <img class="profile-img" src="./images/okay.png" alt="Default Profile">
                            <ul class="dropdown-menu text-center">
                                <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                                <li><a class="dropdown-item" href="./logout.php">Logout</a></li>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Debugging: Print session variables -->
    <script>
        console.log(<?php echo json_encode($_SESSION); ?>);
    </script>

</body>
</html>
