<?php
include('../config/db.php');

// Add notification form submit
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $message = $_POST['message'];

    $sql = "INSERT INTO notifications (title, message) VALUES ('$title', '$message')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Notification added successfully!');</script>";
    } else {
        echo "<script>alert('Failed to add notification.');</script>";
    }
}

// Delete notification
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM notifications WHERE id = $id");
    echo "<script>alert('Notification deleted!'); window.location.href='notifications.php';</script>";
}

// Get all notifications
$notifications = mysqli_query($conn, "SELECT * FROM notifications ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 40px; }
        .container { background: #fff; padding: 20px; max-width: 800px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        form { margin-bottom: 30px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background: #28a745; color: white; }
        .delete-btn { background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        .delete-btn:hover { background: #c82333; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Notification</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Notification Title" required>
        <textarea name="message" placeholder="Notification Message" rows="4" required></textarea>
        <button type="submit" name="submit">Add Notification</button>
    </form>

    <h2>All Notifications</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php
        if (mysqli_num_rows($notifications) > 0) {
            while ($row = mysqli_fetch_assoc($notifications)) {
                echo "<tr>";
                echo "<td>{$row['title']}</td>";
                echo "<td>{$row['message']}</td>";
                echo "<td>{$row['created_at']}</td>";
                echo "<td><a class='delete-btn' href='?delete={$row['id']}' onclick=\"return confirm('Delete this notification?');\">Delete</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4' style='text-align:center;'>No notifications yet.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
