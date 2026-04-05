<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: dsa.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM dsa_progress WHERE id='$id' AND user_id='$user_id'");
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: dsa.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $topic = $_POST['topic'];
    $difficulty = $_POST['difficulty'];
    $status = $_POST['status'];

    $conn->query("UPDATE dsa_progress SET topic_name='$topic', difficulty='$difficulty', status='$status' WHERE id='$id' AND user_id='$user_id'");
    header("Location: dsa.php");
    exit();
}

include "header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <h1>Edit DSA Topic</h1>
        <p>Update your coding topic details.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <input type="text" name="topic" value="<?php echo $row['topic_name']; ?>" required>

            <select name="difficulty" required>
                <option <?php if($row['difficulty'] == 'Easy') echo 'selected'; ?>>Easy</option>
                <option <?php if($row['difficulty'] == 'Medium') echo 'selected'; ?>>Medium</option>
                <option <?php if($row['difficulty'] == 'Hard') echo 'selected'; ?>>Hard</option>
            </select>

            <select name="status" required>
                <option <?php if($row['status'] == 'Solved') echo 'selected'; ?>>Solved</option>
                <option <?php if($row['status'] == 'Unsolved') echo 'selected'; ?>>Unsolved</option>
            </select>
        </div>

        <button type="submit" class="primary-btn">Update Topic</button>
    </form>
</div>

<?php include "footer.php"; ?>