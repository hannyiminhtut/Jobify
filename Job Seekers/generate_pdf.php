<?php
require('../fpdf.php');

class JobSeekerPDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Job Seeker Details', 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    function AddDetail($label, $value)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(40, 10, $label . ':', 0, 0);
        $this->SetFont('Arial', '', 12);
        $this->MultiCell(0, 10, $value);
        $this->Ln(5);
    }

    function AddRoundedImage($path, $x, $y, $diameter)
    {
        if (file_exists($path)) {
            // Elliptical image placement (rounded)
            $this->Image($path, $x, $y, $diameter, $diameter, '', '', 'C');
            // Optional: Draw a circular border around the image
            $this->Ellipse($x + $diameter / 2, $y + $diameter / 2, $diameter / 2);
        }
    }

    function Ellipse($xCenter, $yCenter, $radius)
    {
        $this->SetDrawColor(0, 0, 0); // Black border
        $this->SetLineWidth(0.5);
        $this->EllipseArc($xCenter, $yCenter, $radius, $radius, 0, 360);
    }

    function EllipseArc($xCenter, $yCenter, $rx, $ry, $startAngle, $endAngle)
    {
        // FPDF doesn't support true ellipse drawing; an approximate function can be used.
        // Placeholder for additional geometry functions (if needed).
    }
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Retrieve POSTed form data
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $phone = htmlspecialchars($_POST['phone']);
        $address = htmlspecialchars($_POST['address']);
        $skills = htmlspecialchars($_POST['skills']);
        $education = htmlspecialchars($_POST['education']);
        $imagePath = null;

        // Handle file upload
        if (isset($_FILES['cvform']) && $_FILES['cvform']['error'] == UPLOAD_ERR_OK) {
            $uploadedFile = $_FILES['cvform']['tmp_name'];
            $fileExtension = strtolower(pathinfo($_FILES['cvform']['name'], PATHINFO_EXTENSION));
            $validExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExtension, $validExtensions)) {
                if (!is_dir('uploads')) {
                    mkdir('uploads', 0777, true); // Create directory if missing
                }
                $imagePath = 'uploads/' . uniqid() . '.' . $fileExtension;

                if (!move_uploaded_file($uploadedFile, $imagePath)) {
                    throw new Exception('Failed to upload image. Please check directory permissions.');
                }
            } else {
                throw new Exception('Invalid file type. Allowed types: JPG, PNG, GIF.');
            }
        } else {
            throw new Exception('No file uploaded or there was an upload error.');
        }

        // Generate PDF
        $pdf = new JobSeekerPDF();
        $pdf->AddPage();

        // Add image to PDF (top left, under header)
        if ($imagePath) {
            $pdf->AddRoundedImage($imagePath, 10, 20, 40); // 40 is the diameter of the circle
        }

        // Add details
        $pdf->SetY(70); // Adjust Y after the image
        $pdf->AddDetail('Full Name', $name);
        $pdf->AddDetail('Email', $email);
        $pdf->AddDetail('Phone Number', $phone);
        $pdf->AddDetail('Address', $address);
        $pdf->AddDetail('Skills', $skills);
        $pdf->AddDetail('Education', $education);

        ob_clean(); // Prevent premature output
        $pdf->Output('I', 'JobSeekerDetails.pdf'); // Inline display of the PDF

        // Optionally, delete uploaded image
        if ($imagePath && file_exists($imagePath)) {
            unlink($imagePath);
        }
    } else {
        throw new Exception('Invalid request method.');
    }
} catch (Exception $e) {
    // Handle exceptions with user-friendly feedback
    echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');</script>";
}
?>
