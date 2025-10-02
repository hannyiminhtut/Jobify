<?php

#connecting database
include('../config.php');



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <!-- Bootstrap CSS -->
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    body {
        background-color:aliceblue;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .content-wrapper {
        width: 100%;
        max-width: 500px;
    }
    .notification-container {
        margin-bottom: 20px;
        text-align: center;
    }
    .upload-container {
        background: #ffffff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0px 4px 12px #82c8e5;
    }
    .upload-container h5 {
        margin-bottom: 20px;
        color: #333;
        text-align: center;
        font-weight: bold;
    }
    .btn-upload {
        background-color: #007bff;
        color: white;
        width: 100%;
        padding: 10px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 8px;
    }
    .btn-upload:hover {
        background-color: #0056b3;
    }
  </style>
</head>
<body>
<div class="content-wrapper">
        <?php
            if(isset($_SESSION['noti'])){
                echo $_SESSION['noti'];
                unset($_SESSION['noti']);
            }
        
        ?>
  <div class="upload-container">
    <h5><i class="fa-solid fa-user-tie"></i>  Admin Panel Login</h5>
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input class="form-control" type="text" name="name" required>

        <label for="formFile" class="form-label mt-3">Password</label>
        <input class="form-control" type="password" name="password" >
      </div>
      <button type="submit" class="btn btn-upload">Login</button>
    </form>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!-- Handling form -->
<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
         $n = $_POST['name'];
         $p = $_POST['password'];
        
         $sql = "SELECT * FROM admin WHERE name = '$n' AND password='$p' ";
         $res = mysqli_query($conn,$sql);

         if($res){
            $count = mysqli_num_rows($res);
            if($count == 0){
                $_SESSION['noti']='<div class="alert alert-danger" role="alert">
                                        Failed to login!
                                  </div>';
                header('location:'. SITEURL . 'Admin/login.php');
                die();
            }else{
                $_SESSION['noti']='<div class="alert alert-success" role="alert">
                                        You are logined
                                  </div>';
                $_SESSION['name'] = $n;
                header('location:'. SITEURL . 'Admin/index.php');
                die();

            }
            
         }

    }

?>