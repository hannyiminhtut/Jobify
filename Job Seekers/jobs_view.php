<?php
# Connecting to the database
include("../config.php");


# SESSION testing
$email = isset($_SESSION['email']) ? $_SESSION['email'] : null;
$password = isset($_SESSION['password']) ? $_SESSION['password'] : null;

# Check if logged in as a company
$sql1 = "SELECT * FROM companies WHERE email='$email' AND password='$password'";
# Check if logged in as a job seeker
$sql2 = "SELECT * FROM job_seekers WHERE email='$email' AND password='$password'";

$res1 = mysqli_query($conn, $sql1);
$res2 = mysqli_query($conn, $sql2);

$ccount = mysqli_num_rows($res1); // Company role check
$count2 = mysqli_num_rows($res2); // Job seeker role check

$js_id = null;
if ($count2 == 1) {
    $row2 = mysqli_fetch_assoc($res2);
    $js_id = $row2['js_id'];
}

# Getting job_id from GET METHOD
if (isset($_GET['id'])) {
    $job_id = $_GET['id'];
}

# Fetch job details
$sql = "SELECT * FROM jobs WHERE job_id='$job_id'";
$res = mysqli_query($conn, $sql);
if ($res) {
    $count = mysqli_num_rows($res);
    if ($count == 1) {
        $row = mysqli_fetch_assoc($res);
        $cid = $row['cm_id'];
        $title = $row['title'];
        $city = $row['city'];
        $type = $row['type'];
        $date_posted = $row['date_posted'];
        $deadline = $row['closing_date'];
        $des = $row['description'];
        $exp = $row['experience'];
        $respon = $row['responsibility'];
        $req = $row['requirements'];
    }
}

# Fetch company name
$sql1 = "SELECT name FROM companies WHERE cm_id='$cid'";
$res1 = mysqli_query($conn, $sql1);
if ($res1) {
    $count1 = mysqli_num_rows($res1);
    if ($count1 == 1) {
        $row = mysqli_fetch_assoc($res1);
        $cname = $row['name'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../jobdetail.css?v=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  
</head>
<body>
<div class="container p-3">
    <?php
        if(isset($_SESSION['noti'])){
            echo $_SESSION['noti'];
            unset($_SESSION['noti']);
            }

        if(isset($_SESSION['cv'])){
                echo $_SESSION['cv'];
                unset($_SESSION['cv']);
                }
            
            ?>
    <div class="row">
       
    
        <div class="col md-6 rounded-3 p-3 jobdetail">
           
            <p style="font-weight:bold;" ><i class="fa-solid fa-building"></i> Company: <?= $cname ?> </p>
            <p ><i class="fas fa-user-tie"></i> Title: <?= $title ?> </p>
            <p ><i class="fa-solid fa-clock"></i> Type: <?= $type ?> </p>
            <p ><i class="fa-solid fa-briefcase"></i> Experience: <?= $exp ?> </p>
            <p ><i class="fa-solid fa-location-dot"></i> City: <?= $city ?> </p>
            <p ><i class="fa-solid fa-hourglass-start"></i> Date posted: <?= $date_posted ?> </p>
            <p ><i class="fa-solid fa-hourglass-end"></i> Deadline: <?= $deadline ?> </p>
            <p >Description: <?= $des ?> </p>
            <p >Responsibility: <?= $respon ?> </p>
            <p >Requirements: <?= $req ?> </p>
            <?php if ($ccount == 1) { ?>
                <!-- If logged in as a company -->
                <a href="../index.php" class="btn btn-outline-primary nav-btn btn-delete">Please login as job seeker role</a>
            <?php } else { ?>
                <!-- If logged in as a job seeker -->
                 <?php if($js_id == null){?>
                    <a href="job_seekers_register.php" class="btn btn-outline-primary nav-btn btn-creation">Please Sign Up First!</a>
                <?php }else{?>
                    
                    <a href="jobs_connect.php?jid=<?=$job_id ?>&jsid=<?=$js_id ?>" class="btn btn-outline-primary nav-btn btn-edit">Apply</a>


              <?php  } ?>
                
            <?php } ?>
        </div>
       <!-- <div class="col md-3 d-flex flex-column align-items-center">
            <img src="images/promotion(2).png" style="width:250px;height:380px;" class="mt-5">
            <p class="text-center mt-3 custom-paragraph">Registered job seekers can connect with companies and take the next step in their career with personalized job searches and direct communication.</p>
        </div>-->
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



