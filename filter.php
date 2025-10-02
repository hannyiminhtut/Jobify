<?php
include('config.php');

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'today';

switch ($filter) {
    case 'today':
        $query = "SELECT * FROM jobs WHERE DATE(date_posted) = CURDATE()";
        break;
    case 'last_3_days':
        $query = "SELECT * FROM jobs WHERE date_posted >= DATE_SUB(CURDATE(), INTERVAL 3 DAY) 
                  AND date_posted < CURDATE()";
        break;
    case 'last_5_days':
        $query = "SELECT * FROM jobs WHERE date_posted >= DATE_SUB(CURDATE(), INTERVAL 5 DAY) 
                  AND date_posted < CURDATE()";
        break;
    case 'last_week': // Last 7 days but EXCLUDING today
        $query = "SELECT * FROM jobs WHERE date_posted >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
                  AND date_posted < CURDATE()";
        break;
    case 'last_month':
        $query = "SELECT * FROM jobs WHERE date_posted >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH) 
                  AND date_posted < CURDATE()";
        break;
    default:
        $query = "SELECT * FROM jobs"; // Show all jobs by default
        break;
}


$result = $conn->query($query);
$count = mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Listings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background-color: #f4f4f4;
        }
        .container-fluid {
            display: flex;
        }
        
    /* General Styling for the Sidebar */
    .sidebar {
        width: 200px;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        background-color: #002D62;
        color: white;
        padding: 20px;
        font-size: 1.1rem;
        box-shadow: 1px 1px 1px rgb(0, 191, 255);
        transition: all 0.3s ease;
    }

   

    .sidebar h4 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 1.6rem;
        color: #fff;
        font-weight: bold;
    }

    /* Sidebar Links */
    .sidebar .nav-link {
        font-size: 18px;
        padding: 12px 20px;
        margin: 10px 0;
        color: #ddd;
        border-radius: 5px;
        transition: 0.3s;
        display: block;
        text-decoration: none;
    }

    .sidebar .nav-link:hover {
        background-color: #3498db;
        color: white;
        border-radius: 5px;
    }

    /* Active Link Styling */
    .sidebar .nav-link.active {
        background-color: #2980b9;
        color: white;
    }

    /* Content Area */
    .content {
        margin-left: 270px;
        padding: 30px;
        width: calc(100% - 270px);
       
        min-height: 100vh;
    }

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

.found1{
    font-size: 22px;
    font-weight: bold;
    color: #fff;
    padding: 10px;
    background: linear-gradient(45deg, #007bff, #00c4ff);
    border-radius: 8px;
    display: inline-block;
    padding: 12px 25px;
}


    .btn-primary {
        background-color: #3498db;
        border-color: #3498db;
        color: white;
        padding: 10px 20px;
        text-transform: uppercase;
        border-radius: 5px;
        font-weight: bold;
        font-size: 1rem;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #2980b9;
    }

   

    /* Responsive Design */
    @media (max-width: 768px) {
        .sidebar {
            position: static;
            width: 100%;
            padding: 15px;
            box-shadow: none;
            margin-bottom: 20px;
        }

        .content {
            margin-left: 0;
            width: 100%;
        }

        .row {
            justify-content: center;
        }

        .job-card {
            width: 100%;
            max-width: 350px;
            margin: 10px;
        }

       
        
    }
</style>

    </style>
</head>
<body>

<div class="container-fluid">
    <!-- Sidebar -->
    <div class="sidebar">
        
        <div class="home-section text-center p-3 create" >
            <a href="index.php" class="btn btn-info w-100" style="color:black; background-color:white; border: 1px solid #ccc;"><i class="fa-solid fa-house"></i> Home</a>
        </div>
        
        <form method="GET" id="filterForm">
            <div class="form-check mb-2">
                <input type="radio" class="form-check-input" name="filter" value="today" <?= ($filter == 'today') ? 'checked' : '' ?> onclick="this.form.submit();">
                <label class="form-check-label">Today</label>
            </div>
            <div class="form-check  mb-2">
                <input type="radio" class="form-check-input" name="filter" value="last_3_days" <?= ($filter == 'last_3_days') ? 'checked' : '' ?> onclick="this.form.submit();">
                <label class="form-check-label">Last 3 Days</label>
            </div>
            <div class="form-check  mb-2">
                <input type="radio" class="form-check-input" name="filter" value="last_5_days" <?= ($filter == 'last_5_days') ? 'checked' : '' ?> onclick="this.form.submit();">
                <label class="form-check-label">Last 5 Days</label>
            </div>
            <div class="form-check  mb-2">
                <input type="radio" class="form-check-input" name="filter" value="last_week" <?= ($filter == 'last_week') ? 'checked' : '' ?> onclick="this.form.submit();">
                <label class="form-check-label">Last 7 days</label>
            </div>
            <div class="form-check  mb-2">
                <input type="radio" class="form-check-input" name="filter" value="last_month" <?= ($filter == 'last_month') ? 'checked' : '' ?> onclick="this.form.submit();">
                <label class="form-check-label">Last 30 days</label>
            </div>
        </form>
      
    </div>

    <!-- Job Listings -->
    <div class="content">
        <?php if($count == 0){?>
            <h4 class="text-center text-white d-none d-lg-block notfound">No Jobs Found!</h4>
        <?php } ?>

        <div class="row">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="col-md-6 mb-4">
                    <a href="Job Seekers/jobs_view.php?id=<?= $row['job_id'] ?>" class="text-decoration-none">
                    <div class="job-card d-flex align-items-center">
                        <img src="./Companies/images/<?= $row['avatar'] ?>" alt="Company Logo" class="company-logo">
                    <div class="job-info">
                        <p><span>Title:</span> <?= $row['title'] ?></p>
                        <p><span>Location:</span> <?= $row['city'] ?></p>
                        <p><span>Type:</span> <?= $row['type'] ?></p>
                        <p><span>Deadline:</span> <?= $row['closing_date'] ?></p>
                    </div>
                    </div>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
