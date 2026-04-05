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
    $conn->query("DELETE FROM aptitude_progress WHERE id='$id' AND user_id='$user_id'");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $topic = $_POST['topic_name'];
    $status = $_POST['status'];
    $score = $_POST['score'];

    $sql = "INSERT INTO aptitude_progress (user_id, topic_name, status, score)
            VALUES ('$user_id', '$topic', '$status', '$score')";
    $conn->query($sql);
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : '';

$query = "SELECT * FROM aptitude_progress WHERE user_id='$user_id'";

if (!empty($search)) {
    $query .= " AND topic_name LIKE '%$search%'";
}
if (!empty($status_filter)) {
    $query .= " AND status='$status_filter'";
}

$query .= " ORDER BY id DESC";
$result = $conn->query($query);

// Summary stats
$total_aptitude = $conn->query("SELECT COUNT(*) AS total FROM aptitude_progress WHERE user_id='$user_id'")->fetch_assoc()['total'];
$completed_aptitude = $conn->query("SELECT COUNT(*) AS total FROM aptitude_progress WHERE user_id='$user_id' AND status='Completed'")->fetch_assoc()['total'];
$not_started_aptitude = $conn->query("SELECT COUNT(*) AS total FROM aptitude_progress WHERE user_id='$user_id' AND status='Not Started'")->fetch_assoc()['total'];

include "header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <h1>Aptitude Progress</h1>
        <p>Track aptitude topics, completion status, and scores for placement preparation.</p>
    </div>
</div>

<div class="summary-grid">
    <div class="summary-card"><h3><?php echo $total_aptitude; ?></h3><p>Total Topics</p></div>
    <div class="summary-card"><h3><?php echo $completed_aptitude; ?></h3><p>Completed</p></div>
    <div class="summary-card"><h3><?php echo $not_started_aptitude; ?></h3><p>Not Started</p></div>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <input type="text" name="topic_name" placeholder="Enter aptitude topic" required>

            <select name="status" required>
                <option value="">Select Status</option>
                <option>Completed</option>
                <option>Not Started</option>
            </select>

            <input type="text" name="score" placeholder="Enter score (e.g. 8/10)">
        </div>

        <button type="submit" class="primary-btn">Add Topic</button>
    </form>
</div>

<form method="GET" class="toolbar">
    <input type="text" name="search" placeholder="Search aptitude topic..." value="<?php echo $search; ?>">

    <select name="status_filter">
        <option value="">All Status</option>
        <option value="Completed" <?php if($status_filter == 'Completed') echo 'selected'; ?>>Completed</option>
        <option value="Not Started" <?php if($status_filter == 'Not Started') echo 'selected'; ?>>Not Started</option>
    </select>

    <button type="submit" class="primary-btn" style="width:auto;">Apply</button>
</form>

<?php if ($result->num_rows > 0) { ?>
<div class="table-wrapper">
    <table>
        <tr>
            <th>Topic</th>
            <th>Status</th>
            <th>Score</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['topic_name']; ?></td>
                <td>
                    <span class="badge 
                        <?php
                            if ($row['status'] == 'Completed') echo 'badge-completed';
                            else echo 'badge-notstarted';
                        ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td><?php echo $row['score']; ?></td>
                <td>
                    <div class="action-group">
                        <a href="edit_aptitude.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                        <a href="aptitude.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this topic?')">Delete</a>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php } else { ?>
    <div class="empty-state">
        <h3>No aptitude topics found</h3>
        <p>Start adding aptitude topics to strengthen your placement preparation.</p>
    </div>
<?php } ?>

<?php include "footer.php"; ?>