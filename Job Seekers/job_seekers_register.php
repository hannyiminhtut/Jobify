<?php include("../config.php"); ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>job_seekers_register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css?v=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
        .creation { 
            border: 1px solid rgb(0, 191, 255);
            background-color: #FFFFFF10;
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-container {
            display: flex;
            align-items: center;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 0;
            background: white;
        }

        .password-container input {
            flex: 1;
            width: 100%;
            height: 24px; /* Ensure same height as other input fields */
            border: none;
            padding: 10px;
            outline: none;
            box-sizing: border-box;
        }

        .password-container i {
            cursor: pointer;
            font-size: 1.2rem;
            color: black;
            padding: 10px;
            display: flex;
            align-items: center;
        }

        /* Error messages */
        .error-message {
            color: red;
            font-size: 14px;
            display: none;
        }

        .logo-text {
                            font-family: 'Poppins', sans-serif;                /* You can replace this with any font you prefer */
                            font-weight: bold;
                            font-size: 23px;  /* Adjust font size as needed */
                            color:skyblue;  /* Change this to your desired text color */
                            text-transform: uppercase;  /* Optional: Makes the text all uppercase */
                            letter-spacing: 2px;  /* Optional: Adjusts spacing between letters */
                    }

    </style>
  
  </head>
  <body>
  <div class="rounded-3 p-2 shadow nav-creation">
    <nav class="navbar navbar-expand-lg bg-transparent">
        <div class="container-fluid">
            <a class="navbar-brand rounded-3" href="../index.php"><span class="logo-text">JOBIFY</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item mx-3 fw-normal fs-5">
                <a class="nav-link" aria-current="page" href="../index.php">Home</a>
                </li>
                <li class="nav-item mx-3 fw-normal fs-5">
                <a class="nav-link" href="jobs_by_category.php">Jobs By Category</a>
                </li> 
                <li class="nav-item mx-3 fw-normal fs-5">
                <a class="nav-link" href="../Companies/all_companies.php">All Companies</a>
                </li> 
                <li class="nav-item mx-3 fw-normal fs-5">
                    <a class="nav-link" href="job_seekers_login.php">Login</a>
                </li>
            </ul>
            <div class="d-flex mx-3">
                <!--
                <a href="job_seekers_register.php" class="btn btn-primary mx-2 btn-creation " >Register</a>
                <a href="companies_functions.php" class="btn btn-primary btn-creation" >Companies<br>Post Jobs and Find Talent</a>-->
                <a href="job_seekers_register.php" class="btn btn-outline-primary mx-3 nav-btn btn-creation">Register</a>
                <a href="../Companies/companies_functions.php" class="btn btn-outline-primary nav-btn btn-creation">Companies</a>
            </div>
            <!-- Search form will be shown in the middle of main page 
            <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
            -->
            </div>
        </div>
    </nav>
</div>
        <div class="container p-3" action="" method="POST">
            <?php
                if(isset($_SESSION['noti'])){
                    echo $_SESSION['noti'];
                    unset($_SESSION['noti']);
                }

            ?>
        <div class="row">
        <div class="col-md-3 p-3"></div>
        <div class="col-md-6 p-3">
            <div class="rounded-3 p-3 creation">
                <form id="registerForm" class="row g-2" method="POST" action="">
                    <div class="col-md-12">
                        <h5 style="color:white;">Sign Up to create profile</h5>
                    </div>
                    <div class="col-md-12">
                        <label for="firstname" class="form-label text-white">First name</label>
                        <input type="text" class="form-control" name="firstname" required>
                    </div>
                    <div class="col-md-12">
                        <label for="lastname" class="form-label text-white">Last name</label>
                        <input type="text" class="form-control" name="lastname" required>
                    </div>
                    <div class="col-md-12">
                        <label for="email" class="form-label text-white">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="error-message" id="emailError">Email must be all lowercase and contain "@".</div>
                    </div>

                    <!-- Password Field -->
                    <div class="col-md-12 password-wrapper mb-2">
                        <label for="password" class="form-label text-white">Password</label>
                        <div class="password-container">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <i class="bi bi-eye-slash" id="togglePassword"></i>
                        </div>
                        <div class="error-message" id="passwordError">
                            Password must be at least 8 characters long, including:<br>
                            - At least one uppercase letter<br>
                            - At least one lowercase letter<br>
                            - At least one number<br>
                            - At least one special character
                        </div>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="col-md-12 password-wrapper mb-2">
                        <label for="confirm_password" class="form-label text-white">Confirm Password</label>
                        <div class="password-container">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            <i class="bi bi-eye-slash" id="toggleConfirmPassword"></i>
                        </div>
                        <div class="error-message" id="confirmPasswordError">Passwords do not match!</div>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-outline-primary" type="submit">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
        
        </div>
<script>
    const togglePassword = document.querySelector("#togglePassword");
    const toggleConfirmPassword = document.querySelector("#toggleConfirmPassword");
    const password = document.querySelector("#password");
    const confirmPassword = document.querySelector("#confirm_password");
    const email = document.querySelector("#email");
    
    // Password validation regex
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

    togglePassword.addEventListener("click", function () {
        password.type = password.type === "password" ? "text" : "password";
        this.classList.toggle("bi-eye");
        this.classList.toggle("bi-eye-slash");
    });

    toggleConfirmPassword.addEventListener("click", function () {
        confirmPassword.type = confirmPassword.type === "password" ? "text" : "password";
        this.classList.toggle("bi-eye");
        this.classList.toggle("bi-eye-slash");
    });

    document.getElementById("registerForm").addEventListener("submit", function (event) {
        let valid = true;

        // Email validation (must be lowercase and contain "@")
        if (email.value !== email.value.toLowerCase() || !email.value.includes("@")) {
            document.getElementById("emailError").style.display = "block";
            valid = false;
        } else {
            document.getElementById("emailError").style.display = "none";
        }

        // Password validation
        if (!passwordRegex.test(password.value)) {
            document.getElementById("passwordError").style.display = "block";
            valid = false;
        } else {
            document.getElementById("passwordError").style.display = "none";
        }

        // Confirm password validation
        if (password.value !== confirmPassword.value) {
            document.getElementById("confirmPasswordError").style.display = "block";
            valid = false;
        } else {
            document.getElementById("confirmPasswordError").style.display = "none";
        }

        // Prevent form submission if validation fails
        if (!valid) {
            event.preventDefault();
        }
    });
</script> 

    
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>

<!-- Handling form -->

<?php
    if($_SERVER['REQUEST_METHOD'] == "POST"){

       $firstname = $_POST['firstname'];
       $lastname = $_POST['lastname'];
       $email = $_POST['email'];
       $password = md5($_POST['password']);
       $confirm = md5($_POST['confirm']);
      

       $sqltest = "SELECT * FROM job_seekers where email='$email' ";
       $restest = mysqli_query($conn,$sqltest);
       $counttest = mysqli_num_rows($restest);
       if($counttest == 1){
            $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                                  Email already exists!
                                </div>';
        header('location:'. SITEURL . 'Job Seekers/job_seekers_register.php');
        die();

       }else{

       $sql = "insert into job_seekers (first_name,last_name,email,password) values ('$firstname','$lastname','$email','$password')";
       $res = mysqli_query($conn,$sql);
    
       }
       
       if($res){
        $_SESSION['noti'] = '<div class="alert alert-success" role="alert">
                               Account successfully created
                            </div>';
        header('location:'. SITEURL . 'Job Seekers/job_seekers_login.php');

       }else{
        $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                                Account creation failed & Please try again!
                            </div>';
         header('location:'. SITEURL . 'Job Seekers/job_seekers_register.php');

       }
    }

?>