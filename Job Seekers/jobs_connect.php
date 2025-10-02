<?php include("../config.php") ;

    if(isset($_GET['jid']) and isset($_GET['jsid'])){
        $seeker = $_GET['jsid'];
        $job = $_GET['jid'];
    }

?>
<?php
#checking login with email
if(!isset($_SESSION['email'])){
  $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                           You have to login first !
                      </div>';
  header('location:'. SITEURL . 'Job Seekers/job_seekers_login.php');
  die();
}?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload CV</title>
  <!-- Bootstrap CSS -->
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >
  <style>
    body {
        background-image: linear-gradient(to bottom right,#0A0A33 ,#0F0F40 );
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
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
        background: #E7F2F8;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }
    .upload-container h5 {
        margin-bottom: 20px;
        color: #495057;
        text-align: center;
        font-weight: bold;
    }
    .btn-upload {
        background-color: #007bff;
        color: white;
        width: 100%;
    }
    .btn-upload:hover {
        background-color: #0056b3;
        color: white;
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
    <h5>Upload Your CV</h5>
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="formFile" class="form-label">Choose your CV (PDF):</label>
        <input class="form-control" type="file" id="formFile" name="cvform" accept=".pdf" required>
      </div>
      <button type="submit" class="btn btn-upload">Upload</button>
    </form>
  </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>





<?php

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
      
        $current = (new DateTime())->format('Y-m-d');

        if(isset($_FILES['cvform']['name'])){
            $cvform_name = $_FILES['cvform']['name'];
            $ext = end(explode('.',$cvform_name));
            $cvform_name = 'Applicant_'.rand(000,999).'.'. $ext;
            $source_path = $_FILES['cvform']['tmp_name'];
            $destination_path = "../Companies/images/".$cvform_name;
            $upload = move_uploaded_file($source_path,$destination_path);
           
    
           }
        
        $appsql = "INSERT INTO job_applications (js_id,job_id,cvform,application_date) values ('$seeker','$job','$cvform_name','$current') ";

        $appres = mysqli_query($conn,$appsql);
        if($appres){
            $_SESSION['noti']='<div class="alert alert-success" role="alert">
                                       Job is connected Successfully
                                    </div>';
            header('location:'. SITEURL . 'Job Seekers/jobs_connect.php');
            die();
        }else{
            $_SESSION['noti']='<div class="alert alert-success" role="alert">
                                        Failed to connect !
                                    </div>';
            header('location:'. SITEURL . 'Job Seekers/jobs_connect.php');
            die();
        }

    }


?>
