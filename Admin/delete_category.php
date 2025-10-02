<?php

#connecting database
include('../config.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM categories WHERE category_id = '$id' ";
    $res = mysqli_query($conn,$sql);
    if($res){
        $_SESSION['noti']='<div class="alert alert-success" role="alert">
                             Category is successfully deleted
                           </div>';
        header('location:'. SITEURL . 'Admin/check_categories.php');
        die();
    }else{
        $_SESSION['noti']='<div class="alert alert-danger" role="alert">
                            Failed to delete category!
                          </div>';
        header('location:'. SITEURL . 'Admin/check_categories.php');
        die();
    }


}



?>