<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            text-align: center;
        }
        .container {
            padding: 10px 0;
        }
        .team-card {
            background: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
            padding: 25px;
            transition: transform 0.3s;
            width: 100%;
            max-width: 250px;
            margin: auto;
            border:2px solid black;
            height:300px;
            background-color: #FFFFFF10;
            border:1px solid rgb(0, 191, 255);
            
        }
        
        .team-card:hover {
            transform: translateY(-5px);
        }

        .team-card img {
            width: 100%;
            height: 200px;
            border-radius: 12px;
            object-fit: cover;
           

        }
        .team-card h5 {
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 7px;
            color:white;
        }

        .team-card p {
            font-size: 0.9rem;
            color: aliceblue;
        }

        .text-section {
            padding-left: 110px;
        }

        .img-grid img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .idesign{
          border: 2px solid black;
         
        }

        .map{
          background-color:transparent;
          border:1px solid rgb(0, 191, 255);
        }

        /* Ensure labels are left-aligned */
        .form-label {
            text-align: left !important;
            display: block; /* Forces the label to occupy full width */
        }

        /* Adjust input fields for consistency */
        .form-control {
            width: 100%;
          
        }

        .shadow{
            background-color: #1A1A50;
            border: 2px solid darkblue;
          
        }

            
        .btn-custom {
            background-color: #007bff; 
            color: white;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            transition: all 0.3s ease-in-out;
            text-align: left;
        }

    
        .btn-custom:hover {
            background-color: #0056b3;
            transform: scale(1.05);
                }
                
        /* Contact Box - Same Size */
        .contact-box {
            background-color: #0D1B2A; /* Dark background */
            border-radius: 12px;
            padding: 20px;
            color: white;
            min-height: 100%; /* Make sure both sections have equal height */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Contact Info Separator */
        .contact-line {
            height: 2px;
            width: 100px;
            background-color:white;
            margin: 8px auto;
        }

        /* Textarea and Map Same Size */
        .text-box, .map-box {
            height: 180px;  /* Same height for textarea and map */
            width: 100%;
        }

        /* Social Media Icons */
        .social-icon {
            font-size: 20px;
            color: white;
            margin: 0 10px;
            transition: 0.3s;
        }

        .social-icon:hover {
            color: #007bff;
        }

    


    </style>
</head>
<body>
<div class="row align-items-center mt-5">
            <div class="col-lg-6 text-section ">
                <h4 style="color:skyblue;font-weight:bold;">Jobify: Connecting Talent with Opportunities</h4>
                <div style="color:white;text-align: justify;"  class="mt-3"><strong>Jobify.com</strong> simplifies the hiring process by bridging the gap between job seekers and companies. With a seamless interface, users can quickly explore a range of job opportunities, while employers can easily identify and hire top talent with confidence. Our platform ensures efficient and effective recruitment for all.</div>
                <div style="color:white;text-align: justify; margin-top: 15px;">Our website features an advanced search function, allowing users to refine job listings with greater detail. Companies can conveniently review structured CVs, making the hiring process more transparent and effective.</div>
                <div style="color:white;text-align: justify; margin-top: 15px;">Job applications are processed directly on our platform, eliminating the need for email delays. Candidates receive real-time updates, ensuring a smooth and efficient hiring experience.</div>
                
            </div>
            <div class="col-lg-6">
               <div class="col-md-6">
                  <img src="images/meet.jpg" style="width:500px;" class="rounded-3 idesign">
               </div>
            </div>
</div>
<br><br>
    <div class="container">
        <h4 class="mb-1" style="color:skyblue;font-weight:bold;">Meet Our Team</h4>
        <p style="color:white;">We build a platform to connect job seekers with companies for career growth.</p>
        
        <div class="row justify-content-center g-2">
            <div class="col-md-4">
                <div class="team-card">
                    <img src="images/winpa.jpg" alt="winpapathaw">
                    <h5>Win Pa Pa Thaw</h5>
                    <!--<p>DevOps Engineer</p>-->
                </div>
            </div>
            <div class="col-md-4">
                <div class="team-card">
                    <img src="images/han.jpg" alt="hannyiminhtut">
                    <h5>Han Nyi Min Htut</h5>
                  <!--  <p>Backend Developer</p> -->
                </div>
            </div>
            <div class="col-md-4">
                <div class="team-card">
                    <img src="images/myatnoethu.jpg" alt="myatnoethu">
                    <h5>Myat Noe Thu</h5>
                  <!--  <p>Frontend Developer</p> -->
                </div>
            </div>
        </div>

        <div class="row justify-content-center g-4 mt-1">
            <div class="col-md-4">
                <div class="team-card">
                    <img src="images/mmm.jpg" alt="myintmyatmoe">
                    <h5>Myint Myat Moe</h5>
                <!--    <p>UI/UX Designer</p> -->
                </div>
            </div>
            <div class="col-md-4">
                <div class="team-card">
                    <img src="images/shwe.jpg" alt="shweyiwin">
                    <h5>Shweyi Win</h5>
                <!--    <p>Database Administrator</p> -->
                </div>
            </div>
        </div>
    </div>

<br>
<div class="container p-3">
    <div class="row justify-content-center">
    <div class="text-center text-white mb-1">
        <h4 style="color:skyblue;font-weight:bold;">Love to hear from you, get in touch with us.</h4>
        <p>Fill up the form and our team will get back to you within 24 hours or just contact us directly.</p>
    </div>
        <!-- Get in Touch Section -->
        <div class="col-md-6 p-3">
            <div class="rounded-3 p-4 shadow contact-box">
                <h4 class="text-white fw-bold text-center">Get In Touch With Us</h4>
                <hr class="contact-line">

                <form class="row g-3" action="send_mail.php" method="POST">
                    <div class="col-md-12 mt-3">
                        <input type="text" class="form-control" id="inputName" placeholder="Your Name" name="name">
                    </div>
                    <div class="col-md-12 mb-4">
                        <input type="email" class="form-control" id="inputEmail" placeholder="Your Email" name="email">
                    </div>
                    <div class="col-md-12">
                        <textarea class="form-control text-box" placeholder="Leave Your Message" id="textarea" name="message"></textarea>
                    </div>
                    <div class="col-12 text-start">
                        <button class="btn-custom" type="submit">Send Message</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Contact Information Section -->
        <div class="col-md-6 p-3">
            <div class="rounded-3 p-4 shadow contact-box">
                <h4 class="text-white fw-bold text-center">Contact Information</h4>
               
                
                <!-- Phone -->
                <div class="d-flex align-items-center mt-1">
                    <i class="bi bi-telephone-fill text-light fs-5 me-2"></i>
                    <span class="text-light ">09694902120</span>
                </div>
                
                <!-- Email -->
                <div class="d-flex align-items-center mt-1">
                    <i class="bi bi-envelope-fill text-light fs-5 me-2"></i>
                    <span class="text-light ">jobify74@gmail.com</span>
                </div>
                
                <!-- Location -->
                <div class="d-flex align-items-center mt-1">
                    <i class="bi bi-geo-alt-fill text-light fs-5 me-2"></i>
                    <span class="text-light ">Parami Road, Hlaing Township, Yangon</span>
                </div>

                <!-- Google Map -->
                <div class="map-container mt-1">
                    <iframe 
                        class="rounded-3 map-box"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3818.4035238014817!2d96.13277827369586!3d16.855921617900908!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1936f625d4ba7%3A0x9676670831769962!2sUniversity%20of%20Information%20Technology(UIT)!5e0!3m2!1sen!2smm!4v1739344222005!5m2!1sen!2smm"
                        allowfullscreen="" loading="lazy">
                    </iframe>
                </div>

                <!-- Social Media Icons -->
                <div class="d-flex justify-content-center mt-2">
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br>
<?php include('widget/footer.php') ?>


 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
