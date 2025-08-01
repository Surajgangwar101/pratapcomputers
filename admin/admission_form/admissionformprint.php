<?php
session_start(); // Start the session at the very beginning

// Check if this is an AJAX POST request for submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json'); // Respond with JSON for AJAX requests

    $response = ["status" => "error", "message" => "An unexpected error occurred during submission."];
    $errors = [];

    // Function to sanitize input
    function s($v) {
        // Use $_POST directly here as we are processing the POST request
        return htmlspecialchars($_POST[$v] ?? '', ENT_QUOTES);
    }

    $uploadDir = 'uploads/';
    // Ensure uploads directory exists and is writable
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            $errors[] = "Failed to create uploads directory. Please check server permissions.";
        }
    }

    // Function to handle file uploads
    function handleUpload($inputName, $uploadDir, $allowedExts, &$errors) {
        $filePath = ''; // Default to empty string if no upload or error
        if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES[$inputName]['tmp_name'];
            $fileName = $_FILES[$inputName]['name'];
            $fileSize = $_FILES[$inputName]['size'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $maxSize = 2 * 1024 * 1024; // 2MB

            if (!in_array($fileExtension, $allowedExts)) {
                $errors[] = "Invalid file type for '{$inputName}'. Allowed: " . implode(', ', $allowedExts);
            } else if ($fileSize > $maxSize) {
                $errors[] = "File '{$inputName}' is too large (max 2MB).";
            } else {
                // Generate a unique file name to prevent overwrites and security issues
                $newFileName = uniqid($inputName . '_') . '.' . $fileExtension;
                $destPath = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $filePath = $destPath;
                } else {
                    $errors[] = "Failed to move uploaded file for '{$inputName}'.";
                }
            }
        } else if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] !== UPLOAD_ERR_NO_FILE) {
            // Handle other upload errors (e.g., UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE)
            $errors[] = "File upload error for '{$inputName}': Code " . $_FILES[$inputName]['error'];
        } else {
            // If file is required but not uploaded (UPLOAD_ERR_NO_FILE)
            // This case is handled by the main validation logic below for required fields
        }
        return $filePath;
    }

    // --- Server-side Validation ---
    // This is a crucial step for security and data integrity.
    // Re-validate all fields that were validated client-side.

    // Basic fields (sanitized immediately)
    $student_name = s('student_name');
    $father_name = s('father_name');
    $mother_name = s('mother_name');
    $dob = s('dob');
    $gender = s('gender');
    $aadhaar_number = s('aadhaar_number');
    $mobile_number = s('mobile_number');
    $email = filter_var(s('email'), FILTER_SANITIZE_EMAIL);
    $address = s('address');
    $course = s('course');
    $last_qualification = s('last_qualification');
    $passing_year = filter_var(s('passing_year'), FILTER_VALIDATE_INT);
    $declaration_accepted = isset($_POST['declaration']);

    // Validate text fields and other inputs
    if (!preg_match("/^[a-zA-Z\s]{3,100}$/", $student_name)) $errors[] = "Invalid student name (3-100 letters/spaces).";
    if (!preg_match("/^[a-zA-Z\s]{3,100}$/", $father_name)) $errors[] = "Invalid father's name (3-100 letters/spaces).";
    if (!preg_match("/^[a-zA-Z\s]{3,100}$/", $mother_name)) $errors[] = "Invalid mother's name (3-100 letters/spaces).";
    if (empty($dob) || strtotime($dob) >= time()) $errors[] = "Invalid date of birth (must be a past date).";
    if (!in_array($gender, ['Male', 'Female', 'Other'])) $errors[] = "Invalid gender selection.";
    if (!preg_match("/^\d{12}$/", $aadhaar_number)) $errors[] = "Invalid Aadhaar number (must be 12 digits).";
    if (!preg_match("/^[6-9]\d{9}$/", $mobile_number)) $errors[] = "Invalid mobile number (must be 10 digits starting with 6-9).";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
    if (strlen($address) < 10) $errors[] = "Address is too short (min 10 characters).";
    if (empty($course)) $errors[] = "Course not selected.";
    if (strlen($last_qualification) < 3) $errors[] = "Last qualification is too short (min 3 characters).";
    $currentYear = date("Y");
    if ($passing_year === false || $passing_year < 1950 || $passing_year > ($currentYear + 5)) $errors[] = "Invalid passing year (between 1950 and " . ($currentYear + 5) . ").";
    if (!$declaration_accepted) $errors[] = "Declaration must be accepted.";

    // Handle file uploads and store paths
    $uploaded_file_paths = [];
    $uploaded_file_paths['student_photo'] = handleUpload('student_photo', $uploadDir, ['jpg', 'jpeg', 'png'], $errors);
    $uploaded_file_paths['student_signature'] = handleUpload('student_signature', $uploadDir, ['jpg', 'jpeg', 'png'], $errors);
    $uploaded_file_paths['father_photo'] = handleUpload('father_photo', $uploadDir, ['jpg', 'jpeg', 'png'], $errors);
    $uploaded_file_paths['aadhaar_card'] = handleUpload('aadhaar_card', $uploadDir, ['jpg', 'jpeg', 'png', 'pdf'], $errors);
    $uploaded_file_paths['last_qualification_certificate'] = handleUpload('last_qualification_certificate', $uploadDir, ['jpg', 'jpeg', 'png', 'pdf'], $errors);

    // Check if all *required* files were actually uploaded (not just that the function ran)
    if (empty($uploaded_file_paths['student_photo'])) $errors[] = "Student photo file is missing or invalid.";
    if (empty($uploaded_file_paths['student_signature'])) $errors[] = "Student signature file is missing or invalid.";
    if (empty($uploaded_file_paths['father_photo'])) $errors[] = "Father's photo file is missing or invalid.";
    if (empty($uploaded_file_paths['aadhaar_card'])) $errors[] = "Aadhaar card file is missing or invalid.";
    if (empty($uploaded_file_paths['last_qualification_certificate'])) $errors[] = "Qualification certificate file is missing or invalid.";


    if (empty($errors)) {
        // All validations passed and files handled.
        // Store data in session for the print page
        $_SESSION['formData'] = $_POST; // Store all POST data
        $_SESSION['filePaths'] = $uploaded_file_paths; // Store paths to uploaded files
        $_SESSION['appNo'] = "PCI-" . date("Ymd") . "-" . substr(uniqid(), -4); // Generate unique app number

        $response = ["status" => "success", "message" => "Form submitted successfully!"];
    } else {
        // If there are errors, combine them into a single message
        $response["message"] = "Submission failed: " . implode(" ", $errors);
    }

    echo json_encode($response); // Send JSON response
    exit; // Terminate script after sending JSON response
}

// --- If this is a GET request (after redirection from JavaScript) ---
// This part will render the HTML for printing.

// Retrieve data from session
$formData = $_SESSION['formData'] ?? null;
$filePaths = $_SESSION['filePaths'] ?? null;
$appNo = $_SESSION['appNo'] ?? "N/A"; // Retrieve app number from session

// Clear session data after retrieving it, so it's not reused if page is refreshed
unset($_SESSION['formData']);
unset($_SESSION['filePaths']);
unset($_SESSION['appNo']);

// Redirect back to form if no session data is found (e.g., direct access to print page)
if (!$formData || !$filePaths) {
    header("Location: admission_form.html"); // Assuming your form is admission_form.html
    exit;
}

// Use retrieved data for display in HTML
// Placeholder images (ensure these exist in your project root or adjust paths)
$placeholderPhoto = 'placeholder-photo.png';
$placeholderSign = 'placeholder-sign.png';
$placeholderFatherPhoto = 'placeholder-father-photo.png';

$studentPhoto = $filePaths['student_photo'] ?? $placeholderPhoto;
$studentSign = $filePaths['student_signature'] ?? $placeholderSign;
$fatherPhoto = $filePaths['father_photo'] ?? $placeholderFatherPhoto;
$lastQualCert = $filePaths['last_qualification_certificate'] ?? false; // Still false if not uploaded
$aadhaarCard = $filePaths['aadhaar_card'] ?? false; // Still false if not uploaded

// Helper function for sanitizing and retrieving data for print (now from $formData)
function s_print($v, $data) {
    return htmlspecialchars($data[$v] ?? '', ENT_QUOTES);
}

// Helper function to check upload status for print
function uploadStatus($filePath) {
    if ($filePath && $filePath !== '') { // Check for empty string as well
        return '<span style="color: green; font-weight: 700;">Uploaded</span>';
    } else {
        return '<span style="color: red; font-weight: 700;">Not Uploaded</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admission Form Print - PCI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700&display=swap" rel="stylesheet">


<style>
  @page {
    size: A4;
    margin: 10mm 12mm;
  }

  body {
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    font-size: 14px;
    background: #f8f9fa;
    margin: 0;
    padding: 0;
    color: #212529;
  }

  .print-container {
    max-width: 195mm;
    margin: 15px auto;
    padding: 25px 30px;
    background: #fff;
    border: 2px solid #000;
    border-radius: 6px;
    position: relative;
  }

  .header {
    display: flex;
    flex-direction: column; /* Stack elements vertically */
    align-items: center; /* Center horizontally */
    border-bottom: 2px solid #000;
    padding-bottom: 10px;
    margin-bottom: 20px;
    text-align: center; /* Center text within the header */
  }

  .header-logo img {
    width: 100px; /* Slightly larger logo for prominence */
    height: 100px;
    object-fit: contain;
    border: 1px solid #000;
    background: white;
    margin-bottom: 8px; /* Space below logo */
  }

  .header-info {
    flex-grow: 1;
    text-align: center;
    padding: 0 10px;
  }

  .header-info h1 {
    font-family: 'Merriweather', serif, 'Georgia', serif;
    font-weight: 700;
    font-size: 28px;
    text-transform: uppercase;
    margin-bottom: 2px;
    line-height: 1.1;
    white-space: normal;
    overflow: visible;
    text-overflow: clip;
  }

  .header-info p.address {
    font-weight: 600;
    font-size: 13px;
    margin-bottom: 10px;
    letter-spacing: 0.5px;
    white-space: normal;
    overflow: visible;
    text-overflow: clip;
  }

  .important-notice {
    font-size: 12px;
    font-weight: 600;
    color: #a00;
    margin: 10px auto 15px auto;
    padding: 6px 10px;
    border: 1px dashed #a00;
    background-color: #ffeeee;
    border-radius: 4px;
    line-height: 1.4;
    max-width: 90%;
  }

  .header-info h2 {
    font-weight: 700;
    font-size: 20px;
    text-decoration: underline;
    margin: 15px 0 10px 0;
  }

  .photo-block {
    position: absolute;
    top: 25px; /* Adjust top to move it up */
    right: 30px; /* Align to the right */
    width: 130px;
    text-align: center;
    z-index: 20;
    /* Removed student signature related styles from here as it's moved */
  }

  .app-no {
    position: absolute;
    top: 10px;
    left: 10px;
    font-weight: 700;
    font-size: 13px;
    border: 2px dashed #000;
    background: #ffffcc;
    padding: 4px 8px;
    user-select: all;
    white-space: nowrap;
    z-index: 10;
    box-shadow: 0 0 4px rgba(0,0,0,0.3);
    border-radius: 4px;
    max-width: 140px;
    text-align: center;
    word-wrap: break-word;
  }

.student-photo {
  display: block;
  /* Removed 'auto' from margin */
  margin-top: 3px;
  margin-bottom: 3px;
  margin-left: auto; /* This will push it to the far right if container allows */
  margin-right: -20px;   /* Or set a small right margin if you want some space from the edge */
  border: 1px solid #000;
  background: white;
  width: 90px;
  height: 110px;
  object-fit: cover;
}

.photo-label {
  font-weight: 600;
  font-size: 11px;
  margin-top: 2px;
  user-select: none;
  margin-left: auto; /* This will push it to the far right if container allows */
  margin-right: -20px;   /* Or set a small right margin if you want some space from the edge */
  object-fit: cover;
  

  /* To push it to the right */
  display: block; /* Ensure it behaves as a block to respect margins or text-align */
  margin-left: auto; /* Pushes the label to the right within its container */
  margin-right: 0;   /* Optional: Ensures no right margin */
  width: fit-content; /* Make the block element only as wide as its content */

  /* OR, if its parent is a block element and you want to align text within it: */
  /* text-align: right; */
}
  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 18px;
  }

  th, td {
    border: 1px solid #000;
    padding: 7px 9px;
    vertical-align: middle;
    font-size: 13px;
  }

  th {
    background: #e9ecef;
    font-weight: 700;
    width: 25%;
  }

  td {
    font-weight: 600;
    width: 25%;
  }

  .father-photo {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border: 1px solid #000;
    background: white;
    display: block;
    margin: 3px auto;
  }

  .father-photo-label {
    font-weight: 600;
    font-size: 11px;
    margin-top: 2px;
    user-select: none;
  }

  .declaration {
    font-weight: 600;
    background: #f9f9f9;
    border: 1px solid #000;
    padding: 10px 12px;
    margin-bottom: 25px;
    line-height: 1.3;
    font-size: 14px;
    color: #333;
  }

  .signature-row {
    display: flex;
    justify-content: space-around; /* Use space-around for even distribution */
    align-items: flex-end; /* Align items to the bottom */
    margin-top: 30px;
    flex-wrap: nowrap; /* Prevent wrapping if space allows */
    gap: 10px; /* Reduced gap for closer alignment */
  }

  .sig-block {
    width: 30%; /* Give each block a proportional width */
    text-align: center;
    font-weight: 600;
    font-size: 12px;
    user-select: none;
    display: flex; /* Use flexbox for internal alignment */
    flex-direction: column; /* Stack image and text vertically */
    align-items: center; /* Center content within the block */
  }

  .sig-block .student-sign {
    width: 120px;
    height: 50px;
    object-fit: contain;
    margin-bottom: 5px; /* Space between signature image and line */
    border: 1px solid #000;
    background: white;
  }

  .sig-line {
    border-top: 2px dashed #000;
    width: 80%; /* Make line slightly wider to fill block better */
    margin-top: auto; /* Push the line to the bottom within the flex container */
    margin-bottom: 5px; /* Space between line and text */
  }

  /* Specific adjustment for director signature to ensure consistent line width */
  .director-signature .sig-line {
    width: 80%; /* Keep consistent with other sig lines */
    margin-left: auto; /* Center it if text is right-aligned */
    margin-right: auto;
  }

  @media print {
    body, .print-container {
      margin: 0;
      box-shadow: none;
      background: #fff;
      -webkit-print-color-adjust: exact;
    }

    .print-container {
      page-break-after: avoid;
      max-width: 195mm;
      border: 2px solid #000;
      border-radius: 0;
      padding: 25px 30px;
      margin: 0 auto;
    }

    .no-print {
      display: none !important;
    }
  }
</style>
</head>
<body>

<div class="no-print text-center my-3">
  <button class="btn btn-primary" onclick="window.print()">Print / Save PDF</button>
</div>

<div class="print-container" role="main" aria-label="Admission Form">

  <header class="header" role="banner" aria-label="Institute Header">
    <div class="header-logo">
      <img src="centerimage.png" alt="Institute Logo" />
    </div>
    <div class="header-info">
      <h1>Pratap Computer Institute</h1>
      <p class="address">Near Honda Agency, Bisalpur Road, Bhuta, Bareilly‑243126 (UP)</p>
      <div class="important-notice">
        <strong>महत्वपूर्ण सूचना:</strong> यह फॉर्म संस्थान में जमा करना अनिवार्य है। सभी आवश्यक दस्तावेज़ और फोटो संलग्न करें। प्रवेश सत्यापन के लिए यह पहला पूर्ण जमा है।
      </div>
      <h2>Admission Form</h2>
    </div>
    <div class="photo-block" aria-label="Student Photo">
      <img src="<?= htmlspecialchars($studentPhoto) ?>" alt="Student Photo" class="student-photo" />
      <div class="photo-label">Student Photo</div>
    </div>
    <div class="app-no" aria-label="Application Number"><?= htmlspecialchars($appNo) ?></div>
  </header>

  <table class="table table-bordered" role="table" aria-label="Student Details">
    <tbody>
      <tr>
        <th scope="row">Student Name</th>
        <td><?= s_print('student_name', $formData) ?></td>
        <th scope="row">Father's Name</th>
        <td><?= s_print('father_name', $formData) ?></td>
      </tr>
      <tr>
        <th scope="row">Mother's Name</th>
        <td><?= s_print('mother_name', $formData) ?></td>
        <th scope="row">Date of Birth</th>
        <td><?= s_print('dob', $formData) ? date('d-M-Y', strtotime(s_print('dob', $formData))) : 'N/A' ?></td>
      </tr>
      <tr>
        <th scope="row">Gender</th>
        <td><?= s_print('gender', $formData) ?></td>
        <th scope="row">Aadhaar No.</th>
        <td><?= s_print('aadhaar_number', $formData) ?></td>
      </tr>
      <tr>
        <th scope="row">Email</th>
        <td><?= s_print('email', $formData) ?></td>
        <th scope="row">Mobile Number</th>
        <td><?= s_print('mobile_number', $formData) ?></td>
      </tr>
      <tr>
        <th scope="row">Address</th>
        <td colspan="3"><?= nl2br(s_print('address', $formData)) ?></td>
      </tr>
    </tbody>
  </table>

  <table class="table table-bordered" role="table" aria-label="Course Details">
    <tbody>
      <tr>
        <th scope="row">Course admission</th>
        <td><?= s_print('course', $formData) ?></td>
        <th scope="row">Last Qualification</th>
        <td><?= s_print('last_qualification', $formData) ?></td>
      </tr>
      <tr>
        <th scope="row">Passing Year</th>
        <td><?= s_print('passing_year', $formData) ?></td>
        <th scope="row" style="text-align:center;">Father's Photo</th>
        <td style="text-align:center;">
          <img src="<?= htmlspecialchars($fatherPhoto) ?>" alt="Father Photo" class="father-photo" />
          <div class="father-photo-label">Father Photo</div>
        </td>
      </tr>
      <tr>
        <th scope="row">Last Qualification Certificate</th>
        <td><?= uploadStatus($lastQualCert) ?></td>
        <th scope="row">Aadhaar Card</th>
        <td><?= uploadStatus($aadhaarCard) ?></td>
      </tr>
    </tbody>
  </table>

  <div class="declaration" role="contentinfo">
    I hereby declare that the information furnished above is accurate and complete to the best of my knowledge. I agree to abide by all the rules and regulations of the institute.
  </div>

  <div class="signature-row" role="contentinfo" aria-label="Signatures">
    <div class="sig-block">
      <img src="<?= htmlspecialchars($studentSign) ?>" alt="Student Signature" class="student-sign" />
      <div class="sig-line"></div>
      Student Signature
    </div>
    <div class="sig-block">
      <div class="sig-line"></div>
      Parent Signature
    </div>
    <div class="sig-block director-signature"> <div class="sig-line"></div>
      Director
    </div>
  </div>

</div>

</body>
</html>