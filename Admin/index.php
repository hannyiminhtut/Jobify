<!-- Connecting Database -->
<?php  include('../config.php') ?>
<?php

    if(!isset($_SESSION['name'])){
        $_SESSION['noti']='<div class="alert alert-danger" role="alert">
                             You must to login first!
                          </div>';
        header('location:'. SITEURL . 'Admin/login.php');
        die();
    }

    $jsql = "SELECT * FROM job_seekers ";
    $jres = mysqli_query($conn,$jsql);
    $jcount = mysqli_num_rows($jres);

    $csql = "SELECT * FROM companies ";
    $cres = mysqli_query($conn,$csql);
    $ccount = mysqli_num_rows($cres);

    $jpsql = "SELECT * FROM jobs ";
    $jpres = mysqli_query($conn,$jpsql);
    $jpcount = mysqli_num_rows($jpres);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Jobify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     <!-- External CSS for custom styling -->
    <style>
        /* Sidebar */
.sidebar {
    width: 250px;
    position: fixed;
    height: 100vh;
    padding-top: 20px;
}

.sidebar .nav-link {
    font-size: 18px;
    padding: 12px 20px;
    transition: 0.3s;
}

.sidebar .nav-link:hover {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 5px;
}

/* Main Content */
.content {
    margin-left: 250px;
}

.card {
    text-align: center;
    border-radius: 10px;
}

    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <nav class="sidebar bg-dark vh-100">
        <h4 class="text-white text-center py-3">Admin Panel</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white" href="check_job_seekers.php">👤 Job Seekers</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="check_companies.php">🏢 Companies</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="check_jobposts.php">📄 Job Posts</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="check_categories.php">📂 Categories</a>
            </li>
           
        </ul>
        <div class="logout-section text-center p-3">
            <a href="logout.php" class="btn btn-danger w-100">Logout</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content p-4 w-100">
        <?php
            if(isset($_SESSION['noti'])){
                echo $_SESSION['noti'];
                unset($_SESSION['noti']);
            }
        
        ?>
        <h2 class="mb-4">Dashboard</h2>

        <div class="row">
            <!-- Job Seekers Card -->
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">👤 Job Seekers</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $jcount ?></h5>
                        <p class="card-text">Registered job seekers.</p>
                    </div>
                </div>
            </div>

            <!-- Companies Card -->
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">🏢 Companies</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $ccount ?></h5>
                        <p class="card-text">Registered companies</p>
                    </div>
                </div>
            </div>

            <!-- Job Posts Card -->
            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-header">📄 Job Posts</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $jpcount ?></h5>
                        <p class="card-text">Total active job listings.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
