<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_id'] = $user['id'];

        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placement Tracker - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="main-container">
        <div class="left-panel">
            <h1>Placement Preparation Tracker</h1>
            <p>Track your DSA, aptitude, companies, and notes — all in one place.</p>
        </div>

        <div class="form-container">
            <div class="form-box">
                <h2>Welcome Back 👋</h2>
                <p class="subtitle">Login to continue your journey</p>

                <form action="" method="POST">
                    <div class="input-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <button type="submit">Login</button>
                </form>

                <p class="bottom-text">
                    Don’t have an account? <a href="signup.php">Create Account</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>