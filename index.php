<?php 
    include('widget/header.php');
?>
<script>
   document.addEventListener("DOMContentLoaded", function () {
    const jobCards = document.querySelectorAll(".job-card");

    // Add fade-in effect with slight delay for each job card
    jobCards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(20px)";
        card.style.transition = `opacity 0.5s ease ${index * 0.2}s, transform 0.5s ease ${index * 0.2}s`;
    });

    // Trigger the animation when the page loads
    window.addEventListener("load", function () {
        jobCards.forEach((card) => {
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        });
    });

    // Add hover effect to scale cards slightly
    jobCards.forEach((card) => {
        card.addEventListener("mouseover", () => {
            card.style.transform = "scale(1.05)";
            card.style.boxShadow = "0 8px 16px rgba(0, 0, 0, 0.2)";
        });
        card.addEventListener("mouseout", () => {
            card.style.transform = "scale(1)";
            card.style.boxShadow = "0 4px 8px rgba(0, 0, 0, 0.1)";
        });
    });

    // Adjust job cards layout for responsiveness
    function adjustJobCards() {
        const container = document.querySelector(".job-posts-container");
        if (window.innerWidth < 768) {
            container.style.flexDirection = "column";
        } else {
            container.style.flexDirection = "row";
            container.style.flexWrap = "wrap";
            container.style.justifyContent = "center";
        }
    }

    window.addEventListener("resize", adjustJobCards);
    adjustJobCards();

    // Add spacing and border to job cards
    const jobPostsContainer = document.querySelector(".job-posts-container");
    jobPostsContainer.style.gap = "20px";
    jobCards.forEach(card => {
        card.style.border = "2px solid rgb(0, 191, 255)";
        card.style.padding = "20px";
        card.style.borderRadius = "12px";
    });
});


</script>
<style>
    /* General styling for the container */
    .container {
        max-width: 800px; /* Adjust this to match your container's width */
        margin: 0 auto; /* Center the container */
        padding: 20px;
        text-align: center; /* Center text inside the container */
    }

    /* Styling for the job cards container */
    .job-posts-container {
        display: flex;
        flex-direction: column;
        align-items: center; /* Center job cards horizontally */
        
    }

    /* Styling for the job cards */
    .job-card {
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 15px;
        margin-bottom: 15px;
        width: 400px; /* Small width for each job post */
        height: 120px; /* Fixed height for compactness */
        display: flex;
        align-items: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #e0e0e0; /* Add a border */
    }

    .job-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    /* Styling for the job card image */
    .job-card img {
        border-radius: 50%;
        width: 60px;
        height: 60px;
        object-fit: cover;
        margin-right: 15px;
    }

    /* Styling for the job card content */
    .job-card .content {
        flex: 1;
    }

    .job-card h5 {
        font-size: 1rem;
        margin: 0 0 5px 0;
        color: #007bff;
    }

    .job-card p {
        font-size: 0.9rem;
        margin: 0;
        color: #666;
    }

    .job-card .text-muted {
        font-size: 0.8rem;
        color: #999;
    }

    .job-card .btn {
        background-color: #007bff;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .job-card .btn:hover {
        background-color: #0056b3;
    }

    /* Styling for the divider line */
    .divider-line {
        border-top: 2px solid #e0e0e0;
        margin: 0;
    }

    /* Explore jobs btn */
    /* Standard CSS for the Explore Jobs Button */
.text-container a {
    text-decoration: none;
    display: inline-block;
    padding: 10px 20px;
    background-color:aliceblue;
    color: black;
    font-size: 16px;
    border-radius: 5px;
    font-weight: 600;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.text-container a:hover {
    background-color: skyblue;
    transform: scale(1.05);
}

.text-container a:active {
    background-color: #004085;
    transform: scale(1);
}



   
</style>

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="stylesheet" type="text/css" href="footer.css">
<link rel="stylesheet" type="text/css" href="all_jobs.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<h3 class="text-center mt-3" style="font-weight:1000;color:skyblue;">Great Careers & Start Here!</h2>

<!-- Search Form -->

<div class="makecenter">
    <div class="d-none d-lg-block mx-3 mb-2 centered-search">
                <form class="d-flex form_control round" role="search" method="GET" action="search_jobs.php">
                <input class="form-control me-2 search-job" type="search" name="query" placeholder="Type jobs by name or location" aria-label="Search" style="border-radius:40px;background:transparent;color:white;">
                <button class="btn btn-outline-primary nav-btn btn-creation" type="submit">Search</button>
                </form>
    </div>
</div>

<!-- Mobile view search bar-->

<div class="d-md-none d-sm-block mx-0">
            <form class="d-flex w-60  mx-1 mb-2" role="search" method="GET" action="search_jobs.php">
                <input class="form-control me-2 search-job" type="search" name="query" placeholder="Type jobs by name or location" aria-label="Search"style="border-radius:40px;background:transparent;color:white;" >
                <button class="btn btn-outline-primary nav-btn btn-creation" type="submit">Search</button>
            </form>
</div>


<div class="row">
  <div class="container-fluid p-0">
    <div id="carouselExampleCaptions" class="carousel slide balance" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/meeting.avif" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="images/company_bg.avif" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="images/meeting.avif" class="d-block w-100" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
  </div>          
</div>
<br>
<?php 
    #Executing last 5 job postings
    $sql = "SELECT * FROM jobs ORDER BY job_id DESC LIMIT 4";
    $res = mysqli_query($conn, $sql);
    
    if($res && mysqli_num_rows($res) > 0) { 
?>
    <div class="container mt-5">
        <div class="row justify-content-center mb-3">
            <div class="col-lg-10 text-center">
                <h3 class="animated-text" style="color:skyblue;font-weight:1000;">
                     Latest Job Openings
                </h3>
               
            </div>
        </div>
        <div class="job-posts-container "> <!-- Container for job posts -->
            <?php while($row = mysqli_fetch_assoc($res)) { ?>
                <div class="job-card">
                    <img src="Companies/images/<?= $row['avatar'] ?>" alt="Job Avatar">
                    <div class="content">
                        <h5><?= $row['title'] ?></h5>
                        <p><i class="fas fa-map-marker-alt"></i> <?= $row['city'] ?></p>
                        <p><i class="fas fa-briefcase"></i> <?= $row['type'] ?></p>
                        <p class="text-muted">Posted on: <?= $row['date_posted'] ?></p>
                    </div>
                    <a href="Job Seekers/jobs_view.php?id=<?= $row['job_id'] ?>" class="btn">View Details</a>
                </div>
                <div class="divider-line" style="color:white;"></div> <!-- Divider line between job posts -->
            <?php } ?>
        </div>
    </div>
<?php } ?>
<br>
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="horizontal-card">
                <!-- Image -->
                <img src="images/mine.jpg" alt="Work in Myanmar" class="img-fluid large-img">

                <!-- Text & Button Section -->
                <div class="text-container">
                    <h4 class="mb-4" style="font-weight:bold;color:aliceblue;">Looking for jobs ?</h4>
                    <a href="filter.php" class="">Explore Jobs</a>
                </div>
            </div>
        </div>
    </div>

<br><br>
<div class="row"><?php  include('widget/footer.php')?></div>
