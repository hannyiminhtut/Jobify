<?php

    session_start();
    ob_start();

    define('SITEURL',"http://localhost/Jobify/");

    $servername = "localhost";
    $user = "root";
    $password = "";
    $dbname = "job_project";

    $conn = mysqli_connect($servername,$user,$password,$dbname);

    if($conn){
       // echo 'Connected';
    }else{
        echo 'Cannot connected to the database!';
    }

    
?>