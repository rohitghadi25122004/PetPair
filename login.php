<?php
    include "config/database.php";
    session_start();
    $_SESSION["status"] = 0;

    if(isset($_POST["submit"])){
        $uname = $_POST["username"];
        $pass = md5($_POST["password"]);

        // Secure SQL query (Prevent SQL Injection)
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND password=?");
        $stmt->bind_param("ss", $uname, $pass);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0){
            $user = $result->fetch_assoc();
            $_SESSION["user"] = $user["email"];
            $_SESSION["Role_id"] = $user["Role_id"];
            $_SESSION["uid"] = $user["uid"];
            
            switch ($user['Role_id']) {
                case 4:
                    header("Location: adim_panel.php");
                    exit();
                case 2:
                    header("Location: seller.php");
                    exit();
                case 3:
                    header("Location: index.php");
                    exit();
                default:
                    break;
            }
        } else {
            $_SESSION["status"] = 1;
        }
    }

    if(isset($_POST["register"])){
        $name=$_POST["full_name"];
        $email=$_POST["r_email"];
        $pass=md5($_POST["r_password"]);
        $role=$_POST["r_role"];
        $contNo=$_POST["r_mobile"];

        // Use prepared statement for registration
        $stmt = $conn->prepare("INSERT INTO users (uname, email, Password, Role_id, U_number) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $name, $email, $pass, $role, $contNo);
        $stmt->execute();
        
        if($stmt->affected_rows > 0) {
            $_SESSION["status"] = 2; // Success status
        } else {
            $_SESSION["status"] = 3; // Error status
        }
        $stmt->close();
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pet Project - Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web@2.1.1"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light shadow bg-light">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center fw-bold fs-4" style="color: #F25025;" href="/pet-project-new/index.php">
                <img src="./images/logo.png" alt=""> <span class="ms-2">PetPair</span>
            </a>
        </div>
    </nav>

    <section class="container d-flex justify-content-center p-4 align-items-center">
        <div class="col-md-4 bg-secondary p-4 rounded">
            <p class="h2 text-center text-light">Login</p>

            <?php if($_SESSION["status"] == 1): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Warning:</strong> Wrong Username or Password!!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

                <form method="POST" action="">
                <div class="mb-3">
                    <input type="text" class="form-control" name="username" placeholder="Username" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <div class="text-center">
                    
                    <button type="button" class="btn btn-link" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <p class="text-light text-decoration-none">Dont have an account? Sign up here</p>
                    </button>
                </div>

                <div class="text-center">
                    <button type="submit" name="submit" class="btn btn-warning px-5">Login</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Modal (Forgot Password) -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Register</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body mx-5 my-3">
                <form method="POST" action="">
                <!-- Full Name -->
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ph ph-user"></i></span>
                        <input type="text" class="form-control" name="full_name" placeholder="Enter your full name" required>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ph ph-envelope"></i></span>
                        <input type="email" class="form-control" name="r_email" placeholder="Enter your email" required>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ph ph-lock"></i></span>
                        <input type="password" class="form-control" name="r_password" placeholder="Enter your password" required minlength="6">
                    </div>
                </div>

                <!-- Role Selection -->
                <div class="mb-3">
                    <label class="form-label">Select Role</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ph ph-user-circle"></i></span>
                        <select class="form-select" name="r_role" required>
                            <option value="" selected disabled>Choose role</option>
                            <option value="2">Seller</option>
                            <option value="3">Customer</option>
                        </select>
                    </div>
                </div>

                <!-- Mobile Number -->
                <div class="mb-3">
                    <label class="form-label">Mobile Number</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ph ph-phone"></i></span>
                        <input type="text" class="form-control" name="r_mobile" placeholder="Enter your mobile number" required maxlength="10">
                    </div>
                </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <div class="text-center">
                    <button type="submit" name="register" class="btn btn-warning px-5">Register</button>
                </div>
            </form>                
        </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer bg-dark text-light text-center p-2 fixed-bottom">
        <p>&copy; PetPair 2024-2025</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
