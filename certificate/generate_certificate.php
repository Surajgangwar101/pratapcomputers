<?php
// Enable error reporting for debugging - REMOVE OR SET TO 0 FOR PRODUCTION
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Define a directory for uploads (ensure this directory exists and is writable by the web server)
$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    // Attempt to create directory if it doesn't exist.
    // 0777 is highly permissive, useful for testing, but consider stricter permissions (e.g., 0755) in production.
    mkdir($upload_dir, 0777, true); 
}

// Function to handle file uploads
function uploadImage($file_key, $target_dir) {
    // Check if the file was actually uploaded without errors
    if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
        $file_tmp_name = $_FILES[$file_key]['tmp_name'];
        // Generate a unique name to prevent overwriting and security issues
        $file_name = uniqid() . '_' . basename($_FILES[$file_key]['name']); 
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Basic image validation
        $check = getimagesize($file_tmp_name);
        if ($check === false) {
            error_log("Upload Error: File is not an image for key " . $file_key);
            return false; // Not an image
        }
        // Max file size check (5MB)
        if ($_FILES[$file_key]['size'] > 5 * 1024 * 1024) { 
            error_log("Upload Error: File too large for key " . $file_key);
            return false; // File too large
        }
        // Allowed file types
        if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
            error_log("Upload Error: Invalid file type for key " . $file_key . ", type: " . $imageFileType);
            return false; // Invalid file type
        }

        // Attempt to move the uploaded file to its permanent location
        if (move_uploaded_file($file_tmp_name, $target_file)) {
            return $target_file; // Return path to saved file
        } else {
            // Log specific error if move_uploaded_file fails
            error_log("Upload Error: Failed to move uploaded file for key " . $file_key . ". PHP Error Code: " . $_FILES[$file_key]['error'] . ". Check folder permissions.");
            return false; // Failed to move file
        }
    } elseif (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] !== UPLOAD_ERR_NO_FILE) {
        // Log other upload errors (e.g., UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE)
        error_log("Upload Error: Problem with file upload for key " . $file_key . ". PHP Error Code: " . $_FILES[$file_key]['error']);
    }
    return false; // Upload failed or no file provided
}

// Ensure this script is accessed via POST method to process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $studentName = htmlspecialchars($_POST['student_name'] ?? '');
    $fatherName = htmlspecialchars($_POST['father_name'] ?? '');
    $motherName = htmlspecialchars($_POST['mother_name'] ?? '');
    $dob = htmlspecialchars($_POST['dob'] ?? '');
    $rollNumber = htmlspecialchars($_POST['roll_number'] ?? '');
    $certNumber = htmlspecialchars($_POST['cert_number'] ?? '');
    $course = htmlspecialchars($_POST['course'] ?? '');
    $gradeDivision = htmlspecialchars($_POST['grade_division'] ?? 'N/A');

    // Handle image uploads
    $studentPhotoPath = uploadImage('student_photo', $upload_dir);
    $directorSignPath = uploadImage('director_sign', $upload_dir);
    $instituteStampPath = uploadImage('institute_stamp', $upload_dir);
    $instituteLogoPath = uploadImage('institute_logo', $upload_dir);

    // Default placeholder images if upload fails or no file provided
    // These URLs are used if the uploadImage function returns false.
    $studentPhotoSrc = $studentPhotoPath ?: 'https://via.placeholder.com/150x150?text=Student+Photo';
    $directorSignSrc = $directorSignPath ?: 'https://via.placeholder.com/150x50?text=Director+Sign';
    $instituteStampSrc = $instituteStampPath ?: 'https://via.placeholder.com/100x100?text=Stamp';
    $instituteLogoSrc = $instituteLogoPath ?: 'https://via.placeholder.com/100x100?text=Logo';

    // Get current date for certificate issuance
    $issueDate = date("F j, Y"); // Format: July 7, 2025

    // Format DOB for display
    $formattedDob = date("F j, Y", strtotime($dob));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - <?php echo $studentName; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="certificate-container">
        <div class="institute-header">
            <img src="<?php echo $instituteLogoSrc; ?>" alt="Institute Logo" class="institute-logo">
            <div class="institute-info">
                <h1>PRATAP COMPUTER INSTITUTE</h1>
                <p class="tagline">Empowering Minds Through Technology</p>
            </div>
            <div class="certificate-no">
                Certificate No: <span><?php echo $certNumber; ?></span>
            </div>
        </div>

        <div class="certificate-title">
            <h2>CERTIFICATE OF COMPLETION</h2>
            <p>THIS CERTIFICATE IS PROUDLY PRESENTED TO</p>
        </div>

        <div class="student-name-box">
            <img src="<?php echo $studentPhotoSrc; ?>" alt="Student Photo" class="student-photo">
            <h3><?php echo $studentName; ?></h3>
        </div>

        <div class="certificate-details">
            <p>Son/Daughter of <span><?php echo $fatherName; ?></span> and <span><?php echo $motherName; ?></span>,</p>
            <p>Date of Birth: <span><?php echo $formattedDob; ?></span>, Roll Number: <span><?php echo $rollNumber; ?></span>,</p>
            <p>for successfully completing the course:</p>
            <p class="course-name-highlight"><span><?php echo $course; ?></span></p>
            <p>with a grade of <span><?php echo $gradeDivision; ?></span>.</p>
            <p class="issue-date">Issued on: <span><?php echo $issueDate; ?></span></p>
        </div>

        <div class="certificate-footer">
            <div class="signature-block">
                <img src="<?php echo $directorSignSrc; ?>" alt="Director Signature" class="signature-img director-sign">
                <hr>
                <p>Director's Signature</p>
            </div>
            <div class="stamp-block">
                <img src="<?php echo $instituteStampSrc; ?>" alt="Institute Stamp" class="stamp-img">
            </div>
            <div class="signature-block">
                <br>
                <hr>
                <p>Authorized Signatory</p>
            </div>
        </div>
        <p class="website-info">www.pratapcomputerinstitute.com</p>
    </div>
    </body>
</html>

<?php
} else {
    // If accessed directly without POST data, redirect to the form
    header("Location: index.php");
    exit();
}
?>