<?php include("../config.php"); 

if(!isset($_SESSION['email'])){
    $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                             You have to login first !
                        </div>';
    header('location:'. SITEURL . 'Companies/companies_login.php');
    die();
} ?>

<!-- Getting id and avatar of company -->
<?php
    
 if((isset($_GET['id'])) and (isset($_GET['avatar']))){
    $comid = $_GET['id'];
    $image_name = $_GET['avatar'];
 }

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>job_posting</title>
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
    <div class="row">
        
            <div class="rounded-3 p-3 fdesign">
                <form action="" method="POST" enctype="multipart/form-data">
                  <div class="row">
                    <!-- Job Title -->
                        <div class="col-4 mb-3">
                            <label for="title" class="form-label" style="color:white;">Job Title</label>
                            <input type="text" class="form-control me-2 search-job" name="title" required placeholder="eg. Sales Supervisor" >
                        </div>
                    <!-- Category -->
                        <div class="col-4 mb-3">
                            <label for="select-category" class="form-label" style="color:white;">Category</label>
                            <select name="category" class="form-select" id="select-category">
                            
                    <!-- Executing categories from database -->
                             <?php
                                $sql = "SELECT * FROM CATEGORIES WHERE active='Yes' ";
                                $res = mysqli_query($conn,$sql);
                                $count = mysqli_num_rows($res);
                                if($count > 0){
                                while($row = mysqli_fetch_assoc($res)){
                                    $id = $row['category_id'];
                                    $name = $row['name']; ?>

                                    <!-- Getting cid and name as option -->
                                    <option value="<?= $id ?>"><?= $name ?></option>
                               <?php
                                } 
                            }else{
                                echo '<option value="0">No Category</option>';
                            }

                              ?>
                              
                            </select>

                        </div>
                    <!-- Job Type -->
                        <div class="col-4 mb-3">
                         <label for="title" class="form-label" style="color:white;">Job Type</label>
						  <select name="jobtype" required class="selectpicker show-tick form-control" data-live-search="false" data-selected-text-format="count > 3" data-done-button="true" data-done-button-text="OK" data-none-selected-text="All">
								<option value="" selected>Select</option>
								<option value="Full-time" data-content="<span class='label label-warning'>Full-time</span>">Full-time</option>
								<option value="Part-time" data-content="<span class='label label-danger'>Part-time</span>">Part-time</option>
								<option value="Freelance" data-content="<span class='label label-success'>Freelance</span>">Freelance</option>
						  </select>
                        </div>
                    <!-- City -->
                        <div class="col-4 mb-3">
                            <label for="city" class="form-label" style="color:white;">City</label>
                            <input type="text" class="form-control me-2 search-job" name="city" required placeholder="eg. Mandalay" >
                        </div>
                    <!-- Experience -->
                        <div class="col-4 mb-3">
                            <label for="experience" class="form-label" style="color:white;">Experience</label>
                            <select name="experience" required class="selectpicker show-tick form-control" data-live-search="false" data-selected-text-format="count > 3" data-done-button="true" data-done-button-text="OK" data-none-selected-text="All">
								<option value="" selected>Select</option>
                                <option value="entry level" data-content="<span class='label label-warning'>Full-time</span>">Entry level</option>
								<option value="1 year" data-content="<span class='label label-warning'>Full-time</span>">1 year</option>
								<option value="2 years" data-content="<span class='label label-danger'>Part-time</span>">2 years</option>
								<option value="3 years" data-content="<span class='label label-success'>Freelance</span>">3 years</option>
                                <option value="4 years" data-content="<span class='label label-warning'>Full-time</span>">4 years</option>
								<option value="5 years" data-content="<span class='label label-danger'>Part-time</span>">5 years</option>
								<option value="expert" data-content="<span class='label label-success'>Freelance</span>">expert</option>
						    </select>
                        </div>
                    <!-- Deadline -->
                        <div class="col-4 mb-3">
                            <label for="deadline" class="form-label" style="color:white;">Deadline</label>
                            <input type="text" class="form-control me-2 search-job" name="deadline" required placeholder="eg. 2025-12-31" >
                        </div>
                    <!-- Job Description -->
                        <div class="col-12 mb-3">
                        <label for="Description" class="form-label" style="color:white;">Job Description</label>
                        <textarea class="bootstrap3-wysihtml5 form-control" name="description" rows="4"></textarea>
                       </div>
                    <!-- Job Responsibilities -->
                       <div class="col-12 mb-3">
                        <label for="Responsibilies" class="form-label" style="color:white;">Job Responsibilies</label>
                        <textarea class="bootstrap3-wysihtml5 form-control" name="res" rows="4"></textarea>
                       </div>
                    <!-- Job Requirements -->
                       <div class="col-12 mb-3">
                        <label for="Requirements" class="form-label" style="color:white;">Job Requirements</label>
                        <textarea class="bootstrap3-wysihtml5 form-control" name="requirements" rows="4"></textarea>
                       </div>
                    <!-- Post button -->
                       <div class="col-12">
                        <button type="submit" class='btn btn-outline-primary nav-btn btn-creation'>Post</button>
                       </div>
                   </div>
                </form>
            </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

<!-- Handing job posting -->

<?php
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $title = $_POST['title'];
        $cid = $_POST['category'];
        $type = $_POST['jobtype'];
        $city = $_POST['city'];
        $experience = $_POST['experience'];
        $deadline = $_POST['deadline'];
        #$des = $_POST['description'];
        #$res = $_POST['requirements'];
        #$req = $_POST['requirements'];

        $des = mysqli_real_escape_string($conn, $_POST['description']);
        $req = mysqli_real_escape_string($conn, $_POST['requirements']);
        $res = mysqli_real_escape_string($conn, $_POST['res']);

        //executing current d/m/y
        $current = (new DateTime())->format('Y-m-d');

        $sql = "INSERT INTO jobs (cm_id,category_id,avatar,title,city,type,experience,description,responsibility,requirements,date_posted,closing_date)
                            values('$comid','$cid','$image_name','$title','$city','$type','$experience','$des','$res','$req','$current','$deadline')";
        
        

        $res = mysqli_query($conn,$sql);
        if($res){
            $_SESSION['noti'] = '<div class="alert alert-success" role="alert">
                                     Job successfully posted
                                </div>';
            header('location:'. SITEURL . 'Companies/job_posting.php');
            exit();
        }else{
            $_SESSION['noti']= '<div class="alert alert-danger" role="alert">
                                 failed to post job!
                                </div>';
            header('location:'. SITEURL . 'Companies/job_posting.php');
            exit();
        }
    }
?>