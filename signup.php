<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Insert into database
    $sql = "INSERT INTO users (full_name, email, password) 
            VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Signup successful!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placement Tracker - Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="main-container">
        <div class="left-panel">
            <h1>Start Your Placement Journey</h1>
            <p>Create your account and organize your preparation like a pro.</p>
        </div>

        <div class="form-container">
            <div class="form-box">
                <h2>Create Account 🚀</h2>
                <p class="subtitle">Sign up to begin tracking your progress</p>

                <form action="" method="POST">
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>

                    <div class="input-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Create password" required>
                    </div>

                    <button type="submit">Sign Up</button>
                </form>

                <p class="bottom-text">
                    Already have an account? <a href="index.php">Login</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>