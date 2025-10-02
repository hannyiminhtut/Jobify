<?php include("../config.php");

//checking login
if(!isset($_SESSION['email'])){
    $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                             You have to login first !
                        </div>';
    header('location:'. SITEURL . 'Companies/companies_login.php');
    die();
}

//geting job post' id from GET method
if(isset($_GET['id'])){
    $job_id = $_GET['id'];
    
}

//Executing job post's data to update

$sql = "SELECT * FROM jobs where job_id='$job_id' ";
$res = mysqli_query($conn,$sql);
if($res){
    $count = mysqli_num_rows($res);
    if($count == 1){
        $row = mysqli_fetch_assoc($res);
        $title = $row['title'];
        $city = $row['city'];
        $type = $row['type'];
        $exp = $row['experience'];
        $des = $row['description'];
        $resp = $row['responsibility'];
        $req = $row['requirements'];
        $date_posted = $row['date_posted'];
        $deadline = $row['closing_date'];
        $cid = $row['category_id'];

    }
}

//getting category name from cid
$sql1 = "SELECT name from categories where category_id='$cid' "; 
$res1 = mysqli_query($conn,$sql1);
if($res1){
    $count1 = mysqli_num_rows($res1);
    if($count1 == 1){
        $row1 = mysqli_fetch_assoc($res1);
        $cname = $row1['name'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>job_detail_edit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src ="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src ="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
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
        <div class="row pt-4">
            <h4 class="mt-4 mb-3" style="color:white;">Update Job Posts</h2>
            <div class="col-12">
                <div class="rounded-3 p-3 fdesign">
                    <form action="" method='POST' enctype="multipart/form-data">
                        <div class="row">
                            <!-- Job Title -->
                            <div class="col-4 mb-3">
                                <label for="title" class="form-label" style="color:white;">Job Title</label>
                                <input type="text" class="form-control me-2 search-job" name="title" value="<?=$title ?>" >
                            </div>
                            <!-- Category -->
                            <div class="col-4 mb-3">
                                <label for="select-category" class="form-label" style="color:white;">Category</label>
                                <select name="category" class="form-select" id="select-category">
                                        <?php
                                        // SQL to fetch all active categories
                                        $sql = "SELECT * FROM categories WHERE active='Yes'";
                                        $res = mysqli_query($conn, $sql);
                                        $count = mysqli_num_rows($res);

                                        if ($count > 0) {
                                            while ($row = mysqli_fetch_assoc($res)) {
                                                $id = $row['category_id'];
                                                $name = $row['name'];

                                                // Preselect the current category
                                                $selected = ($id == $cid) ? 'selected' : '';
                                                echo "<option value='$id' $selected>$name</option>";
                                            }
                                        } else {
                                            echo '<option value="0">No Category</option>';
                                        }
                                        ?>
                                 </select>
                            </div>

                            <!-- Job Type -->
                            <div class="col-4 mb-3">
                                <label for="title" class="form-label" style="color:white;">Job Type</label>
                                <select name="jobtype" required class="selectpicker show-tick form-control" data-live-search="false" data-selected-text-format="count > 3" data-done-button="true" data-done-button-text="OK" data-none-selected-text="All">
                                    <option value="" <?php if ($type == "") echo "selected"; ?>>Select</option>
                                    <option value="Full-time" data-content="<span class='label label-warning'>Full-time</span>" <?php if ($type == "Full-time") echo "selected"; ?>>Full-time</option>
                                    <option value="Part-time" data-content="<span class='label label-danger'>Part-time</span>" <?php if ($type == "Part-time") echo "selected"; ?>>Part-time</option>
                                    <option value="Freelance" data-content="<span class='label label-success'>Freelance</span>" <?php if ($type == "Freelance") echo "selected"; ?>>Freelance</option>
                                </select>
                            </div>

                            <!-- City -->
                            <div class="col-4 mb-3">
                            <label for="city" class="form-label" style="color:white;">City</label>
                            <input type="text" class="form-control me-2 search-job" name="city" value="<?= $city ?>" >
                            </div>

                            <!-- Experience -->
                            <div class="col-4 mb-3">
                                <label for="experience" class="form-label" style="color:white;">Experience</label>
                                <select name="experience" required class="selectpicker show-tick form-control" data-live-search="false" data-selected-text-format="count > 3" data-done-button="true" data-done-button-text="OK" data-none-selected-text="All">
                                    <option value="" <?php if ($exp == "") echo "selected"; ?>>Select</option>
                                    <option value="1 year" data-content="<span class='label label-warning'>Full-time</span>" <?php if ($exp == "1 year") echo "selected"; ?>>1 year</option>
                                    <option value="2 years" data-content="<span class='label label-danger'>Part-time</span>" <?php if ($exp == "2 years") echo "selected"; ?>>2 years</option>
                                    <option value="3 years" data-content="<span class='label label-success'>Freelance</span>" <?php if ($exp == "3 years") echo "selected"; ?>>3 years</option>
                                    <option value="4 years" data-content="<span class='label label-warning'>Full-time</span>" <?php if ($exp == "4 years") echo "selected"; ?>>4 years</option>
                                    <option value="5 years" data-content="<span class='label label-danger'>Part-time</span>" <?php if ($exp == "5 years") echo "selected"; ?>>5 years</option>
                                    <option value="expert" data-content="<span class='label label-success'>Freelance</span>" <?php if ($exp == "expert") echo "selected"; ?>>expert</option>
                                </select>
                            </div>

                            <!-- Deadline -->
                            <div class="col-4 mb-3">
                                <label for="deadline" class="form-label" style="color:white;">Deadline</label>
                                <input type="text" class="form-control me-2 search-job" name="deadline" value="<?= $deadline ?>" >
                            </div>

                            <!-- Job Description -->
                            <div class="col-12 mb-3">
                            <label for="Description" class="form-label" style="color:white;">Job Description</label>
                            <textarea class="bootstrap3-wysihtml5 form-control" name="description" rows="4"><?= htmlspecialchars($des) ?></textarea>
                            </div>

                          
                            <!-- Job Responsibilities -->
                            <div class="col-12 mb-3">
                                <label for="Responsibilities" class="form-label" style="color:white;">Job Responsibilities</label>
                                <textarea class="bootstrap3-wysihtml5 form-control" name="res" rows="4"><?= htmlspecialchars($resp) ?></textarea>
                            </div>

                            <!-- Job Requirements -->
                            <div class="col-12 mb-3">
                                <label for="Requirements" class="form-label" style="color:white;">Job Requirements</label>
                                <textarea class="bootstrap3-wysihtml5 form-control" name="requirements" rows="4"><?= htmlspecialchars($req) ?></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" class='btn btn-outline-primary nav-btn btn-creation'>Update</button>
                            </div>



                            
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

<!-- Updating new data -->
<?php
 
 if($_SERVER['REQUEST_METHOD']=='POST'){
    $ti = $_POST['title'];
    $cat = $_POST['category'];
    $jtype = $_POST['jobtype'];
    $cit = $_POST['city'];
    $ex = $_POST['experience'];
    $dead = $_POST['deadline'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $requ = mysqli_real_escape_string($conn, $_POST['requirements']);
    $respon = mysqli_real_escape_string($conn, $_POST['res']);
  
    $sql = "UPDATE jobs set title='$ti',
                            category_id='$cat',
                            type = '$jtype',
                            city = '$cit',
                            experience = '$ex',
                            closing_date = '$dead',
                            description = '$desc',
                            requirements = '$requ',
                            responsibility = '$respon'	
                             where job_id = '$job_id'";
    
    $res = mysqli_query($conn,$sql);
    if($res){
        $_SESSION['noti']='<div class="alert alert-success" role="alert">
                             job post is successfully updated.
                           </div>';
        header('location:'. SITEURL . 'Companies/companies_profile.php');
        die();
    }else{
        $_SESSION['noti'] = '<div class="alert alert-danger" role="alert">
                                    Failed to update job post!
                          </div>';
        header('location:'. SITEURL . 'Companies/job_detail_edit.php');
      die();
    }
 }


?>
