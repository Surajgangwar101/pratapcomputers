<?php
include('../config/db.php');

// Handle new fee submission
if (isset($_POST['submit'])) {
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO fees (student_id, amount, payment_date, status)
            VALUES ('$student_id', '$amount', '$payment_date', '$status')";

    if (mysqli_query($conn, $sql)) {
        $last_insert_id = mysqli_insert_id($conn);
        echo "<script>alert('✅ Fee record added successfully!'); window.open('print_fee_receipt.php?id=$last_insert_id', '_blank'); window.location.href='manage_fee.php';</script>";
    } else {
        echo "<script>alert('❌ Failed to add fee record.');</script>";
    }
}

// Handle edit fee submission
if (isset($_POST['update_fee'])) {
    $fee_id = $_POST['fee_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $status = $_POST['status'];

    $sql = "UPDATE fees SET amount='$amount', payment_date='$payment_date', status='$status' WHERE id='$fee_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✅ Fee record updated successfully!'); window.location.href='manage_fee.php';</script>";
    } else {
        echo "<script>alert('❌ Failed to update fee record.');</script>";
    }
}

// Handle delete fee record
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM fees WHERE id='$delete_id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✅ Fee record deleted successfully!'); window.location.href='manage_fee.php';</script>";
    } else {
        echo "<script>alert('❌ Failed to delete fee record.');</script>";
    }
}

// Fetch student list
$students = mysqli_query($conn, "SELECT id, name FROM students ORDER BY name ASC");

// Fetch all fee records with optional filtering
$whereClause = "";
if (isset($_GET['search_student']) && !empty($_GET['search_student'])) {
    $search_student = mysqli_real_escape_string($conn, $_GET['search_student']);
    $whereClause .= " AND students.name LIKE '%$search_student%'";
}
if (isset($_GET['filter_status']) && !empty($_GET['filter_status'])) {
    $filter_status = mysqli_real_escape_string($conn, $_GET['filter_status']);
    $whereClause .= " AND fees.status = '$filter_status'";
}
if (isset($_GET['start_date']) && !empty($_GET['start_date']) && isset($_GET['end_date']) && !empty($_GET['end_date'])) {
    $start_date = mysqli_real_escape_string($conn, $_GET['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_GET['end_date']);
    $whereClause .= " AND fees.payment_date BETWEEN '$start_date' AND '$end_date'";
}

$fees = mysqli_query($conn, "
    SELECT fees.*, students.name
    FROM fees
    JOIN students ON students.id = fees.student_id
    WHERE 1 $whereClause
    ORDER BY fees.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Fees</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f8fa;
            padding: 30px;
        }
        .container {
            background: #fff;
            padding: 25px;
            max-width: 950px;
            margin: auto;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #002244;
            margin-bottom: 25px;
        }
        label {
            font-weight: bold;
            color: #002244;
            display: block;
            margin-bottom: 5px;
        }
        input[type="number"], input[type="date"], select {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        button {
            background: #28a745;
            color: #fff;
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            margin-bottom: 10px;
        }
        button:hover {
            background: #218838;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
        }
        .status-paid {
            color: #28a745;
            font-weight: bold;
        }
        .status-pending {
            color: #fd7e14;
            font-weight: bold;
        }
        .action-buttons a {
            margin-right: 10px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        .action-buttons a:hover {
            color: #0056b3;
        }
        .filter-section {
            background: #f9f9f9;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: 1px solid #eee;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .filter-section label {
            margin-bottom: 0;
        }
        .filter-section input[type="text"], .filter-section select, .filter-section input[type="date"] {
            width: auto;
            flex-grow: 1;
            margin-bottom: 0;
        }
        .filter-section button {
            width: auto;
            padding: 10px 15px;
        }
        .edit-form {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: #f9f9f9;
        }
        .edit-form h4 {
            margin-top: 0;
            color: #002244;
            margin-bottom: 15px;
            text-align: center;
        }
        .print-button {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .print-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>💰 Manage Student Fee</h2>

    <h3>➕ Add New Fee Record</h3>
    <form method="POST">
        <label>Select Student</label>
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php while ($s = mysqli_fetch_assoc($students)) { ?>
                <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
            <?php } ?>
        </select>

        <label>Amount (₹)</label>
        <input type="number" name="amount" step="0.01" required>

        <label>Payment Date</label>
        <input type="date" name="payment_date" required>

        <label>Status</label>
        <select name="status" required>
            <option value="">-- Select Status --</option>
            <option value="Paid">Paid</option>
            <option value="Pending">Pending</option>
        </select>

        <button type="submit" name="submit">Add Fee Record & Print</button>
    </form>

    <div class="filter-section">
        <form method="GET" style="display: flex; gap: 10px; align-items: center;">
            <label>Search Student:</label>
            <input type="text" name="search_student" placeholder="Enter student name" value="<?= isset($_GET['search_student']) ? $_GET['search_student'] : '' ?>">

            <label>Filter Status:</label>
            <select name="filter_status">
                <option value="">-- All --</option>
                <option value="Paid" <?= (isset($_GET['filter_status']) && $_GET['filter_status'] === 'Paid') ? 'selected' : '' ?>>Paid</option>
                <option value="Pending" <?= (isset($_GET['filter_status']) && $_GET['filter_status'] === 'Pending') ? 'selected' : '' ?>>Pending</option>
            </select>

            <label>Payment Date Range:</label>
            <input type="date" name="start_date" value="<?= isset($_GET['start_date']) ? $_GET['start_date'] : '' ?>">
            <label>to</label>
            <input type="date" name="end_date" value="<?= isset($_GET['end_date']) ? $_GET['end_date'] : '' ?>">

            <button type="submit">Apply Filters</button>
            <button type="button" onclick="window.location.href='manage_fee.php'">Reset Filters</button>
        </form>
    </div>

    <h3>📋 All Fee Records</h3>
    <table>
        <thead>
        <tr>
            <th>Student Name</th>
            <th>Amount</th>
            <th>Payment Date</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($fees) > 0) { ?>
            <?php while ($f = mysqli_fetch_assoc($fees)) { ?>
                <tr>
                    <td><?= $f['name'] ?></td>
                    <td>₹<?= $f['amount'] ?></td>
                    <td><?= $f['payment_date'] ?></td>
                    <td class="<?= strtolower($f['status']) === 'paid' ? 'status-paid' : 'status-pending' ?>"><?= $f['status'] ?></td>
                    <td><?= $f['created_at'] ?></td>
                    <td class="action-buttons">
                        <a href="?edit_id=<?= $f['id'] ?>">Edit</a>
                        <a href="?delete_id=<?= $f['id'] ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                        <a href="print_fee_receipt.php?id=<?= $f['id'] ?>" class="print-button" target="_blank">Print</a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr><td colspan="6" style="text-align:center;">No fee records found.</td></tr>
        <?php } ?>
        </tbody>
    </table>

    <?php if (isset($_GET['edit_id'])) {
        $edit_id = $_GET['edit_id'];
        $edit_fee_result = mysqli_query($conn, "SELECT * FROM fees WHERE id='$edit_id'");
        if (mysqli_num_rows($edit_fee_result) === 1) {
            $edit_fee = mysqli_fetch_assoc($edit_fee_result);
            ?>
            <div class="edit-form">
                <h4>✏️ Edit Fee Record</h4>
                <form method="POST">
                    <input type="hidden" name="fee_id" value="<?= $edit_fee['id'] ?>">

                    <label>Amount (₹)</label>
                    <input type="number" name="amount" step="0.01" value="<?= $edit_fee['amount'] ?>" required>

                    <label>Payment Date</label>
                    <input type="date" name="payment_date" value="<?= $edit_fee['payment_date'] ?>" required>

                    <label>Status</label>
                    <select name="status" required>
                        <option value="Paid" <?= ($edit_fee['status'] === 'Paid') ? 'selected' : '' ?>>Paid</option>
                        <option value="Pending" <?= ($edit_fee['status'] === 'Pending') ? 'selected' : '' ?>>Pending</option>
                    </select>

                    <button type="submit" name="update_fee">Update Fee Record</button>
                    <a href="manage_fee.php" style="display: block; text-align: center; margin-top: 10px; color: #6c757d; text-decoration: none;">Cancel Edit</a>
                </form>
            </div>
        <?php } else { ?>
            <p class="error">Error: Fee record not found for editing.</p>
        <?php } ?>
    <?php } ?>

</div>

</body>
</html>