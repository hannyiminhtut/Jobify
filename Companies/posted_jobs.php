<?php include("../config.php"); 

#check login
if(!isset($_SESSION['email'])){
    $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                             You have to login first !
                        </div>';
    header('location:'. SITEURL . 'Companies/companies_login.php');
    die();
}

?>


<!-- Getting company's name from database -->
<?php
     if(isset($_GET['id'])){
       $id = $_GET['id'];
       $sql = "SELECT name FROM companies where cm_id = '$id' ";
       $res = mysqli_query($conn,$sql);
       if($res){
         $count = mysqli_num_rows($res);
         if($count == 1){
            $row = mysqli_fetch_assoc($res);
            $name = $row['name'];
            
         }
       }
     }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>posted_jobs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src ="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src ="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../style.css?v=1">
</head>
<body>
    <div class="container p-3">
    <?php
            if(isset($_SESSION['noti'])){
                echo $_SESSION['noti'];
                unset($_SESSION['noti']);
            }
    ?>
    <div class="row">

<!-- Executing posted jobs form database -->
<?php
   $sql = "SELECT * FROM jobs where cm_id = '$id' ";
   $res = mysqli_query($conn,$sql);
   if($res){
       while($row = mysqli_fetch_assoc($res)){
           $job_id = $row['job_id'];
           $title = $row['title'];
           $avatar = $row['avatar'];
           $city = $row['city'];
           $type = $row['type'];
           $deadline = $row['closing_date'];
 ?>    
  <div class="col-md-4 p-2">
      <a href="job_detail.php?id=<?=$job_id ?>"  class="text-decoration-none text-dark">
        <div class="p-3 border-0 rounded-4 bg-body shadow w-100">
            <div class="d-flex">
               <img src="./images/<?= $avatar ?>" class="rounded-4 mt-3" width="20%" height="50%">
               <div class="p-3">
                   <p>Title: <?= $title ?></p>
                   <p>Type: <?= $type ?> </p>
                   <p>City: <?= $city ?> </p>
                   <p>Deadline: <?= $deadline ?> </p>
                   
               </div>
           </div>
       </div>
      </a>
   </div>

 <?php      }

   }
 ?>

?>

</div>
</div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
