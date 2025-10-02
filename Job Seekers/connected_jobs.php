<?php
include("../config.php");

if (isset($_GET['id'])) {
    $js_id = $_GET['id'];
}

// Checking login with email
if (!isset($_SESSION['email'])) {
    $_SESSION['noti'] = '<div class="alert alert-danger notification-alert" role="alert">
                           You have to login first!
                      </div>';
    header('location:' . SITEURL . 'Job Seekers/job_seekers_login.php');
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connected Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../style.css?v=1">
    <style>
        /* General Page Styling */
/* General Page Styling */
body {
    background-color: #f8f9fa;
    font-family: Arial, sans-serif;
}

/* Notification Styling */
.notification-alert {
    font-size: 16px;
    font-weight: bold;
    text-align: center;
}

/* Job Application Card */
.job-card {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
    padding: 20px;
    transition: all 0.3s ease-in-out;
    text-align: center;
}

.job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.25);
}

/* Job Card Body */
.job-card-body {
    display: flex;
    align-items: center;
    flex-direction: column;
}

/* Job Avatar */
.job-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 10px;
}

/* Job Details */
.job-details {
    width: 100%;
    text-align: center;
}

.job-details p {
    margin: 8px 0; /* Ensures uniform spacing */
    font-size: 16px;
    font-weight: 500;
    color: #333;
}

/* Application Status */
.application-status {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 10px;
}

/* Status Icons */
.status-icon {
    width: 20px;
    height: 20px;
}

/* Status Text */
.status-text {
    font-size: 16px;
    font-weight: bold;
    margin-left: 5px;
}

.pending {
    color: #f39c12;
}

.accepted {
    color: #28a745;
}

.rejected {
    color: #dc3545;
}

/* Responsive Design */
@media (max-width: 768px) {
    .job-card {
        padding: 15px;
    }
}


    </style>
</head>
<body>
<div class="container p-3">
    <?php
    if (isset($_SESSION['noti'])) {
        echo $_SESSION['noti'];
        unset($_SESSION['noti']);
    }
    ?>
    <div class="row">
        <?php
        $sql = "SELECT * FROM job_applications WHERE js_id='$js_id'";
        $res = mysqli_query($conn, $sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $jid = $row['job_id'];
                $connect_date = $row['application_date'];
                $status = $row['active'];

                $sql1 = "SELECT * FROM jobs WHERE job_id='$jid'";
                $res1 = mysqli_query($conn, $sql1);
                if ($res1) {
                    $count1 = mysqli_num_rows($res1);
                    if ($count1 == 1) {
                        $row1 = mysqli_fetch_assoc($res1);
                        $avatar = $row1['avatar'];
                        $title = $row1['title'];
                        $city = $row1['city'];
                        $type = $row1['type'];
                    }
                }
                ?>
                <div class="col-md-4 p-2">
                    <div class="job-card">
                        <div class="job-card-body">
                            <img src="../Companies/images/<?= $avatar ?>" class="job-avatar">
                            <div class="job-details">
                                <p><strong>Title:</strong> <?= $title ?></p>
                                <p><strong>Type:</strong> <?= $type ?></p>
                                <p><strong>City:</strong> <?= $city ?></p>
                                <p><strong>Connected Date:</strong> <?= $connect_date ?></p>
                                <div class="application-status">
                                    <?php if ($status == null) { ?>
                                        <img src="./images/pending.png" class="status-icon">
                                        <span class="status-text pending">Pending</span>
                                    <?php } elseif ($status == 'Yes') { ?>
                                        <img src="./images/checked.png" class="status-icon">
                                        <span class="status-text accepted">Accepted</span>
                                    <?php } elseif ($status == 'No') { ?>
                                        <img src="./images/remove(1).png" class="status-icon">
                                        <span class="status-text rejected">Rejected</span>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }
        } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
