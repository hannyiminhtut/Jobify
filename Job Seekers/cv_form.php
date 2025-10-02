<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CV Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../jobdetail.css?v=1">
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh; /* Set minimum height for full viewport coverage */
    }
    .container {
      max-width: 700px; /* Adjust max-width as needed */
    }
    .upload-container {
      border: 1px solid #ddd; /* Add a border for visual separation */
      padding: 1rem; /* Add some padding for better spacing */
      border-radius: 0.5rem; /* Add rounded corners */
    }
    .form-label {
      display: inline-block;
      width: 120px;
      margin-right: 10px;
    }
  </style>
</head>
<body>

  <div class="container p-3">
    
    <div class="row">
      <div class="container ">
       <br><br> <br><br> <br><br> <br><br> <br><br>
      </div>
      <div class="col-md-12">
        <div class="upload-container">
          <h5 class="text-center" style="font-weight:700;color:white;">CREATE YOUR CV</h5>
          <br>
         <form action="generate_pdf.php" method="post" enctype="multipart/form-data">
          <div class="row">
            <div class="col-6 mb-3">
              <label for="name" class="form-label" style="color:white;">Fullname:</label>
              <input type="text" class="form-control me-2 search-job" name="name" required >
            </div>
            <div class="col-6 mb-3">
              <label for="phone" class="form-label" style="color:white;">Phone:</label>
              <input type="text" class="form-control me-2 search-job" name="phone" required>
            </div>
            <div class="col-6 mb-3">
              <label for="email" class="form-label" style="color:white;">Email:</label>
              <input type="email" class="form-control me-2 search-job" name="email" required>
            </div>
            <div class="col-6 mb-3">
              <label for="address" class="form-label" style="color:white;">Address:</label>
              <input type="text" class="form-control me-2 search-job" name="address" required>
            </div>
            <div class="col-12 mb-3">
              <label for="eduaction" class="form-label" style="color:white;">Education:</label>
              <textarea class="bootstrap3-wysihtml5 form-control search-job" name="education" rows="5" required></textarea>
            </div>
            <div class="col-12 mb-3">
              <label for="skills" class="form-label" style="color:white;">Skills:</label>
              <textarea class="bootstrap3-wysihtml5 form-control search-job" name="skills" rows="6" required></textarea>
            </div>
            <div class="col-12 mb-3">
              <label for="cvform" class="form-label" style="color:white;">Upload image</label>
              <input type="file" class="form-control search-job" name="cvform" accept="image/*">
            </div>
            <div class="col-12 mb-3">
                <button type="submit" class="btn btn-outline-primary nav-btn btn-edit">Generate PDF</button>
            </div>
          </div>
         </form>
          
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>