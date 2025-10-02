<?php include("../config.php"); ?>

<?php

#checking login with email
if(!isset($_SESSION['email'])){
  $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                           You have to login first !
                      </div>';
  header('location:'. SITEURL . 'Job Seekers/job_seekers_login.php');
  die();
}

#checking real jobseeker
if(isset($_SESSION['email'])){
  $test = $_SESSION['email'];
  $sqlc = "SELECT * FROM companies where email = '$test' ";
  $sqlj = "SELECT * FROM job_seekers where email= '$test' ";
  $resc = mysqli_query($conn,$sqlc);
  $resj = mysqli_query($conn,$sqlj);
  $countc = mysqli_num_rows($resc);
  if($countc == 1){
      $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                               Only Job Seekers are admitted!
                          </div>';
      header('location:'. SITEURL . 'index.php');
      die();
  }
}
          $email = $_SESSION['email'];
          $password = $_SESSION['password'];
          $sql = "SELECT * FROM job_seekers where email='$email' and password='$password' ";
          $res = mysqli_query($conn,$sql);
          $count = mysqli_num_rows($res);
          if(!$count = 0){
            while($row = mysqli_fetch_assoc($res)){
              $js_id = $row['js_id'];
              $name = $row['first_name'].' '.$row['last_name'];
              $avatar = $row['avatar'];
              $education = $row['education'];
              $title = $row['title'];
              $gender = $row['gender'];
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
  <title>job_seekers_profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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

<!-- Job Seeker 's profile -->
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
                <a class="nav-link" href="cv_form.php">Generate CV</a>
                </li>
                <li class="nav-item mx-3 fw-normal fs-5">
                <a class="nav-link" href="connected_jobs.php?id=<?=$js_id ?>">Connected Jobs</a>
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
                    <li><a class="dropdown-item" href="job_seekers_profile.php"><img src="images/user(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="job_seekers_change_password.php"><img src="images/reset-password(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Change Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="job_seekers_logout.php"><img src="images/logout(1).png" class="rounded-circle nav-avatar mx-2" style="width:20px;height:20px;">Log Out</a></li>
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
  
  <div class="col-12">
    <div class="rounded-3 p-3 fdesign">
      <form action="" method='POST' enctype="multipart/form-data">
          <div class="row">
            <!-- Image -->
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
              <div class="col-12 mb-3">
                <h5 style="color:white;"><?= $name ?></h5>
              </div>
              <!-- Education -->
              <div class="col-6 mb-3">
                <label for="education level" class="form-label" style="color:white;">Eduction Level</label>
                <input type="text" class="form-control me-2 search-job" name="edulevel" required placeholder="eg. Bachelor of Computer Science" value="<?=$education?>">
              </div>
              <!-- Job Title -->
              <div class="col-6 mb-3">
                <label for="job title" class="form-label" style="color:white;">Job Title</label>
                <input type="text" class="form-control me-2 search-job" name="jobtitle" required placeholder="eg. Sofware Engineer" value="<?=$title ?>">
              </div>
              <!-- Select Gender -->
              <div class="col-6 mb-3">
                <label for="gender" class="form-label" style="color:white;">Gender</label>
                <select name="gender" required class="selectpicker show-tick form-control" data-live-search="false">
                  <option value="select" <?= $gender == 'select' ? 'selected' : '' ?>>Select</option>
                  <option value="Male" <?= $gender == 'Male' ? 'selected' : '' ?>>Male</option>
                  <option value="Female" <?= $gender == 'Female' ? 'selected' : '' ?>>Female</option>
                </select> 
              </div>
              <!-- City -->
              <div class="col-6 mb-3">
                <label for="city" class="form-label" style="color:white;">City</label>
                <input type="text" class="form-control me-2 search-job" name="city" required placeholder="eg. Yangon" value="<?= $city ?>">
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
                <label for="About me" class="form-label" style="color:white;">About me</label>
                <textarea class="bootstrap3-wysihtml5 form-control" name="about" placeholder="Enter your short description ..." rows="4"><?= htmlspecialchars($about) ?></textarea>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

<!-- Profile form handling -->
<?php
  if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $education = $_POST['edulevel'];
    $title = $_POST['jobtitle'];
    $gender = $_POST['gender'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $about = mysqli_real_escape_string($conn,$_POST['about']);
  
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

   $sql = "UPDATE job_seekers SET gender='$gender', education='$education', title='$title', city='$city', about='$about', phone='$phone', avatar='$image_name' WHERE email='$email' AND password='$password'";
   $res = mysqli_query($conn,$sql);
   if($res){
      $_SESSION['noti']='<div class="alert alert-success" role="alert">
                                 Profile created successfully
                          </div>';
      header('location:'. SITEURL . 'Job Seekers/job_seekers_profile.php');
      die();
   }else{
     $_SESSION['noti'] = '<div class="alert alert-danger" role="alert">
                                    Failed to create profile!
                          </div>';
      header('location:'. SITEURL . 'Job Seekers/job_seekers_profile.php');
      die();
   }

  }
?>

