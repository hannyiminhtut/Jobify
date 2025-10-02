<?php include("../config.php"); ?>


<!-- current executing data from database -->
<?php

#checking login with email
if(!isset($_SESSION['email'])){
    $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                             You have to login first !
                        </div>';
    header('location:'. SITEURL . 'Companies/companies_login.php');
    die();
}

#checking real company
if(isset($_SESSION['email'])){
    $test = $_SESSION['email'];
    $sqlc = "SELECT * FROM companies where email = '$test' ";
    $sqlj = "SELECT * FROM job_seekers where email= '$test' ";
    $resc = mysqli_query($conn,$sqlc);
    $resj = mysqli_query($conn,$sqlj);
    $countj = mysqli_num_rows($resj);
    if($countj == 1){
        $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                                 Only Companies are admitted!
                            </div>';
        header('location:'. SITEURL . 'index.php');
        die();
    }
}

$email = $_SESSION['email'];
$password = $_SESSION['password'];

$sql = "SELECT * FROM companies WHERE email='$email' and password='$password' ";
$res = mysqli_query($conn,$sql);
$count = mysqli_num_rows($res);

if($count != 0){
   while($row = mysqli_fetch_assoc($res)) {
        $id = $row['cm_id'];
        $name = $row['name'];
        $avatar = $row['avatar'];
        $establish = $row['establish'];
        $title = $row['title'];
        $road = $row['road'];
        $city = $row['city'];
        $phone = $row['phone'];
        $about = $row['about'];
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>companies_profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src ="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src ="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../style.css?v=1">
  <style>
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
                <a class="nav-link" href="job_posting.php?id=<?=$id ?>&avatar=<?=$avatar ?>">Post a Job</a>
                </li>
                <li class="nav-item mx-3 fw-normal fs-5">
                <a class="nav-link" href="posted_jobs.php?id=<?=$id ?>">Posted Jobs</a>
                </li> 
                <li class="nav-item dropdown mx-3 fw-normal fs-5">
                <a class="nav-link dropdown-toggle p-0" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php if($avatar == null){
                    echo '<img src="images/default.jpg" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                }else{
                    echo '<img src="images/' . $avatar . '" alt="avatar" class="rounded-circle nav-avatar" style="width:30px;height:30px;">';
                }
                ?>
                </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="companies_profile.php"><img src="images/user(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="change_password.php"><img src="images/reset-password(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Change Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="companies_logout.php"><img src="images/logout(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Log Out</a></li>
                    </ul>
                </li>
            </ul>
           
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

<div class="container p-3">
    
<?php

    if(isset($_SESSION['login'])){
      echo $_SESSION['login'];
      unset($_SESSION['login']);
    }
    if(isset($_SESSION['noti'])){
      echo $_SESSION['noti'];
      unset($_SESSION['noti']);
    }
?>
<div class="row">

<div class="col-12 ">
    <div class="rounded-3 p-3 fdesign">
    <form action="" method='POST' enctype="multipart/form-data">
        <div class="row">
            <!-- image -->
            <div class="col-12 mb-3">
              <?php
              if ($avatar == null) {
                  echo '<img src="./images/default.jpg" alt="avatar" style="width:100px;" class="round-img">';
              } else {
                  echo '<img src="./images/' . $avatar . '" alt="avatar" style="width:100px;" class="round-img">';
              }
              ?>
            </div>

            <!-- Outputtting name -->
            <div class="col-12 mb-3 mx-2">
                <h5 style="color:white;"><?= $name ?></h5>
            </div>

            <!-- Establish -->
            <div class="col-6 mb-3">
                <label for="establish" class="form-label" style="color:white;">Establish</label>
                <input type="text" class="form-control me-2 search-job" name="establish" required placeholder="eg. 1998 , 2000 ,..." value="<?=$establish?>">
            </div>

            <!-- Title -->
            <div class="col-6 mb-3">
                <label for="title" class="form-label" style="color:white;">Title</label>
                <input type="text" class="form-control me-2 search-job" name="title" required placeholder="eg. Telecommunication , Finance" value="<?=$title?>">
            </div>

            <!-- Road -->
            <div class="col-6 mb-3">
                <label for="road" class="form-label" style="color:white;">Road</label>
                <input type="text" class="form-control me-2 search-job" name="road" required placeholder="eg. Pyay Road" value="<?=$road?>">
            </div>
            
            <!-- City -->
            <div class="col-6 mb-3">
                <label for="city" class="form-label" style="color:white;">City</label>
                <input type="text" class="form-control me-2 search-job" name="city" required placeholder="eg. Yangon" value="<?=$city?>">
            </div>

            <!-- Phone -->
            <div class="col-6 mb-3">
                <label for="phone" class="form-label" style="color:white;">Phone</label>
                <input type="text" class="form-control me-2 search-job" name="phone" required placeholder="eg. 09..." value="<?= $phone ?>">
            </div>
              
              <!-- Upload image -->
            <div class="col-6 mb-3">
                <label for="image" class="form-label" style="color:white;">Upload your image</label>
                <input type="file" class="form-control" id="image" name="image">
            </div>

            <!-- Description -->
            <div class="col-12 mb-3">
                <label for="Aboutyourcompany" class="form-label" style="color:white;" >About your company</label>
                <textarea class="bootstrap3-wysihtml5 form-control" name="about" placeholder="Enter your short description ..."  rows = "4"><?= htmlspecialchars($about) ?></textarea>
            </div>

            <!-- Save button -->
            <div class="col-12">
                 <button type="submit" class='btn btn-outline-primary nav-btn btn-creation'>Save</button>
            </div>
        </div>
    </form>
    </div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

<!-- Handling Form -->
<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $establish = $_POST['establish'];
    $title = $_POST['title'];
    $road = $_POST['road'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $about = mysqli_real_escape_string($conn, $_POST['about']);

    #image handling
    if(isset($_FILES['image']['name'])){
        $image_name = $_FILES['image']['name'];
        $ext = end(explode('.',$image_name));
        $image_name = 'Profile_'.rand(000,999).'.'. $ext;
        $source_path = $_FILES['image']['tmp_name'];
        $destination_path = "./images/".$image_name;
        $upload = move_uploaded_file($source_path,$destination_path);
       if(!$upload){
          $image_name = $avatar;
        }
    }

    $sql = "UPDATE companies SET establish='$establish',title='$title',road='$road',city='$city',phone='$phone',about='$about',avatar='$image_name' where email='$email' and password='$password'";
    $res = mysqli_query($conn,$sql);
    if($res){
        $_SESSION['noti']='<div class="alert alert-success" role="alert">
                             Profile created successfully
                           </div>';
        header('location:'. SITEURL . 'Companies/companies_profile.php');
        die();
    }else{
        $_SESSION['noti'] = '<div class="alert alert-danger" role="alert">
                                    Failed to create profile!
                          </div>';
        header('location:'. SITEURL . 'Companies/companies_profile.php');
      die();
    }

}

?>