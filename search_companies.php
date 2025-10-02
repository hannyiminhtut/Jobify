<?php

    #connecting database
    include("config.php");

    $namequery = isset($_GET['namequery']) ? trim($_GET['namequery']):'';
    $locationquery = isset($_GET['locationquery']) ? trim($_GET['locationquery']):'';

    $company_found = false;
    $count = 0;

    //Both forms are filled
    if($namequery != '' &&  $locationquery != ''){
        $namequery = htmlspecialchars($namequery);//secure search
        $locationquery = htmlspecialchars($locationquery);//secure search

        $sql = "SELECT * FROM companies WHERE name LIKE '%$namequery%' AND city LIKE '%$locationquery%' ";

        $res = mysqli_query($conn,$sql);

        $count = mysqli_num_rows($res);

        $company_found = $res && mysqli_num_rows($res)>0;
        

    }

    //Only name from is filled
    if($namequery != '' && $locationquery == ''){
        $namequery = htmlspecialchars($namequery);//secure search

        $sql = "SELECT * FROM companies WHERE name LIKE '%$namequery%' ";
        $res = mysqli_query($conn,$sql);

        $count = mysqli_num_rows($res);

        $company_found = $res && mysqli_num_rows($res)>0;

    }

    
    //Only location from is filled
    if($namequery == '' && $locationquery != ''){
        $locationquery = htmlspecialchars($locationquery);//secure search

        $sql = "SELECT * FROM companies WHERE city LIKE '%$locationquery%' ";
        $res = mysqli_query($conn,$sql);
        $count = mysqli_num_rows($res);

        $company_found = $res && mysqli_num_rows($res)>0;

    }





?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jobify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=1">
    <style>
    .notfound{
    font-size: 22px;
    font-weight: bold;
    color: #fff;
    padding: 10px;
    background: linear-gradient(45deg, #c04000, #ffa896);
    border-radius: 8px;
    display: inline-block;
    padding: 12px 25px;
}

.found {
    font-size: 22px;
    font-weight: bold;
    color: #fff;
    padding: 10px;
    background: linear-gradient(45deg, #007bff, #00c4ff);
    border-radius: 8px;
    display: inline-block;
    padding: 12px 25px;
}
    </style>
</head>
<body>
    <div class="container p-3">
        <?php if(!$company_found): ?>
            <h4 class="text-center text-white d-none d-lg-block notfound">No Companies Found!</h4>
        <?php else: ?>
            <?php if($count == 1): ?>
                <h4 class="text-center text-white d-none d-lg-block found">We Found <?= $count ?> company</h4>
            <?php else: ?>
                <h4 class="text-center text-white d-none d-lg-block found">We Found <?= $count ?> companies</h4>
            <?php endif; ?>
        <?php endif; ?>
    <div class="row">
        <?php if(!$company_found): ?>
            
        <?php else: ?>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
                <div class="col-md-4 p-2">
                        <a href="Companies/company_details.php?id=<?= $row['cm_id'] ?>" class="text-decoration-none text-dark">
                            <div class="p-3 border-0 rounded-4 bg-body shadow">
                                <div class="d-flex">
                                    <img src="Companies/images/<?= htmlspecialchars($row['avatar']) ?>" class="rounded-4 mt-3" width="20%" height="50%">
                                    <div class="p-3">
                                        <p>Name: <?= htmlspecialchars($row['name']) ?></p>
                                        <p>Type: <?= htmlspecialchars($row['title']) ?></p>
                                        <p>City: <?= htmlspecialchars($row['city']) ?></p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
        <?php endif; ?>
    </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


