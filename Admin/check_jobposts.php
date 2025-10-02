<?php  
include('../config.php');

if(!isset($_SESSION['name'])){
    $_SESSION['noti']='<div class="alert alert-danger" role="alert">
                         You must to login first!
                      </div>';
    header('location:'. SITEURL . 'Admin/login.php');
    die();
}

$sql = "SELECT * FROM jobs ";
$res = mysqli_query($conn, $sql);
$count = mysqli_num_rows($res);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* General Page Styling */
        body {
            background: #FFF5BA;
            font-family: 'Arial', sans-serif;
        }

        .container {
                background: #ffffff;
                padding: 25px;
                border-radius: 12px;
                box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            }

        /* Table Styling */
        .table {
            margin-top: 20px;
        }

        .table th {
            background-color:black;
            color: white;
        }

        /* Avatar Styling */
        .avatar-img {
            border-radius: 50%;
            border: 2px solid #EAA854;
            width: 50px;
            height: 50px;
        }

        /* Hover Effect */
        .table tbody tr:hover {
            background-color: #e3f2fd;
        }

        /* View Details Button Styling */
        .view-details-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 10px;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        /* Modal Styling */
        .modal-header {
            background-color:#EAA854 ;
            color: white;
        }

        .modal-footer .btn {
            font-size: 14px;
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
<?php

        if(isset($_SESSION['noti'])){
            echo $_SESSION['noti'];
            unset($_SESSION['noti']);
        }
    
 ?>
<div class="container mt-5">
    
    <h4 class="mb-4 text-center" style="color:#EAA854;font-weight:bold;">Job Posts List
        <span class="count-badge"><?= $count ?></span>
    </h4>
    <table class="table  table-striped text-center ">
        <thead>
            <tr>
                <th>Company's Logo</th>
                <th>Company's name</th>
                <th>Job Title</th>
                <th>Category</th>
                <th>City</th>
                <th>Type</th>
                <th>Experience</th>
                <th>Open date</th>
                <th>Deadline</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($res) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $cm_id = $row['cm_id'];
                    $cid = $row['category_id'];
                    $img = $row['avatar'];
                    $title = $row['title'];
                    $city = $row['city'];
                    $type = $row['type'];
                    $exp = $row['experience'];
                    $posted = $row['date_posted'];
                    $dead = $row['closing_date'];
                    $req = $row['requirements'];
                    $respon = $row['responsibility'];
                    $des = $row['description'];

                    // Get company's name
                    $cmsql = "SELECT name, avatar FROM companies WHERE cm_id = '$cm_id' ";
                    $cmres = mysqli_query($conn, $cmsql);
                    if ($cmres) {
                        $cmrow = mysqli_fetch_assoc($cmres);
                        $company_name = $cmrow['name'];
                        $company_avatar = $cmrow['avatar'];
                    }

                    // Get category's name
                    $csql = "SELECT name FROM categories WHERE category_id='$cid' ";
                    $cres = mysqli_query($conn, $csql);
                    if ($cres) {
                        $crow = mysqli_fetch_assoc($cres);
                        $category_name = $crow['name'];
                    }

                    echo "<tr>
                            <td><img src='../Companies/images/{$company_avatar}' alt='Avatar' class='avatar-img'></td>
                            <td>{$company_name}</td>
                            <td>{$title}</td>
                            <td>{$category_name}</td>
                            <td>{$city}</td>
                            <td>{$type}</td>
                            <td>{$exp}</td>
                            <td>{$posted}</td>
                            <td>{$dead}</td>
                            <td>
                                <button class='view-details-btn' data-bs-toggle='modal' data-bs-target='#viewModal{$row['job_id']}'>Details</button>
                            </td>
                          </tr>";
            ?>
            <!-- Modal for View Details -->
            <div class="modal fade" id="viewModal<?php echo $row['job_id']; ?>" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewModalLabel">Job Details - <?php echo $title; ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Requirements:</strong> <?php echo $req; ?></p>
                            <p><strong>Responsibilities:</strong> <?php echo $respon; ?></p>
                            <p><strong>Description:</strong> <?php echo $des; ?></p>
                        </div>
                        <div class="modal-footer">
                            <form method="POST" action="delete_job.php">
                                <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            }
            ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
