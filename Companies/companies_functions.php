<?php include("../config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Companies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="../com_style.css?v=1">
</head>
<body>
  <!--navbar-->
  <div class="rounded-2 p-3">
  <nav class="navbar navbar-expand-lg bg-transparent">
    <div class="container-fluid"> 
      <!-- SKip
      <a class="navbar-brand" href="#"><img src="images/logo.png" class="logo" height="55px" width="80px"/></a>
      <h3 class="jobify">JOBIFY</h3> -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
      </button>    
        <div class="container-fluid justify-content-end collapse navbar-collapse" id="navbarSupportedContent">
          <a href="./companies_login.php" class="btn btn-outline-primary nav-btn btn-creation mx-3">Company Login</a> 
          <a href="./companies_register.php" class="btn btn-outline-primary nav-btn btn-creation">Company Register</a>
        </div>
    </div>
  </nav>
  </div>
  <!--bodytext-->
  <!-- Skip 
  <div class="bodytext">
    <h2>Connecting top talent with top opportunities</h2>
    <p>At JOBIFY, we bring together ambitious individuals and forward-thinking organizations.<br> By simplifying the hiring process, we ensure every match is a step toward mutual success.</p>
  </div> -->
  <div class="row">
  <div class="conatianer p-3 bodytext">
  <div class="col-md-6 p-3 mx-3">
  <p>We bring together ambitious individuals and forward-thinking organizations.<br> By simplifying the hiring process, we ensure every match is a step toward mutual success.</p>
  </div>
  </div>
  </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>