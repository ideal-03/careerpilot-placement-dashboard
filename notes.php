<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM notes WHERE id='$id' AND user_id='$user_id'");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['note_title'];
    $content = $_POST['note_content'];

    $sql = "INSERT INTO notes (user_id, note_title, note_content)
            VALUES ('$user_id', '$title', '$content')";
    $conn->query($sql);
}

$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM notes WHERE user_id='$user_id'";

if (!empty($search)) {
    $query .= " AND (note_title LIKE '%$search%' OR note_content LIKE '%$search%')";
}

$query .= " ORDER BY id DESC";
$result = $conn->query($query);

// Summary stats
$total_notes = $conn->query("SELECT COUNT(*) AS total FROM notes WHERE user_id='$user_id'")->fetch_assoc()['total'];

include "header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <h1>Notes</h1>
        <p>Store important concepts, interview tips, revision notes, and quick reminders.</p>
    </div>
</div>

<div class="summary-grid">
    <div class="summary-card"><h3><?php echo $total_notes; ?></h3><p>Total Notes Saved</p></div>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-row" style="display:block;">
            <input type="text" name="note_title" placeholder="Enter note title" required style="width:100%; margin-bottom:16px;">
            <textarea name="note_content" placeholder="Write your note here..." rows="6" required style="width:100%; padding:16px; border-radius:16px; border:1px solid #d1d5db; font-size:15px;"></textarea>
        </div>

        <button type="submit" class="primary-btn">Save Note</button>
    </form>
</div>

<form method="GET" class="toolbar">
    <input type="text" name="search" placeholder="Search notes..." value="<?php echo $search; ?>">
    <button type="submit" class="primary-btn" style="width:auto;">Search</button>
</form>

<?php if ($result->num_rows > 0) { ?>
<div class="table-wrapper">
    <table>
        <tr>
            <th>Title</th>
            <th>Content</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['note_title']; ?></td>
                <td class="note-content-cell"><?php echo nl2br($row['note_content']); ?></td>
                <td>
                    <div class="action-group">
                        <a href="edit_note.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                        <a href="notes.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this note?')">Delete</a>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php } else { ?>
    <div class="empty-state">
        <h3>No notes found</h3>
        <p>Save your revision notes, formulas, and interview reminders here.</p>
    </div>
<?php } ?>

<?php include "footer.php"; ?>