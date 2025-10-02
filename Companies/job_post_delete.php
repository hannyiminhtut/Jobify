<?php

include("../config.php");
#getting job_id
if(isset($_GET['id'])){
    $id = $_GET['id'];
    
}

$sql = "DELETE FROM jobs where job_id = '$id' ";
$res = mysqli_query($conn,$sql);
if($res){
    $_SESSION['noti']='<div class="alert alert-success" role="alert">
                         job post is successfully deleted.
                       </div>';
    header('location:'. SITEURL . 'Companies/companies_profile.php');
    die();
}else{
    $_SESSION['noti'] = '<div class="alert alert-danger" role="alert">
                                Failed to delete job post!
                      </div>';
    header('location:'. SITEURL . 'Companies/job_detail.php');
  die();
}

?>