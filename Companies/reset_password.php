<?php include("../config.php"); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=1">
    <script>
        function validateForm() {
            let password = document.getElementById("password").value;
            let repassword = document.getElementById("repassword").value;
            let passwordError = document.getElementById("passwordError");
            let confirmPasswordError = document.getElementById("confirmPasswordError");
            let passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
            let valid = true;

            passwordError.innerText = "";
            confirmPasswordError.innerText = "";

            if (!passwordRegex.test(password)) {
                passwordError.innerText = "Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
                valid = false;
            }
            if (password !== repassword) {
                confirmPasswordError.innerText = "Passwords do not match.";
                valid = false;
            }
            return valid;
        }

        function togglePasswordVisibility(id, iconId) {
            let input = document.getElementById(id);
            let icon = document.getElementById(iconId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>
    <style>
        .creation {
                    border: 1px solid rgb(0, 191, 255);
                    background-color: #FFFFFF10;
                }
    </style>
</head>
<body>
<div class="rounded-3 p-2 shadow nav-creation">
    <nav class="navbar navbar-expand-lg bg-transparent">
        <div class="container-fluid">
            <a class="navbar-brand rounded-3" href="#"><img src="../images/job search.png" height="55px" width="80px"/></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item mx-3 fw-normal fs-5">
                <a class="nav-link" aria-current="page" href="../index.php">Home</a>
                </li>
                <li class="nav-item mx-3 fw-normal fs-5">
                <a class="nav-link" href="../Job Seekers/jobs_by_category.php">Jobs By Category</a>
                </li> 
                <li class="nav-item mx-3 fw-normal fs-5">
                <a class="nav-link" href="all_companies.php">All Companies</a>
                </li> 
                <li class="nav-item mx-3 fw-normal fs-5">
                    <a class="nav-link" href="../Job Seekers/job_seekers_login.php">Login</a>
                </li>
            </ul>
            <div class="d-flex mx-3">
                <!--
                <a href="job_seekers_register.php" class="btn btn-primary mx-2 btn-creation " >Register</a>
                <a href="companies_functions.php" class="btn btn-primary btn-creation" >Companies<br>Post Jobs and Find Talent</a>-->
                <a href="../Job Seekers/job_seekers_register.php" class="btn btn-outline-primary mx-3 nav-btn btn-creation">Register</a>
                <a href="companies_functions.php" class="btn btn-outline-primary nav-btn btn-creation">Companies</a>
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
<br><br>
<div class="container p-3">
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
                    <form class="row g-3" method="POST" action="" onsubmit="return validateForm()">
                        <div class="col-md-12 text-center">
                            <h5 style="color:white;"><i class="fa-solid fa-key"></i> Reset Password</h5>
                        </div>
                        <div class="col-md-12">
                            <label for="email" class="form-label text-white">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-12">
                            <label for="password" class="form-label text-white">New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="password" required>
                                <span class="input-group-text" onclick="togglePasswordVisibility('password', 'togglePasswordIcon')">
                                    <i class="fa fa-eye-slash" id="togglePasswordIcon"></i>
                                </span>
                            </div>
                            <small class="text-danger" id="passwordError"></small>
                        </div>
                        <div class="col-md-12">
                            <label for="repassword" class="form-label text-white">Confirm New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="repassword" id="repassword" required>
                                <span class="input-group-text" onclick="togglePasswordVisibility('repassword', 'toggleRepasswordIcon')">
                                    <i class="fa fa-eye-slash" id="toggleRepasswordIcon"></i>
                                </span>
                            </div>
                            <small class="text-danger" id="confirmPasswordError"></small>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-outline-primary" type="submit">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js"></script>
</body>
</html>

<?php 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $repassword = $_POST['repassword'];
    
    // Check if email exists
    $check_email_sql = "SELECT * FROM companies WHERE email='$email'";
    $check_email_result = mysqli_query($conn, $check_email_sql);
    
    if (mysqli_num_rows($check_email_result) == 0) {
        $_SESSION['noti'] = '<div class="alert alert-danger">Email does not exist.</div>';
        header("Location: reset_password.php");
        exit();
    }
    
    $hashed_password = md5($password);
    $sql = "UPDATE companies SET password='$hashed_password' WHERE email='$email'";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['noti'] = '<div class="alert alert-success">Password reset successfully.</div>';
        header("Location: companies_login.php");
    } else {
        $_SESSION['noti'] = '<div class="alert alert-danger">Error resetting password.</div>';
        header("Location: reset_password.php");
    }
}
?>