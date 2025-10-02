<?php include("../config.php"); ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>job_seekers_login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css?v=1">
    <style>
              .creation {
            border: 1px solid rgb(0, 191, 255);
            background-color: #FFFFFF10;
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
<br><br>
    <div class="container p-3 ">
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
                    <form class="row g-3" method="POST" action="">
                        <div class="col-md-12">
                            <h5 style="color:white;">Sign in with job seeker account</h5>
                        </div>
                        <div class="col-md-12 ">
                            <label for="inputEmail" class="form-label text-white">Email</label>
                            <input type="email" class="form-control me-2 search-job" name="email" required>
                        </div>
                        <div class="col-md-12 ">
                            <label for="password" class="form-label text-white">Password</label>
                            <input type="password" class="form-control me-2 search-job" name="password" required>
                        </div>
                        <div clss="col-12"><a href="reset_password.php" class="text-decoration-none">Forgot Password?</a></div>
                        <div class="col-12  ">
                            <button class="btn btn-outline-primary nav-btn btn-creation" type="submit">Login</button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
        

    
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>

<!-- Handling login form -->

<?php 
   
    if($_SERVER['REQUEST_METHOD']== 'POST'){
        $email = $_POST['email'];
        $password = md5($_POST['password']);

        $sql = "SELECT * FROM job_seekers where email='$email' AND password='$password' ";
        $res = mysqli_query($conn,$sql);
        $count = mysqli_num_rows($res);
        
        if($count == 1){
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $password;
            $_SESSION['login'] = '<div class="alert alert-success" role="alert">
                                        You are logged in
                                </div>';
            header('location:'. SITEURL . 'Job Seekers/job_seekers_profile.php');
            die();
        }else{
            $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                                  Failed to login in!
                                </div>';
            header('location:'. SITEURL . 'Job Seekers/job_seekers_login.php');
            die();

        }

    }

?>
