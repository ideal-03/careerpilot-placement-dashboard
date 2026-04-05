<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$dsa_count = $conn->query("SELECT COUNT(*) AS total FROM dsa_progress WHERE user_id='$user_id'")->fetch_assoc()['total'];
$company_count = $conn->query("SELECT COUNT(*) AS total FROM company_applications WHERE user_id='$user_id'")->fetch_assoc()['total'];
$aptitude_count = $conn->query("SELECT COUNT(*) AS total FROM aptitude_progress WHERE user_id='$user_id'")->fetch_assoc()['total'];
$notes_count = $conn->query("SELECT COUNT(*) AS total FROM notes WHERE user_id='$user_id'")->fetch_assoc()['total'];

$solved_dsa = $conn->query("SELECT COUNT(*) AS total FROM dsa_progress WHERE user_id='$user_id' AND status='Solved'")->fetch_assoc()['total'];
$unsolved_dsa = $conn->query("SELECT COUNT(*) AS total FROM dsa_progress WHERE user_id='$user_id' AND status='Unsolved'")->fetch_assoc()['total'];

$applied_companies = $conn->query("SELECT COUNT(*) AS total FROM company_applications WHERE user_id='$user_id' AND application_status='Applied'")->fetch_assoc()['total'];
$interview_companies = $conn->query("SELECT COUNT(*) AS total FROM company_applications WHERE user_id='$user_id' AND application_status='Interview Scheduled'")->fetch_assoc()['total'];
$selected_companies = $conn->query("SELECT COUNT(*) AS total FROM company_applications WHERE user_id='$user_id' AND application_status='Selected'")->fetch_assoc()['total'];

$completed_aptitude = $conn->query("SELECT COUNT(*) AS total FROM aptitude_progress WHERE user_id='$user_id' AND status='Completed'")->fetch_assoc()['total'];

$score = 0;

if ($dsa_count >= 5) $score += 25;
elseif ($dsa_count >= 2) $score += 15;

if ($company_count >= 3) $score += 25;
elseif ($company_count >= 1) $score += 15;

if ($aptitude_count >= 3) $score += 25;
elseif ($aptitude_count >= 1) $score += 15;

if ($notes_count >= 3) $score += 25;
elseif ($notes_count >= 1) $score += 15;

$insight = "You're building consistency. Keep improving one section every day.";

if ($score >= 80) {
    $insight = "Excellent progress! You are looking well-prepared for placements.";
} elseif ($score >= 60) {
    $insight = "Good momentum. Focus more on DSA and applications to improve readiness.";
} elseif ($score >= 40) {
    $insight = "Decent start. Try increasing your daily practice and application tracking.";
} else {
    $insight = "You’re just getting started — stay consistent and build daily momentum.";
}

include "header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <h1>Welcome back, <?php echo $_SESSION['user_name']; ?> 👋</h1>
        <p>Smart Placement Preparation Dashboard for students and job seekers.</p>
    </div>
</div>

<div class="readiness-box">
    <div>
        <h2>Placement Readiness Score</h2>
        <p>Your current preparation level based on tracked progress across coding, aptitude, applications, and notes.</p>
    </div>
    <div class="score-circle"><?php echo $score; ?>%</div>
</div>

<div class="stats-grid">
    <div class="stat-box"><h3><?php echo $dsa_count; ?></h3><p>DSA Topics Added</p></div>
    <div class="stat-box"><h3><?php echo $company_count; ?></h3><p>Company Applications</p></div>
    <div class="stat-box"><h3><?php echo $aptitude_count; ?></h3><p>Aptitude Topics</p></div>
    <div class="stat-box"><h3><?php echo $notes_count; ?></h3><p>Saved Notes</p></div>
</div>

<div class="cards">
    <a href="dsa.php" class="card-link">
        <div class="card">
            <h3>DSA Progress</h3>
            <p>Total: <?php echo $dsa_count; ?> | Solved: <?php echo $solved_dsa; ?> | Unsolved: <?php echo $unsolved_dsa; ?></p>
        </div>
    </a>

    <a href="companies.php" class="card-link">
        <div class="card">
            <h3>Company Applications</h3>
            <p>Applied: <?php echo $applied_companies; ?> | Interviews: <?php echo $interview_companies; ?> | Selected: <?php echo $selected_companies; ?></p>
        </div>
    </a>

    <a href="aptitude.php" class="card-link">
        <div class="card">
            <h3>Aptitude Tracker</h3>
            <p>Total Topics: <?php echo $aptitude_count; ?> | Completed: <?php echo $completed_aptitude; ?></p>
        </div>
    </a>

    <a href="notes.php" class="card-link">
        <div class="card">
            <h3>Notes Section</h3>
            <p>You currently have <?php echo $notes_count; ?> saved notes for revision and interview prep.</p>
        </div>
    </a>
</div>

<div class="insight-box">
    <h2>Smart Insight</h2>
    <p><?php echo $insight; ?></p>
</div>

<div class="quick-section">
    <h2>Quick Actions</h2>
    <div class="quick-actions">
        <a href="dsa.php" class="quick-btn">+ Add DSA Topic</a>
        <a href="companies.php" class="quick-btn">+ Add Company</a>
        <a href="aptitude.php" class="quick-btn">+ Add Aptitude Topic</a>
        <a href="notes.php" class="quick-btn">+ Save Note</a>
    </div>
</div>

<div class="tips-box">
    <h2>Today’s Focus</h2>
    <ul>
        <li>Solve at least 2 DSA questions and mark them properly.</li>
        <li>Track every company you apply to so nothing gets missed.</li>
        <li>Keep aptitude and coding prep balanced.</li>
        <li>Write short notes after each important topic or mock interview.</li>
    </ul>
</div>

<?php include "footer.php"; ?>