<?php
session_start();
include('../config/db.php');

// Security check: allow only logged-in admins
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../login.php');
    exit();
}

if (isset($_GET['id'])) {
    $fee_id = intval($_GET['id']); // Typecast for safety
    $sql = "SELECT fees.*, students.* FROM fees JOIN students ON students.id = fees.student_id WHERE fees.id = '$fee_id'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $fee = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🎓 Fee Receipt - Pratap Computer Institute</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
        }
        .receipt {
            max-width: 650px;
            background: #fff;
            padding: 30px;
            margin: auto;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            width: 70px;
        }
        .institute-name {
            font-size: 1.8em;
            font-weight: bold;
            color: #2c3e50;
        }
        .address {
            font-size: 0.95em;
            color: #555;
        }
        .info-table td {
            padding: 8px 4px;
        }
        .info-table td:first-child {
            font-weight: 600;
            width: 40%;
            color: #333;
        }
        .info-table img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
        }
        .amount-section {
            text-align: right;
            font-size: 1.3em;
            margin-top: 20px;
            border-top: 2px dashed #ccc;
            padding-top: 15px;
            color: #2c3e50;
        }
        .footer {
            text-align: center;
            font-size: 0.85em;
            margin-top: 20px;
            color: #888;
        }
        .btn-print {
            display: block;
            margin: 20px auto;
            text-align: center;
        }
        @media print {
            .btn-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <img src="../assets/logo.png" alt="Logo">
            <div class="institute-name">🎓 Pratap Computer Institute</div>
            <div class="address">📍 Near Honda Agency, Bisalpur Road, Bhuta, Bareilly 243126</div>
        </div>

        <table class="table info-table">
            <tr><td>👤 Student Name:</td><td><?= htmlspecialchars($fee['name']) ?></td></tr>
            <tr><td>🆔 Roll Number:</td><td><?= htmlspecialchars($fee['roll_number']) ?></td></tr>
            <tr><td>👨‍👩‍👧 Father's Name:</td><td><?= htmlspecialchars($fee['father_name']) ?></td></tr>
            <tr><td>👩 Mother's Name:</td><td><?= htmlspecialchars($fee['mother_name']) ?></td></tr>
            <tr><td>🎂 Date of Birth:</td><td><?= htmlspecialchars($fee['dob']) ?></td></tr>
            <tr><td>📚 Course:</td><td><?= htmlspecialchars($fee['course']) ?></td></tr>
            <tr><td>📞 Mobile:</td><td><?= htmlspecialchars($fee['mobile']) ?></td></tr>
            <tr><td>📧 Email:</td><td><?= htmlspecialchars($fee['email']) ?></td></tr>
            <tr><td>📅 Payment Date:</td><td><?= htmlspecialchars($fee['payment_date']) ?></td></tr>
            <tr><td>🧾 Fee ID:</td><td><?= htmlspecialchars($fee['id']) ?></td></tr>
            <tr><td>🖼️ Student Photo:</td><td><img src="../uploads/photos/<?= htmlspecialchars($fee['photo']) ?>" alt="Photo"></td></tr>
        </table>

        <div class="amount-section">
            <strong>💰 Amount Paid:</strong> ₹<?= htmlspecialchars($fee['amount']) ?>
        </div>

        <div class="footer">
            <p>This is a computer-generated receipt. No signature required.</p>
            <p>🙏 Thank you for your payment!</p>
        </div>
    </div>

    <div class="btn-print">
        <button class="btn btn-success btn-lg" onclick="window.print()">
            <i class="fas fa-print"></i> Print Receipt
        </button>
    </div>
</body>
</html>
<?php
    } else {
        echo "Fee record not found.";
    }
} else {
    echo "Invalid request.";
}
?>
