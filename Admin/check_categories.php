<?php
    # Connecting to the database
    include('../config.php');

    if(!isset($_SESSION['name'])){
        $_SESSION['noti']='<div class="alert alert-danger" role="alert">
                             You must to login first!
                          </div>';
        header('location:'. SITEURL . 'Admin/login.php');
        die();
    }

    $sql = "SELECT * FROM categories";
    $res = mysqli_query($conn, $sql);
    $total_count = mysqli_num_rows($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #F6E6E8;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 900px;
        }
        h4 {
            color: #5E376D;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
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
        .btn {
            border-radius: 8px;
        }
        .table {
            border-radius: 12px;
            overflow: hidden;
        }
        .img-thumbnail {
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <br>
        <?php
            if(isset($_SESSION['noti'])){
                echo $_SESSION['noti'];
                unset($_SESSION['noti']);
            }
        
        ?>
    <div class="container mt-5">
       
        <h4 class="text-center mb-4">
            <i class="bi bi-tags-fill"></i> Categories
            <span class="count-badge"><?php echo $total_count; ?></span>
        </h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 1;
                    if ($res) {
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo "<tr>";
                            echo "<td>" . $count++ . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>";
                            if (!empty($row['image_name'])) {
                                echo "<img src='../Job Seekers/Images/" . htmlspecialchars($row['image_name']) . "' alt='Category Image' width='80' height='80' class='img-thumbnail'>";
                            } else {
                                echo "<img src='../Job Seekers/Images/default.jpg' alt='Category Image' width='80' height='80' class='img-thumbnail'>";
                            }
                            echo "</td>";
                            echo "<td>";
                            echo "<a href='edit_category.php?id=" . htmlspecialchars($row['category_id']) . "' class='btn btn-warning btn-sm '><i class='bi bi-pencil-square'></i> Edit</a> ";
                            echo "<a href='delete_category.php?id=" . htmlspecialchars($row['category_id']) . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'><i class='bi bi-trash'></i> Delete</a> ";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center text-danger'>No categories found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="text-center">
            <a href="create_category.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Create New Category</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
