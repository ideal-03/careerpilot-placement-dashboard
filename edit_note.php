<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: notes.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM notes WHERE id='$id' AND user_id='$user_id'");
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: notes.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['note_title'];
    $content = $_POST['note_content'];

    $conn->query("UPDATE notes SET note_title='$title', note_content='$content' WHERE id='$id' AND user_id='$user_id'");
    header("Location: notes.php");
    exit();
}

include "header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Note</h1>
        <p>Update your saved note content.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-row" style="display:block;">
            <input type="text" name="note_title" value="<?php echo $row['note_title']; ?>" required style="width:100%; margin-bottom:16px;">
            <textarea name="note_content" rows="8" required style="width:100%; padding:16px; border-radius:16px; border:1px solid #d1d5db; font-size:15px;"><?php echo $row['note_content']; ?></textarea>
        </div>

        <button type="submit" class="primary-btn">Update Note</button>
    </form>
</div>

<?php include "footer.php"; ?>