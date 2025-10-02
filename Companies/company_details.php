<?php

#connecting database
include('../config.php');

$cm_id = (isset($_GET['id'])) ? $_GET['id']:null;

$sqlc = "SELECT * FROM companies where cm_id = '$cm_id' ";
$resc = mysqli_query($conn,$sqlc);
$company = mysqli_fetch_assoc($resc);


?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $company['name']; ?> - Company Profile</title>
    <link href="../style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Company Profile Header */
.company-profile-header {
    background: #1A1A50 ;
    color: #fff;
    padding: 30px 20px;
    border-radius: 10px;
    margin-top: 20px;
    border: 1px solid rgb(0, 191, 255);
    text-align: center;
    
}

.company-logo {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    margin-bottom: 10px;
    border:  3px solid  #007bff ;
   
}

.company-name {
    color: white;
    font-size: 24px;
    font-weight: bold;
}

.company-details,
.company-about {
    color: white;
    font-size: 16px;
}

/* Job Postings Section */
.job-openings-heading {
    text-align: center;
    margin-top: 20px;
    font-size: 22px;
    font-weight: bold;
    color: white;
}

/* Job Posting Card */
.job-posting-card {
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    transition: all 0.3s ease-in-out;
    border: 2px solid rgb(0, 191, 255);

}

.job-posting-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
}

/* Job Info */
.job-info p {
    margin: 5px 0;
    font-size: 16px;
    font-weight: 500;
    color: #333;
}

.job-info p span {
    font-weight: bold;
    color: #007bff;
}

/* Responsive Design */
@media (max-width: 768px) {
    .job-posting-card {
        padding: 15px;
    }
}

    </style>
</head>
<body>
<div class="container">

    <!-- Profile Header -->
    <div class="company-profile-header text-center">
        <img src="./images/<?php echo $company['avatar']; ?>" alt="Company Logo" class="company-logo">
        <h3 class="company-name"><?php echo $company['name']; ?></h3>
        <p class="company-details">Type: <?= $company['title'] ?> | Established: <?php echo $company['establish']; ?> | Location: <?php echo $company['city']; ?></p>
        <p class="company-about"><?php echo $company['about']; ?></p>
    </div>

    <div class="row">

        <!-- Executing posted jobs from database -->
        <?php
           $sql = "SELECT * FROM jobs where cm_id = '$cm_id' ";
           $res = mysqli_query($conn,$sql);
           $count = mysqli_num_rows($res);
           if ($count > 1) { ?>
                <h3 class="job-openings-heading"><?= $count ?> Job Openings</h3>
           <?php } ?>

           <?php if ($count == 1) { ?>
                <h3 class="job-openings-heading">1 Job Opening</h3>
           <?php } ?>

           <?php if ($count == 0) { ?>
                <h3 class="job-openings-heading">No Job Opening</h3>
           <?php } ?>

         

        <?php  
           if ($res) {
               while ($row = mysqli_fetch_assoc($res)) {
                   $job_id = $row['job_id'];
                   $title = $row['title'];
                   $avatar = $row['avatar'];
                   $city = $row['city'];
                   $type = $row['type'];
                   $deadline = $row['closing_date'];
        ?>    
        <div class="col-md-3 p-2">
            <a href="../Job Seekers/jobs_view.php?id=<?=$job_id ?>" class="text-decoration-none">
                <div class="job-posting-card">
                    <div class="job-info">
                        <p><span>Title:</span> <?= $title ?></p>
                        <p><span>Type:</span> <?= $type ?> </p>
                        <p><span>City:</span> <?= $city ?> </p>
                        <p><span>Deadline:</span> <?= $deadline ?> </p>
                    </div>
                </div>
            </a>
        </div>
        <?php }
           }
        ?>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>