<?php 
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        echo "<div style='color: red; text-align: center; font-weight: bold;'>❌ Username and password are required.</div>";
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin'] = $user['username'];

        // Success message with redirect
        echo "
        <div style='
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: #e6ffe6;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            font-size: 1.8rem;
            color: #006600;
            font-weight: bold;
            z-index: 9999;
        '>
            ✅ Successfully Logged In - Admin Dashboard 😄
        </div>
        <script>
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 5000);
        </script>";
        exit;
    } else {
        echo "<div style='color: crimson; text-align: center; font-weight: bold;'>❌ Invalid username or password.</div>";
    }
}
?>
