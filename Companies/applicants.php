<?php 

include("../config.php");

if (isset($_GET['id'])) {
    $jid = $_GET['id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Posted Jobs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="../style.css?v=1">
</head>
<body>
<div class="container p-3">
    <?php
        if(isset($_SESSION['noti'])){
            echo $_SESSION['noti'];
            unset($_SESSION['noti']);
        }
    
    ?>
    <div class="row">
        <?php
        $sql = "SELECT * FROM job_applications WHERE job_id = '$jid' and active is Null ";

      //Execting job title
        $sqlname = "SELECT title FROM jobs where job_id = '$jid' ";
        $resname = mysqli_query($conn,$sqlname);
        if($resname){
            $rowname = mysqli_fetch_assoc($resname);
            $title = $rowname['title'];
        }


        $res = mysqli_query($conn, $sql);

        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $seeker_id = $row['js_id'];
                $cv = $row['cvform'];
                $post = $row['application_date'];
                $check = $row['active'];

                $sql1 = "SELECT * FROM job_seekers WHERE js_id = '$seeker_id'";
                $res1 = mysqli_query($conn, $sql1);

                if ($res1) {
                    $count1 = mysqli_num_rows($res1);
                    if ($count1 == 1) {
                        $row1 = mysqli_fetch_assoc($res1);
                        $name = $row1['first_name'] . ' ' . $row1['last_name'];
                        $avatar = $row1['avatar'];
                    }
                }
        ?>
<div class="col-md-4 p-3">
    <a href="#" class="text-decoration-none text-dark">
        <div class="p-3 border rounded-4 bg-light shadow position-relative ">
            <!-- Avatar image and name positioned in one line -->
            <div class="d-flex align-items-center "> <!-- Use flexbox for avatar and name -->
                <img src="../Job Seekers/images/<?= $avatar ?>" class="rounded-circle me-3" alt="Avatar" style="width: 60px; height: 60px; object-fit: cover;">
                <p class="mb-1"><strong>Name:</strong> <?= $name ?></p>
            </div>

            <!-- New Flexbox container for Date and CV stacked under Name -->
            <div class="ps-custom mb-4"> <!-- Add padding on left to align content properly -->
                <p class="mb-3"><strong>Date:</strong> <?= $post ?></p>
                <p class="mb-2">
                    <strong>CV:</strong> 
                    <a href="./images/<?= $cv ?>" target="_blank" class="text-primary">
                        <img src="./images/form.png" class="rounded-circle nav-avatar mx-2" style="width:30px;height:30px;">
                    </a>
                </p>
            </div>

        <div class="ps-custom mb-2"> <!-- Padding for content below -->
             <form method="POST" action="">
                <input type="hidden" name="seeker" value="<?= $seeker_id ?>">
                <div class="bg-body p-1 rounded ps-3">
                    <div class="d-flex justify-content-start align-items-center"> <!-- Use d-flex to align elements inline -->
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" value="Yes" name="active">
                            <label class="form-check-label" for="featured1">Accept</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" value="No" name="active">
                            <label class="form-check-label" for="featured2">Reject</label>
                        </div>
                        <button type="submit" class="btn btn-upload ms-2 mt-0">Ok</button> <!-- Margin start (ms-2) for spacing between button and radio buttons -->
                    </div>
               </div>
            </form>
        </div>

        </div>
    </a>
</div>



        <?php 
            }
        } 
        
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9GdvZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

<!-- Handling form -->

<?php

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

      if(isset($_POST['active']) and isset($_POST['seeker'])){
        $check = $_POST['active'];
        $ski = $_POST['seeker'];

        //executing name 
        $sqlFetchName = "SELECT CONCAT(first_name, ' ', last_name) AS name FROM job_seekers WHERE js_id = '$ski'";
        $resFetchName = mysqli_query($conn, $sqlFetchName);
        if ($resFetchName && mysqli_num_rows($resFetchName) == 1) {
            $rowName = mysqli_fetch_assoc($resFetchName);
            $name = $rowName['name'];
        }

        $sqlcheck = "UPDATE job_applications SET active = '$check' where js_id='$ski' and job_id='$jid' ";
        $rescheck = mysqli_query($conn,$sqlcheck);
        if($rescheck){
            
            if($check == 'Yes'){
                $_SESSION['noti']='<div class="alert alert-success" role="alert">
                                     You have successfully accepted ' . htmlspecialchars($name) . ' for the position of ' . htmlspecialchars($title) . '
                                  </div>';
                header('location:'. SITEURL . 'Companies/applicants.php?id='. $jid);
                die();
            }

            if($check == 'No'){
                
                $_SESSION['noti']='<div class="alert alert-danger" role="alert">
                                     You have successfully rejected ' . htmlspecialchars($name) . ' for the position of ' . htmlspecialchars($title) . '
                                  </div>';
                header('location:'. SITEURL . 'Companies/applicants.php?id='. $jid);
                die();

            }
        }
        
      }

      
    }


?>
