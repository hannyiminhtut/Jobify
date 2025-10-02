<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #0A0A33, #0F0F40);
      color: #fff;
      font-family: Arial, sans-serif;
    }
    .job-container {
      max-width: 900px;
      margin: 50px auto;
      background: #fff;
      color: #333;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }
    .job-title {
      font-size: 28px;
      font-weight: bold;
      color: #0A0A33;
    }
    .company-name {
      font-size: 20px;
      font-weight: bold;
      color: #555;
    }
    .job-meta p {
      margin: 5px 0;
      font-size: 16px;
    }
    .job-description {
      margin-top: 20px;
      font-size: 16px;
      line-height: 1.6;
    }
    .action-buttons {
      margin-top: 20px;
    }
    .btn-custom {
      font-size: 16px;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      display: inline-block;
      transition: 0.3s;
    }
    .btn-apply {
      background: #28a745;
      color: white;
    }
    .btn-apply:hover {
      background: #218838;
    }
    .btn-register {
      background: #007bff;
      color: white;
    }
    .btn-register:hover {
      background: #0056b3;
    }
    .btn-login {
      background: #dc3545;
      color: white;
    }
    .btn-login:hover {
      background: #c82333;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="job-container">
      <h1 class="job-title">Software Engineer</h1>
      <p class="company-name">TechCorp Solutions</p>
      <div class="job-meta">
        <p><i class="fa-solid fa-location-dot"></i> City: New York</p>
        <p><i class="fa-solid fa-clock"></i> Type: Full-time</p>
        <p><i class="fa-solid fa-calendar-days"></i> Date Posted: 2024-02-05</p>
        <p><i class="fa-solid fa-hourglass-half"></i> Deadline: 2024-03-05</p>
        <p><i class="fa-solid fa-briefcase"></i> Experience: 2+ Years</p>
      </div>
      <div class="job-description">
        <h4>Job Description</h4>
        <p>Develop and maintain web applications using modern frameworks. Work closely with the product team to implement new features.</p>
        <h4>Responsibilities</h4>
        <p>- Writing clean, scalable code.</p>
        <p>- Collaborating with designers and backend developers.</p>
        <h4>Requirements</h4>
        <p>- Experience in JavaScript, React, and Node.js.</p>
        <p>- Strong problem-solving skills.</p>
      </div>
      <div class="action-buttons">
        <a href="#" class="btn-custom btn-apply">Apply Now</a>
        <a href="#" class="btn-custom btn-register">Register to Apply</a>
        <a href="#" class="btn-custom btn-login">Login to Apply</a>
      </div>
    </div>
  </div>
</body>
</html>
