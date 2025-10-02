<!-- Connecting Database -->
<?php

    include('../config.php');
    
    
    $email = isset($_SESSION['email']) ? $_SESSION['email'] : null;
    $password = isset($_SESSION['password']) ? $_SESSION['password'] : null;
    
    
    $sql1 = "SELECT avatar FROM companies where email='$email' and password='$password' ";
    $sql2 = "SELECT avatar FROM job_seekers where email='$email' and password='$password' ";

    $res1 = mysqli_query($conn,$sql1);
    $res2 = mysqli_query($conn,$sql2);

    $count1 = mysqli_num_rows($res1);
    $count2 = mysqli_num_rows($res2);


   

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jobify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css?v=1">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .half-page-bg {
            height: 50vh;
            background-image: url('../images/company_bg1.avif');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
            text-shadow: 0px 2px 5px rgba(0, 0, 0, 0.7);
        }

        .search-form {
            background: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 10px;
        }

        .other-half {
            margin-top: 5%;
            text-align: center;
        }

        .company-card {
            
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            transition: transform 0.2s;
            margin-bottom: 20px;
        }
        .company-card img {
            width: 100px;
            height: 100px;
            border: 3px solid  #007bff;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }
        .company-card:hover {
            transform: scale(1.05);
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
                <a class="nav-link" href="../Job Seekers/jobs_by_category.php">Jobs By Category</a>
                </li> 
                <li class="nav-item mx-3 fw-normal fs-5">
                <a class="nav-link" href="./all_companies.php">Explore Companies</a>
                </li> 
                <?php if(!isset($_SESSION['email'])){?>
                <li class="nav-item mx-3 fw-normal fs-5">
                    <a class="nav-link" href="../Job Seekers/job_seekers_login.php">Login</a>
                </li>
            </ul>
            <div class="d-flex mx-3">
                <a href="../Job Seekers/job_seekers_register.php" class="btn btn-outline-primary mx-3 nav-btn btn-creation">Register</a>
                <a href="./companies_functions.php" class="btn btn-outline-primary nav-btn btn-creation">Companies</a>
            </div>
           
            </div><?php } else {
                                    
                                if($count1 == 1){
                                    $row1 = mysqli_fetch_assoc($res1);
                                    $img = $row1['avatar'];
                                    
                                    ?>
                                    <li class="nav-item dropdown mx-3 fw-normal fs-5">
                                    <a class="nav-link dropdown-toggle p-0" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php
                                    if($img == null){
                                        echo '<img src="./images/default.jpg" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                                    }else{
                                        echo '<img src="./images/' . $img . '" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                                       
                                    }?>
                                  
                                    </a>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item" href="./companies_profile.php"><img src="./images/user(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Profile</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="./change_password.php"><img src="./images/reset-password(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Change Password</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="./companies_logout.php"><img src="./images/logout(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Log Out</a></li>
                                        </ul>
                                    </li>
                                </ul>

                            <?php    }

                                if($count2 == 1){
                                    $row2 = mysqli_fetch_assoc($res2);
                                    $img = $row2['avatar'];?>
                                    <li class="nav-item dropdown mx-3 fw-normal fs-5">
                                    <a class="nav-link dropdown-toggle p-0" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php
                                    if($img == null){
                                        echo '<img src="../Job Seekers/images/default.jpg" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                                    }else{
                                        echo '<img src="../Job Seekers/images/' . $img . '" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                                    }?>
                                    </a>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item" href="../Job Seekers/job_seekers_profile.php"><img src="../Job Seekers/images/user(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Profile</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="../Job Seekers/job_seekers_change_password.php"><img src="../Job Seekers/images/reset-password(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Change Password</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="../Job Seekers/job_seekers_logout.php"><img src="../Job Seekers/images/logout(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Log Out</a></li>
                                        </ul>
                                    </li>
                                </ul>
                             <?php   }
                                     }?>
        </div>
    </nav>
</div>
<!-- Creating Half Bg -->
<div class="half-page-bg">
        <h3 class="" style="color:black;">DISCOVER YOUR FUTURE GREAT COMPANY</h3>
        <div class="search-form w-75 mx-auto">
            <form class="row g-2" role="search" method="GET" action="../search_companies.php">
                <div class="col-md-5">
                    <input type="text" class="form-control" placeholder="Company Name" name="namequery">
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control" placeholder="Location" name="locationquery">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary nav-btn btn-creation">Search</button>
                </div>
            </form>
        </div>
</div>

<!-- Executing all companies -->
<?php

$sql = "SELECT * FROM companies ORDER BY cm_id DESC LIMIT 8 ";
$res = mysqli_query($conn,$sql);?>
<br>
<div class="container my-5">
    <h4 class="text-center mb-4" style="color:white;font-weight:bold;">Recently Registerd Companies</h4>
   
    <div class="row ">
<?php if($res){
      while($row = mysqli_fetch_assoc($res)){
        
        $name = $row['name'];
        $establish = $row['establish'];
        $title = $row['title'];
        $city = $row['city'];
        $avatar = $row['avatar'];
        echo '<div class="col-md-3">';
        echo '<a href="company_details.php?id=' . $row['cm_id'] . '" class="text-decoration-none">';
        echo '<div class="company-card">';
        echo '<img src="./images/' . $avatar . '" alt="' . $row['name'] . ' Logo">';
        echo '<h5 class="mt-2 name" style="color:white;">' . $name . '</h5>';
        echo '</div>';
        echo '</a>';
        echo '</div>';
    }
}
?>
</div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>


