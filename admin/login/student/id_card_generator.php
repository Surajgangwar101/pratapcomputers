<?php
// id_card_generator.php
include('../config/db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ID Card Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-container {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        .id-card {
            width: 350px;
            border: 2px solid #000;
            padding: 20px;
            border-radius: 10px;
            background: #fff;
        }
        .id-card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .footer {
            font-size: 12px;
            color: gray;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container">
    <h2 class="text-center my-4">Search Student & View ID Card</h2>

    <div class="mb-3">
        <input type="text" id="searchName" class="form-control" placeholder="Enter student name...">
    </div>

    <div class="card-container" id="studentCard">
        <!-- Student ID card will be shown here -->
    </div>
</div>

<script>
document.getElementById('searchName').addEventListener('keyup', function() {
    let name = this.value;

    if (name.length < 2) {
        document.getElementById('studentCard').innerHTML = '';
        return;
    }

    fetch('view_students.php?name=' + encodeURIComponent(name))
        .then(response => response.text())
        .then(data => {
            document.getElementById('studentCard').innerHTML = data;
        });
});
</script>

</body>
</html>
