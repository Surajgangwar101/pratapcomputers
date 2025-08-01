<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Institute Certificate - PRATAP COMPUTER INSTITUTE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> <style>
        /* Form specific styling */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #ece9e6, #ffffff);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .form-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px; /* Wider for more columns */
            animation: fadeIn 1s ease-out;
            border: 1px solid #e0e0e0;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-weight: 700;
            position: relative;
            padding-bottom: 15px;
        }
        h2::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: #007bff;
            border-radius: 2px;
        }
        .form-group label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
            display: block;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-group label.required::after {
            content: ' *';
            color: #dc3545;
            font-weight: 700;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            outline: none;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 12px 25px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            width: 100%;
            margin-top: 20px;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2);
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 123, 255, 0.3);
        }
        .btn-primary i {
            margin-right: 8px;
        }
        input[type="date"] {
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2><i class="fas fa-certificate me-2"></i>Generate Certificate - PRATAP COMPUTER INSTITUTE</h2>
        <form id="certificateForm" method="POST" action="generate_certificate.php" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="studentName" class="required"><i class="fas fa-user"></i> Student Name:</label>
                        <input type="text" class="form-control" id="studentName" name="student_name" required placeholder="Enter student's full name" aria-label="Student Name">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="fatherName" class="required"><i class="fas fa-male"></i> Father's Name:</label>
                        <input type="text" class="form-control" id="fatherName" name="father_name" required placeholder="Enter father's name" aria-label="Father's Name">
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="motherName" class="required"><i class="fas fa-female"></i> Mother's Name:</label>
                        <input type="text" class="form-control" id="motherName" name="mother_name" required placeholder="Enter mother's name" aria-label="Mother's Name">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="dob" class="required"><i class="fas fa-calendar-alt"></i> Date of Birth:</label>
                        <input type="date" class="form-control" id="dob" name="dob" required aria-label="Date of Birth">
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="rollNumber" class="required"><i class="fas fa-id-badge"></i> Roll Number:</label>
                        <input type="text" class="form-control" id="rollNumber" name="roll_number" required placeholder="e.g., PCI/2024/001" aria-label="Roll Number">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="certNumber" class="required"><i class="fas fa-file-invoice"></i> Certificate No:</label>
                        <input type="text" class="form-control" id="certNumber" name="cert_number" required placeholder="e.g., PCI/CERT/2024/001" aria-label="Certificate Number">
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="course" class="required"><i class="fas fa-book-open"></i> Course Name:</label>
                        <select class="form-select" id="course" name="course" required aria-label="Course Name">
                            <option value="">Select a Course</option>
                            <option value="ADCA (Advanced Diploma in Computer Application)">ADCA (Advanced Diploma in Computer Application)</option>
                            <option value="DCA (Diploma in Computer Application)">DCA (Diploma in Computer Application)</option>
                            <option value="DTP (Desktop Publishing)">DTP (Desktop Publishing)</option>
                            <option value="Web Designing (HTML, CSS, JS)">Web Designing (HTML, CSS, JS)</option>
                            <option value="Graphic Designing (Photoshop, CorelDraw)">Graphic Designing (Photoshop, CorelDraw)</option>
                            <option value="Basic Computer Course">Basic Computer Course</option>
                            <option value="Programming in C/C++">Programming in C/C++</option>
                            <option value="Data Entry Operator">Data Entry Operator</option>
                            </select>
                    </div>
                </div>
                 <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="gradeDivision"><i class="fas fa-star"></i> Grade/Division:</label>
                        <input type="text" class="form-control" id="gradeDivision" name="grade_division" placeholder="e.g., A+, First Division" aria-label="Grade/Division">
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <h4 class="text-center mb-4 text-primary"><i class="fas fa-images me-2"></i>Upload Images</h4>

            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="studentPhoto" class="required"><i class="fas fa-user-circle"></i> Student Photo:</label>
                        <input type="file" class="form-control" id="studentPhoto" name="student_photo" accept="image/*" required aria-label="Student Photo">
                        <small class="form-text text-muted">Max 2MB. JPG, PNG, JPEG allowed.</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="directorSign" class="required"><i class="fas fa-signature"></i> Director's Signature:</label>
                        <input type="file" class="form-control" id="directorSign" name="director_sign" accept="image/*" required aria-label="Director's Signature">
                        <small class="form-text text-muted">Max 1MB. Transparent PNG recommended.</small>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="instituteStamp" class="required"><i class="fas fa-stamp"></i> Institute Stamp:</label>
                        <input type="file" class="form-control" id="instituteStamp" name="institute_stamp" accept="image/*" required aria-label="Institute Stamp">
                        <small class="form-text text-muted">Max 1MB. Transparent PNG recommended.</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="instituteLogo" class="required"><i class="fas fa-building"></i> Institute Logo:</label>
                        <input type="file" class="form-control" id="instituteLogo" name="institute_logo" accept="image/*" required aria-label="Institute Logo">
                        <small class="form-text text-muted">Max 1MB. Transparent PNG recommended.</small>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-file-export me-2"></i> Generate Certificate</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        document.getElementById('certificateForm').addEventListener('submit', function(event) {
            const form = event.target;
            let isValid = true;

            // Check all required text/select fields
            const requiredInputs = form.querySelectorAll('input[required]:not([type="file"]), select[required]');
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            // Check required file inputs
            const requiredFileInputs = form.querySelectorAll('input[type="file"][required]');
            requiredFileInputs.forEach(input => {
                if (input.files.length === 0) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                event.preventDefault();
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                    alert('Please fill in all required fields and upload all necessary images.');
                }
            }
        });
    </script>
</body>
</html>