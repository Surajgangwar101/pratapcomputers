<?php
include('../config/db.php');

// Check if an ID is provided to view a specific student's receipt
if (isset($_GET['receipt_id'])) {
    $receipt_id = $_GET['receipt_id'];
    $sql = "SELECT * FROM students WHERE id = $receipt_id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $student = mysqli_fetch_assoc($result);
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Admission Receipt - <?= htmlspecialchars($student['name']) ?></title>
            <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
            <style>
                /* Base styles for the receipt container and elements */
                body {
                    font-family: 'Roboto', sans-serif;
                    margin: 0;
                    padding: 15px; /* Slightly less padding */
                    background-color: #f0f2f5;
                    display: flex;
                    justify-content: center;
                    align-items: flex-start;
                    min-height: 100vh;
                    box-sizing: border-box;
                }
                .receipt-container {
                    width: 794px; /* A4 width approx (794px for portrait at 96 DPI) */
                    margin: 15px auto; /* Slightly less margin */
                    border: 1px solid #dcdcdc;
                    padding: 30px; /* Reduced padding */
                    box-sizing: border-box;
                    background-color: #ffffff;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                    position: relative;
                    border-radius: 8px;
                }
                .header {
                    text-align: center;
                    margin-bottom: 20px; /* Reduced margin */
                    padding-bottom: 15px; /* Reduced padding */
                    border-bottom: 2px solid #007bff;
                    position: relative;
                }
                .logo {
                    position: absolute;
                    top: 30px; /* Adjusted based on new padding */
                    left: 30px; /* Adjusted based on new padding */
                    width: 70px; /* Slightly smaller logo */
                    height: auto;
                    border-radius: 5px;
                    object-fit: contain; /* Ensure logo fits without cropping */
                }
                .institute-name {
                    font-family: 'Playfair Display', serif;
                    font-size: 26px; /* Slightly smaller font */
                    font-weight: 700;
                    color: #2c3e50;
                    margin-bottom: 3px; /* Reduced margin */
                    margin-top: 5px; /* Reduced margin */
                }
                .address {
                    font-size: 13px; /* Slightly smaller font */
                    color: #555;
                    margin-bottom: 10px; /* Reduced margin */
                    line-height: 1.4;
                }
                .receipt-title {
                    font-family: 'Playfair Display', serif;
                    font-size: 22px; /* Slightly smaller font */
                    font-weight: 700;
                    color: #007bff;
                    margin-top: 15px; /* Reduced margin */
                    margin-bottom: 10px; /* Reduced margin */
                    padding-bottom: 3px;
                    display: inline-block;
                }
                .receipt-info {
                    display: flex;
                    justify-content: space-between;
                    margin-bottom: 20px; /* Reduced margin */
                    font-size: 13px; /* Slightly smaller font */
                    color: #333;
                }
                .receipt-info div {
                    background-color: #e9f5ff;
                    padding: 6px 12px; /* Reduced padding */
                    border-radius: 5px;
                    border: 1px solid #b3d9ff;
                }
                .receipt-info strong {
                    color: #0056b3;
                }

                .student-details-section {
                    margin-bottom: 25px; /* Reduced margin */
                    display: flex;
                    align-items: flex-start;
                    gap: 25px; /* Reduced gap */
                }
                .student-photo {
                    width: 120px; /* Smaller photo size */
                    height: 120px; /* Smaller photo size */
                    border: 2px dashed #a0a0a0;
                    padding: 2px; /* Reduced padding */
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    overflow: hidden;
                    flex-shrink: 0;
                    border-radius: 5px;
                }
                .student-photo img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    border-radius: 3px;
                }
                .photo-placeholder {
                    width: 100%;
                    height: 100%;
                    background: #f0f0f0;
                    color: #a0a0a0;
                    font-size: 13px; /* Smaller font */
                    text-align: center;
                    line-height: 120px; /* Adjusted line height */
                    border-radius: 3px;
                }
                .student-main-info {
                    flex-grow: 1;
                    padding-left: 12px; /* Reduced padding */
                    border-left: 2px solid #eee; /* Thinner separator */
                }
                .student-name {
                    font-size: 20px; /* Slightly smaller font */
                    font-weight: 700;
                    color: #007bff;
                    margin-bottom: 5px; /* Reduced margin */
                }
                .roll-number {
                    font-size: 15px; /* Slightly smaller font */
                    color: #555;
                    margin-bottom: 10px; /* Reduced margin */
                }

                .details-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 30px; /* Reduced margin */
                    border: 1px solid #e0e0e0;
                    background-color: #fff;
                }
                .details-table th, .details-table td {
                    padding: 8px 12px; /* Reduced padding */
                    text-align: left;
                    border: 1px solid #e9ecef;
                    font-size: 14px; /* Slightly smaller font */
                    color: #333;
                }
                .details-table th {
                    background-color: #f8f9fa;
                    font-weight: 600;
                    color: #495057;
                    width: 35%;
                }
                .details-table tr:nth-child(even) {
                    background-color: #fdfdfd;
                }
                .details-table tr:hover {
                    background-color: #f5f5f5;
                }

                .signature-section {
                    display: flex;
                    justify-content: space-between;
                    margin-top: 40px; /* Reduced margin */
                    padding-top: 15px; /* Reduced padding */
                    border-top: 1px dashed #ccc;
                }
                .signature-box {
                    width: 48%; /* Adjusted width for closer elements */
                    text-align: center;
                    padding-top: 30px; /* Reduced padding */
                    position: relative;
                }
                .signature-box::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 15%; /* Adjusted for width */
                    right: 15%; /* Adjusted for width */
                    border-top: 1px solid #555;
                }
                .signature-box span {
                    font-size: 13px; /* Slightly smaller font */
                    color: #666;
                    font-weight: 500;
                    display: block;
                    margin-top: 3px; /* Reduced margin */
                }

                /* Footer for terms/notes */
                .receipt-footer {
                    margin-top: 30px; /* Reduced margin */
                    padding-top: 15px; /* Reduced padding */
                    border-top: 1px solid #eee;
                    font-size: 11px; /* Smaller font for footer */
                    color: #777;
                    text-align: center;
                    line-height: 1.5;
                }
                .receipt-footer strong {
                    color: #555;
                }

                /* Print specific styles for A4 layout and border visibility */
                @media print {
                    @page {
                        size: A4 portrait; /* Explicitly set page size to A4 portrait */
                        margin: 10mm; /* Minimal margin for print */
                    }
                    body {
                        margin: 0;
                        padding: 0;
                        background-color: #fff;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                        display: block;
                        overflow: hidden; /* Prevent scrollbars in print preview */
                    }
                    .receipt-container {
                        width: 190mm; /* A4 width (210mm) - (2*10mm margin) = 190mm */
                        min-height: auto; /* Allow height to adjust based on content */
                        margin: 0 auto; /* Center on page */
                        border: 2px solid #333; /* Stronger border for print */
                        box-shadow: none;
                        padding: 15mm; /* Adjusted padding for print */
                        page-break-after: always;
                    }
                    .logo {
                        top: 15mm; /* Adjusted based on new padding */
                        left: 15mm; /* Adjusted based on new padding */
                        width: 55px; /* Smaller for print */
                    }
                    .header {
                        margin-bottom: 10mm;
                        padding-bottom: 8mm;
                        border-bottom: 1px solid #000;
                    }
                    .institute-name {
                        font-size: 22px;
                        color: #000;
                    }
                    .address {
                        font-size: 11px;
                        color: #000;
                    }
                    .receipt-title {
                        font-size: 18px;
                        margin-top: 10mm;
                        margin-bottom: 8mm;
                        color: #000;
                        border-bottom: none;
                    }
                    .receipt-info {
                        font-size: 11px;
                        margin-bottom: 12mm;
                    }
                    .receipt-info div {
                         background-color: #fff !important;
                         border: 1px dashed #777;
                         padding: 4px 8px; /* Smaller padding */
                    }
                    .receipt-info strong {
                        color: #000;
                    }
                    .student-details-section {
                        margin-bottom: 12mm;
                        gap: 10mm;
                    }
                    .student-photo {
                        width: 90px; /* Smaller for print */
                        height: 90px; /* Smaller for print */
                        border: 1px dashed #777;
                    }
                    .photo-placeholder {
                        line-height: 90px;
                    }
                    .student-main-info {
                        padding-left: 8mm;
                        border-left: 1px solid #ccc;
                    }
                    .student-name {
                        font-size: 18px;
                        color: #000;
                    }
                    .roll-number {
                        font-size: 13px;
                        color: #333;
                    }
                    .details-table {
                        margin-bottom: 15mm;
                        border: 1px solid #555;
                    }
                    .details-table th, .details-table td {
                        padding: 7px 9px; /* Reduced padding */
                        font-size: 12px;
                        border: 1px solid #ccc;
                        color: #000;
                    }
                    .details-table th {
                        background-color: #f0f0f0 !important;
                        color: #000;
                    }
                    .details-table tr:nth-child(even) {
                        background-color: #f9f9f9 !important;
                    }
                    .signature-section {
                        margin-top: 15mm;
                        padding-top: 8mm;
                        border-top: 1px dashed #777;
                    }
                    .signature-box {
                        padding-top: 15mm;
                    }
                    .signature-box::before {
                        border-top: 1px solid #000;
                    }
                    .signature-box span {
                        font-size: 11px;
                        color: #000;
                    }
                    .receipt-footer {
                        margin-top: 10mm;
                        padding-top: 8mm;
                        border-top: 1px solid #ccc;
                        font-size: 9px;
                        color: #555;
                    }
                }
            </style>
        </head>
        <body>
            <div class="receipt-container">
                <img src="/projects/pratapcomputers/assets/images/Logo2.JPG" alt="Institute Logo" class="logo">
                <div class="header">
                    <div class="institute-name">Pratap Computer Institute</div>
                    <div class="address">Near Honda Agency, Bisalpur Road, Bhuta, Bareilly - 243126</div>
                    <div class="receipt-title">Admission Receipt</div>
                </div>

                <div class="receipt-info">
                    <div><strong>Receipt ID:</strong> #<?= htmlspecialchars($student['id']) ?></div>
                    <div><strong>Date of Issue:</strong> <?= date('d M, Y') ?></div>
                </div>

                <div class="student-details-section">
                    <div class="student-photo">
                        <?php if (!empty($student['photo']) && file_exists('../uploads/photos/' . $student['photo'])) { ?>
                            <img src="../uploads/photos/<?= htmlspecialchars($student['photo']) ?>" alt="Student Photo">
                        <?php } else { ?>
                            <div class="photo-placeholder">Photo</div>
                        <?php } ?>
                    </div>
                    <div class="student-main-info">
                        <div class="student-name"><?= htmlspecialchars($student['name']) ?></div>
                        <div class="roll-number">Roll Number: <strong><?= htmlspecialchars($student['roll_number']) ?></strong></div>
                    </div>
                </div>

                <table class="details-table">
                    <tr><th>Father's Name</th><td><?= htmlspecialchars($student['father_name']) ?></td></tr>
                    <tr><th>Date of Birth</th><td><?= htmlspecialchars($student['dob']) ?></td></tr>
                    <tr><th>Course Enrolled</th><td><?= htmlspecialchars($student['course']) ?></td></tr>
                    <tr><th>Mobile Number</th><td><?= htmlspecialchars($student['mobile']) ?></td></tr>
                    <tr><th>Email Address</th><td><?= htmlspecialchars($student['email']) ?></td></tr>
                    <tr><th>Admission Date</th><td><?= htmlspecialchars($student['admission_date']) ?></td></tr>
                    <tr><th>Total Fees</th><td>₹ ____________________</td></tr>
                    <tr><th>Fees Paid</th><td>₹ ____________________</td></tr>
                    <tr><th>Balance Due</th><td>₹ ____________________</td></tr>
                </table>

                <div class="signature-section">
                    <div class="signature-box">
                        <span>Student Signature</span>
                    </div>
                    <div class="signature-box">
                        <span>Institute Authorized Signature</span>
                    </div>
                </div>

                <div class="receipt-footer">
                    <p><strong>Note:</strong> This receipt serves as proof of admission. Keep it safe for future reference.</p>
                    <p>For any queries, please contact us at [Your Contact Number/Email].</p>
                </div>
            </div>

            <script>
                window.onload = function() {
                    window.print();
                    // Optional: Close the tab after printing. This might be blocked by browser security.
                    // If window.close() fails, the user will remain on the receipt page.
                    setTimeout(function(){ window.close(); }, 1000);
                };
            </script>
        </body>
        </html>
        <?php
        exit(); // Stop further execution of the view_students.php page
    } else {
        echo "Student record not found.";
        exit();
    }
}

// Handle delete request (remains the same as before)
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_query = "DELETE FROM students WHERE id = $delete_id";
    mysqli_query($conn, $delete_query);
    header("Location: view_students.php");
    exit();
}

// Fetch all students (remains the same as before)
$sql = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f2f2f2; }
        table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 10px; text-align: left; border: 1px solid #ccc; }
        th { background-color: #28a745; color: white; }
        tr:hover { background-color: #f5f5f5; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px; display: inline-block; }
        .edit { background-color: #007bff; color: white; }
        .delete { background-color: #dc3545; color: white; }
        .view { background-color: #17a2b8; color: white; }
        .receipt-btn { background-color: #00a65a; color: white; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        .photo { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; }
    </style>
</head>
<body>

<h2>All Students</h2>

<table>
    <tr>
        <th>Photo</th>
        <th>Name</th>
        <th>Roll Number</th>
        <th>Father</th>
        <th>Course</th>
        <th>Mobile</th>
        <th>Email</th>
        <th>Admission Date</th>
        <th>Action</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td><img src='../uploads/photos/{$row['photo']}' class='photo'></td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['roll_number']) . "</td>";
            echo "<td>" . htmlspecialchars($row['father_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['course']) . "</td>";
            echo "<td>" . htmlspecialchars($row['mobile']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['admission_date']) . "</td>";
            echo "<td>
                    <a class='btn view' href='student_profile.php?id=" . htmlspecialchars($row['id']) . "'>View</a>
                    <a class='btn edit' href='edit_student.php?id=" . htmlspecialchars($row['id']) . "'>Edit</a>
                    <a class='btn delete' href='view_students.php?delete=" . htmlspecialchars($row['id']) . "' onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
                    <a class='btn receipt-btn' href='view_students.php?receipt_id=" . htmlspecialchars($row['id']) . "' target='_blank'>Receipt</a>
                   </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='9' style='text-align:center;'>No students found.</td></tr>";
    }
    ?>
</table>

</body>
</html>