<?php include("../config.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Category</title>
  <!-- Bootstrap CSS -->
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    body {
        background-color:#F6E6E8;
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
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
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
    if (isset($_SESSION['noti'])) {
        echo '<div class="notification-container">' . $_SESSION['noti'] . '</div>';
        unset($_SESSION['noti']);
    }
  ?>
  
  <div class="upload-container">
    <h5><i class="bi bi-folder-plus"></i> Create New Category</h5>
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>
        <input class="form-control" type="text" name="name" required>

        <label for="formFile" class="form-label mt-3">Category Image</label>
        <input class="form-control" type="file" name="img" required>
      </div>
      <button type="submit" class="btn btn-upload">Save</button>
    </form>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
      
       $name = $_POST['name'];

        if(isset($_FILES['img']['name'])){
            $image = $_FILES['img']['name'];
            $ext = end(explode('.',$image));
            $image = 'Category_'.rand(000,999).'.'. $ext;
            $source_path = $_FILES['img']['tmp_name'];
            $destination_path = "../Job Seekers/images/".$image;
            $upload = move_uploaded_file($source_path,$destination_path);
           
    
           }
           
        $sql = "INSERT INTO categories (name,image_name) values ('$name','$image') ";
        $res = mysqli_query($conn,$sql);
        
        
        if($res){
            $_SESSION['noti']='<div class="alert alert-success" role="alert">
                                      Category is created successfully
                                    </div>';
            header('location:'. SITEURL . 'Admin/check_categories.php');
            die();
        }else{
            $_SESSION['noti']='<div class="alert alert-danger" role="alert">
                                        Failed to create category!
                                    </div>';
            header('location:'. SITEURL . 'Admin/check_categories.php');
            die();
        }

    }
?>
