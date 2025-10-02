<?php include("../config.php");



?>

<!--Executing Job Details from database -->
<?php
    if(isset($_GET['id'])){
        $job_id = $_GET['id'];
    }

    $sql = "SELECT * FROM jobs where job_id='$job_id' ";
    $res = mysqli_query($conn,$sql);
    if($res){
        $count = mysqli_num_rows($res);
        if($count == 1){
            $row = mysqli_fetch_assoc($res);
            $title = $row['title'];
            $type = $row['type'];
            $city = $row['city'];
            $experience = $row['experience'];
            $date_posted = $row['date_posted'];
            $deadline = $row['closing_date'];
            $des = $row['description'];
            $res = $row['responsibility'];
            $req = $row['requirements'];
        }
    }


?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>job_detail</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src ="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src ="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../jobdetail.css?v=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 

</head>
<body>
    <div class="container p-3 " >
        <div class="row">
           
           <div class="col md-6 rounded-3 p-3 jobdetail" >
            <p style="font-weight:bold;" ><i class="fas fa-user-tie"></i> Title : <?=$title ?> </p>
            
            <p ><i class="fa-solid fa-clock"></i> Type : <?=$type ?> </p>
            
            <p ><i class="fa-solid fa-briefcase"></i> Experience : <?=$experience ?> </p>
            
            <p><i class="fa-solid fa-location-dot"></i> City : <?=$city ?> </p>
            
            <p><i class="fa-solid fa-hourglass-start"></i> Date posted : <?=$date_posted ?> </p>
            
            <p><i class="fa-solid fa-hourglass-end"></i> Deadline : <?=$deadline ?> </p>
            
            <p>Description : <?=$des?> </p>
            
            <p>Responsibility : <?=$res?> </p>
            
            <p>Requirements : <?=$req?> </p>
            
            <a href="applicants.php?id=<?=$job_id ?>" class="btn btn-outline-primary nav-btn btn-creation">Applicants</a>
            
            <a href="job_detail_edit.php?id=<?=$job_id ?>" class="btn btn-outline-primary nav-btn btn-edit">Edit</a>
            
            <a href="job_post_delete.php?id=<?=$job_id ?>" class="btn btn-outline-primary nav-btn btn-delete">Delete</a>
           </div>
           
          
           
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>