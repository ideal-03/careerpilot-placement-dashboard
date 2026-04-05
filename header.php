<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerPilot</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">

    <div class="sidebar">
        <div>
            <h2>CareerPilot</h2>
            <p class="sidebar-subtitle">Placement Dashboard</p>
        </div>

        <ul>
            <li><a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active-link' : ''; ?>">Dashboard</a></li>
            <li><a href="dsa.php" class="<?php echo ($current_page == 'dsa.php') ? 'active-link' : ''; ?>">DSA Progress</a></li>
            <li><a href="companies.php" class="<?php echo ($current_page == 'companies.php') ? 'active-link' : ''; ?>">Companies</a></li>
            <li><a href="aptitude.php" class="<?php echo ($current_page == 'aptitude.php') ? 'active-link' : ''; ?>">Aptitude</a></li>
            <li><a href="notes.php" class="<?php echo ($current_page == 'notes.php') ? 'active-link' : ''; ?>">Notes</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">