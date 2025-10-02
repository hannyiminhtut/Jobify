<?php

#connecting database
include('../config.php');

if(isset($_GET['id']) && isset($_GET['title'])){
    $id = $_GET['id'];
    $title =$_GET['title'];
}


            $sql = "SELECT * FROM jobs WHERE category_id='$id' ";
            $res = mysqli_query($conn,$sql);
            $count = mysqli_num_rows($res);


?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jobs By Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=1">
    <style>
   /* Styling for job categories container */
.container {
    max-width: 1200px;
}

/* Job card styles */
.job-card {
    transition: all 0.3s ease-in-out;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    border: none;
}

.job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
}

/* Job image */
.job-card img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #ddd;
    margin-right: 15px;
}

/* Job details */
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

/* Job category heading */
h4 {
    font-size: 22px;
    font-weight: bold;
    color: #fff;
    padding: 10px;
    background: linear-gradient(45deg, #007bff, #00c4ff);
    border-radius: 8px;
    display: inline-block;
    padding: 12px 25px;
}

.notfound{
    font-size: 22px;
    font-weight: bold;
    color: #fff;
    padding: 10px;
    background: linear-gradient(45deg, #cd1c18, #ffa896);
    border-radius: 8px;
    display: inline-block;
    padding: 12px 25px;
}

/* Link styling */
a.text-decoration-none {
    text-decoration: none !important;
}

@media (max-width: 768px) {
    .job-card {
        padding: 15px;
    }
}



    </style>

</head>
<body>
<div class="container p-3">

    <br>
        <?php if($count > 0){?>
         <?php
            if($count == 1){?>
                <h4 class="text-center text-white d-none d-lg-block">1 Job on "<?= $title ?>"</h4>
           <?php }else{?>
                <h4 class="text-center text-white d-none d-lg-block"><?= $count ?> Jobs on "<?= $title ?>"</h4>
        <?php   }
         }
        
        else{?>
        <h4 class="text-center text-white d-none d-lg-block notfound">No Jobs Found!</h4>

        <?php   } ?>
    <br>

        <div class="row">
        
            
        <?php
            if($res){
                while($row = mysqli_fetch_assoc($res)){
                    $title = $row['title'];
                    $type = $row['type'];
                    $city = $row['city'];
                    $deadline = $row['closing_date'];
                    $img = $row['avatar'];?>
                    
                    <div class="col-md-4 p-2">
    <a href="./jobs_view.php?id=<?= $row['job_id'] ?>" class="text-decoration-none">
        <div class="job-card d-flex align-items-center">
            <img src="../Companies/images/<?= $img ?>" class="rounded-circle">
            <div class="job-info">
                <p><span>Title:</span> <?= $title ?></p>
                <p><span>Type:</span> <?= $type ?></p>
                <p><span>City:</span> <?= $city ?></p>
                <p><span>Deadline:</span> <?= $deadline ?></p>
            </div>
        </div>
    </a>
</div>

            <?php    }
            }


            
            
            ?>

        </div>

</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>