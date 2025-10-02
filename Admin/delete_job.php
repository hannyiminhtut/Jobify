<?php
include('../config.php');

if (isset($_POST['job_id'])) {
    $job_id = $_POST['job_id'];
    
    $delete_sql = "DELETE FROM jobs WHERE job_id = '$job_id'";
    if (mysqli_query($conn, $delete_sql)) {
        $_SESSION['noti']='<div class="alert alert-success" role="alert">
                             job post is successfully deleted.
                           </div>';
        header('location:'. SITEURL . 'Admin/check_jobposts.php');
        die();
    } else {
        $_SESSION['noti']='<div class="alert alert-danger" role="alert">
                            Failed to delete job post!
                           </div>';
        header('location:'. SITEURL . 'Admin/check_jobposts.php');
        die();
    }
}
?>
