<?php

    include('../config.php');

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

?>

<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>change_password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css?v=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .creation {
                    border: 1px solid rgb(0, 191, 255);
                    background-color: #FFFFFF10;
                }
    </style>
<script>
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
</head>
<body>


<div class="container p-3">
    <?php
       if(isset($_SESSION['noti'])) {
            echo $_SESSION['noti'];
            unset($_SESSION['noti']);
       }
    
    
    ?>
    <br><br>
    <div class="row">
        <div class="col-md-3 p-3"></div>
        <div class="col-md-6 p-3">
            <div class="rounded-3 p-3 creation">
                <form class="row g-3" method="POST" action="" >
                        <div class="col-md-12 text-center">
                            <h5 style="color:white;"><i class="fa-solid fa-key"></i> Change Password</h5>
                        </div>
                        <div class="col-md-12">
                            <label for="email" class="form-label text-white">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-12">
                            <label for="password" class="form-label text-white">Old Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="password" required>
                                <span class="input-group-text" onclick="togglePasswordVisibility('password', 'togglePasswordIcon')">
                                    <i class="fa fa-eye-slash" id="togglePasswordIcon"></i>
                                </span>
                            </div>
                            <small class="text-danger" id="passwordError"></small>
                        </div>
                        <div class="col-md-12">
                            <label for="repassword" class="form-label text-white">New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="repassword" id="repassword" required>
                                <span class="input-group-text" onclick="togglePasswordVisibility('repassword', 'toggleRepasswordIcon')">
                                    <i class="fa fa-eye-slash" id="toggleRepasswordIcon"></i>
                                </span>
                            </div>
                            <small class="text-danger" id="confirmPasswordError"></small>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-outline-primary" type="submit">Update</button>
                        </div>
                </form>
            </div>
        </div>
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

<!-- Handling form -->
<?php 

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $email = $_POST['email'];
        $old = $_POST['password'];
        $new = $_POST['repassword'];

        # Password validation: must contain uppercase, lowercase, number, and special character
     if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $new)) {
        $_SESSION['noti'] = '<div class="alert alert-danger">New Password must include at least one uppercase letter, one lowercase letter, one number, and one special character.</div>';
        header("Location: job_seekers_change_password.php");
        exit();
    }

        $hashed = md5($new);

        #checking email exist?
        $sql = "SELECT * FROM job_seekers WHERE email='$email' ";
        $res = mysqli_query($conn,$sql);
        $count = mysqli_num_rows($res);
        if($count == 0){
            $_SESSION['noti'] = '<div class="alert alert-danger">Email does not exist.</div>';
            header("Location: job_seekers_change_password.php");
            exit();
        }

        $row = mysqli_fetch_assoc($res);
        $pass = $row['password'];

        if(md5($old) != $pass){
            $_SESSION['noti'] = '<div class="alert alert-danger">Old Password is not match!</div>';
            header("Location: job_seekers_change_password.php");
            exit();
        }

        # Password validation: must contain uppercase, lowercase, number, and special character
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $new)) {
            $_SESSION['noti'] = '<div class="alert alert-danger">New Password must include at least one uppercase letter, one lowercase letter, one number, and one special character.</div>';
            header("Location: job_seekers_change_password.php");
            exit();
        }

        
        $_SESSION['password'] = $hashed;
        $real = "UPDATE job_seekers SET password = '$hashed' where email='$email' ";
        $result = mysqli_query($conn,$real);

        if($result){
            $_SESSION['noti'] = '<div class="alert alert-success">Password changes successfully</div>';
            header("Location: job_seekers_change_password.php");
            exit();
        }else{
            $_SESSION['noti'] = '<div class="alert alert-danger">Failed to change password!</div>';
            header("Location: job_seekers_change_password.php");
            exit();
        }

        


    }


?>