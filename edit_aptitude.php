<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: aptitude.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM aptitude_progress WHERE id='$id' AND user_id='$user_id'");
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: aptitude.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $topic = $_POST['topic_name'];
    $status = $_POST['status'];
    $score = $_POST['score'];

    $conn->query("UPDATE aptitude_progress SET topic_name='$topic', status='$status', score='$score' WHERE id='$id' AND user_id='$user_id'");
    header("Location: aptitude.php");
    exit();
}

include "header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Aptitude Topic</h1>
        <p>Update aptitude topic details and score.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <input type="text" name="topic_name" value="<?php echo $row['topic_name']; ?>" required>

            <select name="status" required>
                <option <?php if($row['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                <option <?php if($row['status'] == 'Not Started') echo 'selected'; ?>>Not Started</option>
            </select>

            <input type="text" name="score" value="<?php echo $row['score']; ?>" placeholder="Enter score">
        </div>

        <button type="submit" class="primary-btn">Update Topic</button>
    </form>
</div>

<?php include "footer.php"; ?>