<?php
include('../config/db.php');

if (!isset($_GET['name']) || trim($_GET['name']) === '') {
    echo "<p class='text-danger'>Please enter a name.</p>";
    exit;
}

$name = mysqli_real_escape_string($conn, $_GET['name']);

$query = "SELECT * FROM students WHERE name LIKE '%$name%' LIMIT 1";
$result = mysqli_query($conn, $query);

if ($student = mysqli_fetch_assoc($result)) {
?>
    <style>
        .custom-id-card {
            width: 500px;
            height: 220px;
            border: 2px solid #000;
            display: flex;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            font-family: 'Segoe UI', sans-serif;
        }
        .custom-id-left {
            width: 40%;
            background: #004080;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }
        .custom-id-left img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #fff;
        }
        .custom-id-right {
            width: 60%;
            padding: 10px 15px;
        }
        .custom-id-right h4 {
            margin: 0 0 5px;
            font-size: 18px;
            color: #004080;
        }
        .custom-id-right p {
            margin: 3px 0;
            font-size: 14px;
        }
        .custom-id-header {
            text-align: center;
            font-weight: bold;
            color: #004080;
            font-size: 16px;
            margin-bottom: 5px;
        }
        .custom-id-footer {
            text-align: center;
            font-size: 12px;
            color: #555;
            margin-top: 8px;
        }
    </style>

    <div class="custom-id-card">
        <div class="custom-id-left">
            <img src="student/uploads/<?php echo htmlspecialchars($student['photo']); ?>" alt="Photo">
            <p>ID: <?php echo htmlspecialchars($student['id']); ?></p>
        </div>
        <div class="custom-id-right">
            <div class="custom-id-header">PRATAP COMPUTER INSTITUTE</div>
            <h4><?php echo htmlspecialchars($student['name']); ?></h4>
            <p><strong>Father:</strong> <?php echo htmlspecialchars($student['father_name']); ?></p>
            <p><strong>Class:</strong> <?php echo htmlspecialchars($student['class']); ?></p>
            <p><strong>DOB:</strong> <?php echo htmlspecialchars($student['dob']); ?></p>
            <p><strong>Mobile:</strong> <?php echo htmlspecialchars($student['mobile']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($student['address']); ?></p>
            <div class="custom-id-footer">Near Honda Agency, Bhuta, Bareilly - 243126</div>
        </div>
    </div>
<?php
} else {
    echo "<p class='text-danger'>Student not found.</p>";
}
?>
