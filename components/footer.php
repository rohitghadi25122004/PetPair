   <!-- footer starts -->
   <footer style="background-color: #252525; color: #fff">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-4">@PetWebsite@</h5>
                    <!-- <p style="font-weight: 200" class="text-primary">
                GROWEZY INFOTECH LIMITED
              </p> -->
                    <p><a href="mailto:INFO@PETPAIR.COM" class="text-decoration-none " style="color: #fff;"><i
                                class="ph ph-suitcase me-2"></i>@PETPAIR.COM</a> </p>

                    <p><a href="" class="text-decoration-none " style="color: #fff;"><i
                                class="ph ph-suitcase me-2"></i>HTTPS://PETPAIR.COM</a> </p>
                    <p><a href="tel:+91 99200 09908" class="text-decoration-none " style="color: #fff;"><i
                                class="ph ph-suitcase me-2"></i>+91
                            9786895987</a> </p>
                </div>
                <div class="col-lg-4" style="font-weight: 200">
                    <p style="font-weight: 700">Official Info</p>
                    <p style="border: 3px solid #F25025; width: 70px" class="rounded"></p>
                    <ul class="fa-ul">
                        <li class="mb-3">
                            <span class="fa-li"><i class="fa-solid fa-location-dot"></i></span> Maharashtra, India.
                        </li>

                    </ul>
                </div>
                <div class="col-lg-4">
                    <div class="row my-3 my-lg-0">
                        <div class="col-6" style="font-weight: 200">
                            <p style="font-weight: 700">Company</p>
                            <p style="border: 3px solid #F25025; width: 70px" class="rounded"></p>
                            <p><a href="index.php" class="text-decoration-none " style="color: #fff;">Home</a></p>
                            <p><a href="about.php" class="text-decoration-none " style="color: #fff;">About</a></p>
                            <p><a href="contact.php" class="text-decoration-none " style="color: #fff;">Contact</a></p>
                            

                        </div>
                        <div class="col-6" style="font-weight: 200">
                            <p style="font-weight: 700">Important</p>
                            <p style="border: 3px solid #F25025; width: 70px" class="rounded"></p>
                            <p>Privacy Policy</p>
                            <p>Terms & Condition</p>
                            <p>Project Overview</p>
                            <!-- <p>Result Finder</p>
                  <p>Explore Tools</p> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer ends -->

    <!-- login form modal starts -->
    <div class="modal fade" id="login-form-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-body">
                    <div class="row align-items-center login-modal">
                        <div class="col-6">
                            <div class="p-5">
                                <h3 class="text-primary text-center fw-bold fs-1">Log In</h3>
                                <p style="color: #636363;" class="text-center">"Welcome Back! Your Pets Await!"</p>

                                <form>
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="loginEmail"
                                            placeholder="Email Address" style="border-radius: 10px;">
                                        <label for="loginEmail">Email Address</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control" id="loginPassword"
                                            placeholder="Enter your password" style="border-radius: 10px;">
                                        <label for="loginPassword">Password</label>
                                        <a href="#"
                                            style="font-size: 12px; color: #FF8400; display: block; margin-top: 5px;">
                                            Forgot Password?
                                        </a>
                                    </div>

                                    <button type="submit" class="login-btn btn btn-primary text-white w-100">
                                        Continue
                                    </button>

                                    <!-- Register Link -->
                                    <p class="text-center mt-3">
                                        Don't have an account?
                                        <a href="#" class="register-btn" style="color: #FF8400;">
                                            Register Here
                                        </a>
                                    </p>
                                </form>
                            </div>
                        </div>
                        <div class="col-6">
                            <img src="./images/login-form-image.png" alt="Login Image" class="img-fluid">
                        </div>
                    </div>

                    <div class="row p-4 p-md-5 d-none register-modal">
                        <div class="d-flex flex-column justify-content-center">
                            <h3 class="text-primary text-center fw-bold fs-1">
                                Register
                            </h3>
                            <p style="color: #636363;" class="text-center">"Welcome Back! Your Pets Await!"</p>

                            <div>
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" required style="border-radius: 10px;" id="first-name"
                                                class="form-control" id="floatingInput" placeholder="name@example.com">
                                            <label for="floatingInput">First Name</label>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" required style="border-radius: 10px;" id="last-name"
                                                class="form-control" id="floatingInput" placeholder="name@example.com">
                                            <label for="floatingInput">Last Name</label>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="email" required style="border-radius: 10px;" id="email"
                                                class="form-control" id="floatingInput" placeholder="name@example.com">
                                            <label for="floatingInput">Email Id</label>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <!-- <div class="form-floating mb-3">
                                            <input type="tel" required style="border-radius: 10px;" id="phone"
                                                class="form-control" id="floatingInput" placeholder="name@example.com">
                                            <label for="floatingInput">Phone No</label>
                                        </div> -->
                                    </div>
                                    <div>
                                        <button style="width: 100%;" id="register-continue-btn"
                                            class="px-1 py-2 fs-6  btn btn-primary text-white">
                                            Continue
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row p-4 p-md-5 d-none register-password-modal">
                        <div class="d-flex flex-column justify-content-center">
                            <h3 class="text-primary text-center fw-bold fs-1">
                                Register
                            </h3>
                            <p style="color: #636363;" class="text-center">"Welcome Back! Your Pets Await!"</p>

                            <div>
                                <div class="row">
                                    <div class="col-12 ">
                                        <div class="form-floating mb-3">
                                            <input type="text" style="border-radius: 10px;" class="form-control"
                                                id="password-create" placeholder="name@example.com">
                                            <label for="floatingInput">New Password</label>
                                        </div>
                                    </div>
                                    <div class="col-12 ">
                                        <div class="form-floating mb-3">
                                            <input type="text"  class="form-control" id="password-create-confirm"
                                                placeholder="Password" style="border-radius: 10px;">
                                            <label for="floatingPassword">Password</label>
                                            <!-- Eye icon to toggle password visibility -->
                                            <button type="button"
                                                class="btn btn-link position-absolute top-50 end-0 translate-middle-y pe-2"
                                                class="togglePassword">
                                                <!-- <i class="ph ph-eye me-2" style="color: #686868;"></i> -->
                                            </button>
                                        </div>

                                    </div>

                                    <div>
                                        <button  style="width: 100%;"
                                            class="px-1 py-2 fs-6   btn btn-primary text-white" id="create-password">
                                            Create Password
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row p-4 p-md-5 d-none awesome-modal">
                        <div class="d-flex flex-column justify-content-center">
                            <h3 class="text-primary text-center fw-bold fs-1">
                                <img src="./images/okay.png" alt="">
                            </h3>
                            <h2 style="color: #FF8400;" class="text-center">Pawsome! </h2>
                            <h3 style=" color: #636363;" class="text-center">You’ve Logged In Successfully!</h3>


                        </div>
                    </div>

                    <div class="row p-4 p-md-5 d-none">
                        <div class="d-flex flex-column justify-content-center">
                            <h3 class="text-primary text-center fw-bold fs-1">
                                <img src="./images/okay.png" alt="">
                            </h3>
                            <h2 style="color: #FF8400;" class="text-center">Pawsome! </h2>
                            <h3 style=" color: #636363;" class="text-center">You’ve Registered Successfully!</h3>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- login form modal ends -->

    
    <!-- profile modal starts -->
    <div class="modal fade" id="profile-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <!-- <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1> -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="padding: 1.5rem !important">
        <div class="row gy-3" > 
            <div class="col-12">
            <div class="d-flex justify-content-center align-items-center ">
            <img width="70px" src='https://avataaars.io/?avatarStyle=Circle&topType=ShortHairTheCaesar&accessoriesType=Round&hairColor=Auburn&facialHairType=MoustacheFancy&facialHairColor=Platinum&clotheType=Overall&clotheColor=Gray02&eyeType=Happy&eyebrowType=SadConcernedNatural&mouthType=Twinkle&skinColor=Pale'
            />
                </div>
            </div>
        <div class="col-12 px-5">
                <div class="d-flex justify-content-between align-items-center ">
                    <p class="fw-bold fs-4">Edit Profile<span>
                    <p class="fw-bold fs-4">
    <a class="text-decoration-none text-danger logout-btn" href="#">
        <i class="fa-solid fa-right-from-bracket me-2"></i> Log Out
    </a>
</p>
                </div>
            </div>
            <div class="col-12 px-5">
                <div class="d-flex justify-content-between align-items-center ">
                    <p class="fw-bold fs-4">Switch to Seller<span>
                    <p class="fw-bold fs-2"><a class="text-decoration-none" style="color: #252525" href="seller.php">></a><span>
                </div>
            </div>
        </div>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
    </div>
  </div>
</div>
    <!-- profile modal ends -->







    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <script>
        $(document).ready(function () {
            // $("#password-form-modal").click(function () {
            //     $("#register-form-modal").modal("hide")
            // })

            // $(".login-continue-btn").click(function () {
            //     $(".modal").modal("hide")
            // })
        })

        // Toggle password visibility
        // Get all elements with class 'togglePassword'
        var togglePasswordButtons = document.getElementsByClassName('togglePassword');

        // Loop through all elements with the class 'togglePassword'
        for (var i = 0; i < togglePasswordButtons.length; i++) {
            togglePasswordButtons[i].addEventListener('click', function () {
                var passwordField = document.getElementById('floatingPassword');
                var eyeIcon = document.getElementById('eyeIcon');

                // Toggle the input type between password and text
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    eyeIcon.classList.remove('ph-eye');
                    eyeIcon.classList.add('ph-eye-slash');
                } else {
                    passwordField.type = 'password';
                    eyeIcon.classList.remove('ph-eye-slash');
                    eyeIcon.classList.add('ph-eye');
                }
            });
        }


        // register script starts
        $(document).ready(function () {
    // Open register modal
    $(".register-btn").on("click", function (e) {
        e.preventDefault();
        $(".login-modal").addClass("d-none");
        $(".register-modal").removeClass("d-none");
    });

    // Continue to password setup
    $(document).on("click", "#register-continue-btn", function (e) {
        e.preventDefault();

        let first_name = $("#first-name").val().trim();
        let last_name = $("#last-name").val().trim();
        let email = $("#email").val().trim();
        // let phone = $("#phone").val().trim();

        if (first_name === "" || last_name === "" || email === "") {
            alert("Please fill all fields!");
            return;
        }

        $("#register-continue-btn").data("userData", {
            first_name: first_name,
            last_name: last_name,
            email: email,
        });

        $(".register-modal").addClass("d-none");
        $(".register-password-modal").removeClass("d-none");
    });

    $(document).on("click", "#create-password", function (e) {
        e.preventDefault();

        let password = $("#password-create").val().trim();
        let passwordConfirm = $("#password-create-confirm").val().trim();

        if (password === "" || passwordConfirm === "") {
            alert("Please fill all fields!");
            return;
        }

        if (password !== passwordConfirm) {
            alert("Passwords do not match!");
            return;
        }

        let userData = $("#register-continue-btn").data("userData");
        userData.password = password;

        console.log(userData); 

        $.ajax({
            type: "POST",
            url: "postpages/auth/register.php",
            data: JSON.stringify(userData),
            contentType: "application/json",
            beforeSend: function () {
                $("#create-password").html(`<div class="spinner-grow" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>`);
            },
            success: function (response) {
                // alert(response.message);
                $("#create-password").text(`Submit`);
                $(".register-password-modal").addClass("d-none");
                $(".awesome-modal").removeClass("d-none");

                setTimeout(() => {
                    window.location.reload();
                }, 3000);
            },
            error: function (err) {
                console.log(err)
                alert("Something went wrong " + err);
            }
        });
    });
});


        // register script ends
     

    </script>

    <script>
           $(document).ready(function(){
            $(".login-btn").click(function(e){
                e.preventDefault()
                let email = $("#loginEmail").val()
                let password = $("#loginPassword").val()
                loginData = {
                    email:email,
                    password:password
                }
                $.ajax({
                    type:"POST",
                    url:"postpages/auth/login.php",
                    data:JSON.stringify(loginData),
                    beforeSend:function(){
    
                    },
    
                    success:function(response){
                        if(response.status == "error"){
                            alert("Username or password incorrect")
                            return
                            
                        }
                        else{

                            window.location.reload()
                        }

                        //alert(response.message)
                    },
    
                    error:function(error){
                        alert("Something went wrong")
                    }
    
                })
            })
        })
    </script>

  

<script>
document.querySelector(".logout-btn").addEventListener("click", function (event) {
    event.preventDefault(); // Prevent default link behavior

    fetch("postpages/auth/logout.php", {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/json"
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            window.location.href = "index.php"; // Redirect to login page
        }else {
            alert("Logout failed. Please try again.");
        }
    })
    .catch(error => console.error("Error:", error));
});
</script>


</body>

</html>