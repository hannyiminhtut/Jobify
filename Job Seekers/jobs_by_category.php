<?php include("../config.php"); ?>
<!-- Executing profile -->
<?php
    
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
    <title>jobs by category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css?v=1">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../footer.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    .category-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    margin-bottom: 20px; /* Adds spacing between categories */
}

.category-circle {
    width: 100px; /* Increase size */
    height: 100px;
    border-radius: 50%;
    border: 3px solid  #007bff;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); /* Enhanced shadow */
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}

.category-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
   
}

.category-circle:hover {
    transform: scale(1.15);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2); /* Deeper shadow on hover */
}

.category-name {
    
    
    margin-top: 8px;
    font-weight: 600;
    font-size: 16px;
    color: white; /* Adjust text color */
    text-align: center;
    transition: color 0.3s ease-in-out;
}



.category-container:hover .category-name {
    color: #007bff; /* Change text color on hover */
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
                <a class="nav-link" href="../Companies/all_companies.php">Explore Companies</a>
                </li> 
                <?php if(!isset($_SESSION['email'])){?>
                

                <li class="nav-item mx-3 fw-normal fs-5">
                    <a class="nav-link" href="job_seekers_login.php">Login</a>
                </li>
            </ul>
            <div class="d-flex mx-3">
                <a href="job_seekers_register.php" class="btn btn-outline-primary mx-3 nav-btn btn-creation">Register</a>
                <a href="../Companies/companies_functions.php" class="btn btn-outline-primary nav-btn btn-creation">Companies</a>
            </div>
            
            </div><?php }else {
                                    
                                    if($count1 == 1){
                                        $row1 = mysqli_fetch_assoc($res1);
                                        $img = $row1['avatar'];
                                        
                                        ?>
                                        <li class="nav-item dropdown mx-3 fw-normal fs-5">
                                        <a class="nav-link dropdown-toggle p-0" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php
                                        if($img == null){
                                            echo '<img src="../Companies/images/default.jpg" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                                        }else{
                                            echo '<img src="../Companies/images/' . $img . '" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                                           
                                        }?>
                                      
                                        </a>
                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                            <li><a class="dropdown-item" href="../Companies/companies_profile.php"><img src="../Companies/images/user(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Profile</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item" href="../Companies/change_password.php"><img src="../Companies/images/reset-password(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Change Password</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item" href="../Companies/companies_logout.php"><img src="../Companies/images/logout(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Log Out</a></li>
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
                                            echo '<img src="./images/default.jpg" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                                        }else{
                                            echo '<img src="./images/' . $img . '" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                                        }?>
                                        </a>
                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                            <li><a class="dropdown-item" href="./job_seekers_profile.php"><img src="./images/user(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Profile</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item" href="./job_seekers_change_password.php"><img src="./images/reset-password(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Change Password</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item" href="./job_seekers_logout.php"><img src="./images/logout(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Log Out</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                 <?php   }
                                         }?>
        </div>
    </nav>
</div>

<!-- Category Section -->
<div class="container p-3 text-center">
  <div class="row">
<?php

$catsql = "SELECT * FROM categories where active = 'Yes'";
$catres = mysqli_query($conn,$catsql);
if($catres){
  while($catrow = mysqli_fetch_assoc($catres)){
    $catid = $catrow['category_id'];
    $catname = $catrow['name'];
    $logo = $catrow['image_name'];?>

<div class="col-md-2 p-2">
    <a href="category_job.php?id=<?= $catid?>&title=<?= $catname ?>" class="text-decoration-none">
        <div class="category-container">
            <div class="category-circle">
                <img src="./images/<?= $logo ?>" alt="<?= $catname ?>">
            </div>
            <div class="category-name" ><?= $catname ?></div>
        </div>
    </a>
</div>




<?php  }
}


?>                                   
  </div>
</div>



<br><br><br><br><br><br><br><br><br><br>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>