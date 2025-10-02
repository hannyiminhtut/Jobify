<?php  

include('../config.php');

if(!isset($_SESSION['name'])){
    $_SESSION['noti']='<div class="alert alert-danger" role="alert">
                         You must to login first!
                      </div>';
    header('location:'. SITEURL . 'Admin/login.php');
    die();
}

$sql = "SELECT * FROM job_seekers";
$res = mysqli_query($conn, $sql);
$total = mysqli_num_rows($res);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Seekers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      /* General Page Styling */
body {
    background: #90d5ff; /* Soft gradient background */
    font-family: 'Arial', sans-serif;
    color: #333;
}

/* Container Styling */
.container {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
}

/* Table Styling */
.table {
    border-collapse: collapse;
    margin-top: 20px;
    width: 100%;
    border-radius: 8px;
    overflow: hidden;
}

/* Table Header */
.table thead {
    background-color: #007bff; /* Bright blue */
    color: white;
    text-transform: uppercase;
    font-size: 14px;
}

/* Table Body */
.table tbody tr {
    transition: background-color 0.3s ease-in-out;
}

/* Hover Effect */
.table tbody tr:hover {
    background-color: #e3f2fd; /* Light blue hover */
    transition: 0.3s ease-in-out;
}

/* Avatar Styling */
.table img {
    border-radius: 50%;
    border: 2px solid  #007bff; /* Soft gray border */
}

/* Table Data */
.table td {
    vertical-align: middle;
    font-size: 14px;
}

/* Highlight Row Numbers */
.table td:first-child {
    font-weight: bold;
    color: #007bff;
}

.count-badge {
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            margin-left: 10px;
        }

        h4 {
          
            display: flex;
            align-items: center;
            justify-content: center;
        }



    </style>
</head>
<body>

<div class="container mt-5">
    <h4 class="mb-4 text-center" style="color: #007bff;font-weight:bold;">Job Seekers List
        <span class="count-badge"><?= $total ?></span>
    </h4>
    <table class="table  table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Email</th>
                <th>City</th>
            </tr>
        </thead>
        <tbody>
            <?php
            
            $count = 1;

            if ($res && mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $name = $row['first_name'] . ' ' . $row['last_name'];
                    $email = $row['email'];
                    $city = $row['city'];
                    $avatar = !empty($row['avatar']) ? $row['avatar'] : 'default.jpg'; // Use a default avatar if empty
                    echo "<tr>
                            <td>{$count}</td>
                            <td><img src='../Job Seekers/images/{$avatar}' alt='Avatar' class='rounded-circle' width='50' height='50'></td>
                            <td>{$name}</td>
                            <td>{$email}</td>
                            <td>{$city}</td>
                          </tr>";
                    $count++;
                }
            } else {
                echo "<tr><td colspan='5' class='text-danger'>No job seekers found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
