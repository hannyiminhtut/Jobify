<?php
    // Connect to the database
    include("config.php");

    // Get the search query and trim spaces
    $query = isset($_GET['query']) ? trim($_GET['query']) : '';

    // Initialize variable to track if jobs are found
    $jobs_found = false;

    // Only execute the query if $query is not empty
    if ($query !== '') {
        $query = htmlspecialchars($query); // Secure the user input
        $sql = "SELECT * FROM jobs WHERE 
                title LIKE '%$query%' OR 
                city LIKE '%$query%' ";
        
        /*  $sql = "SELECT * FROM jobs WHERE 
                title LIKE '%$query%' OR 
                city LIKE '%$query%' OR 
                description LIKE '%$query%' OR 
                responsibility LIKE '%$query%' OR 
                requirements LIKE '%$query%'"; */

        $res = mysqli_query($conn, $sql);
        $jobs_found = $res && mysqli_num_rows($res) > 0; // Check if any jobs are found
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
            /* Styling for job categories container */
.container {
    max-width: 1200px;
}

/* Job card styles */
.job-card {
    transition: all 0.3s ease-in-out;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    border: none;
}

.job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
}

/* Job image */
.job-image {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #ddd;
    margin-right: 15px;
}

/* Job details */
.job-info p {
    margin: 5px 0;
    font-size: 16px;
    font-weight: 500;
    color: #333;
}

.job-info p span {
    font-weight: bold;
    color: #007bff;
}

/* Job category heading */
.job-category-heading {
    font-size: 22px;
    font-weight: bold;
    color: #fff;
    padding: 10px;
    background: linear-gradient(45deg, #007bff, #00c4ff);
    border-radius: 8px;
    display: inline-block;
    padding: 12px 25px;
}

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

/* Link styling */
a.text-decoration-none {
    text-decoration: none !important;
}

@media (max-width: 768px) {
    .job-card {
        padding: 15px;
    }
}

    </style>
</head>
<body>
    <div class="container p-3">
        <?php if($query === '' || !$jobs_found){?>
            <h4 class="notfound text-center text-white d-none d-lg-block">
             No Jobs Found!
        </h4>
      <?php  }else{?>
        <h4 class="job-category-heading text-center text-white d-none d-lg-block">
            Jobs Like "<?= htmlspecialchars($query) ?>"
        </h4> <?php } ?>

        <div class="row">
            <?php if ($query === '' || !$jobs_found): ?>
                <!-- No jobs found or invalid query -->
                
            <?php else: ?>
                <!-- Display the jobs -->
                <?php while ($row = mysqli_fetch_assoc($res)): ?>
                    <div class="col-md-4 p-2">
                        <a href="Job Seekers/jobs_view.php?id=<?= $row['job_id'] ?>" class="text-decoration-none">
                            <div class="job-card d-flex align-items-center">
                                <img src="Companies/images/<?= htmlspecialchars($row['avatar']) ?>" class="job-image">
                                <div class="job-info">
                                    <p><span>Title:</span> <?= htmlspecialchars($row['title']) ?></p>
                                    <p><span>Type:</span> <?= htmlspecialchars($row['type']) ?></p>
                                    <p><span>City:</span> <?= htmlspecialchars($row['city']) ?></p>
                                    <p><span>Deadline:</span> <?= htmlspecialchars($row['closing_date']) ?></p>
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

