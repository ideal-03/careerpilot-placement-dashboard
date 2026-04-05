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
    $conn->query("DELETE FROM dsa_progress WHERE id='$id' AND user_id='$user_id'");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $topic = $_POST['topic'];
    $status = $_POST['status'];
    $difficulty = $_POST['difficulty'];

    $sql = "INSERT INTO dsa_progress (user_id, topic_name, status, difficulty)
            VALUES ('$user_id', '$topic', '$status', '$difficulty')";
    $conn->query($sql);
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : '';
$difficulty_filter = isset($_GET['difficulty_filter']) ? $_GET['difficulty_filter'] : '';

$query = "SELECT * FROM dsa_progress WHERE user_id='$user_id'";

if (!empty($search)) {
    $query .= " AND topic_name LIKE '%$search%'";
}
if (!empty($status_filter)) {
    $query .= " AND status='$status_filter'";
}
if (!empty($difficulty_filter)) {
    $query .= " AND difficulty='$difficulty_filter'";
}

$query .= " ORDER BY id DESC";
$result = $conn->query($query);

// Summary stats
$total_dsa = $conn->query("SELECT COUNT(*) AS total FROM dsa_progress WHERE user_id='$user_id'")->fetch_assoc()['total'];
$solved_dsa = $conn->query("SELECT COUNT(*) AS total FROM dsa_progress WHERE user_id='$user_id' AND status='Solved'")->fetch_assoc()['total'];
$unsolved_dsa = $conn->query("SELECT COUNT(*) AS total FROM dsa_progress WHERE user_id='$user_id' AND status='Unsolved'")->fetch_assoc()['total'];

include "header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <h1>DSA Progress</h1>
        <p>Track coding topics, difficulty level, and solved status for placement preparation.</p>
    </div>
</div>

<div class="summary-grid">
    <div class="summary-card"><h3><?php echo $total_dsa; ?></h3><p>Total Topics</p></div>
    <div class="summary-card"><h3><?php echo $solved_dsa; ?></h3><p>Solved</p></div>
    <div class="summary-card"><h3><?php echo $unsolved_dsa; ?></h3><p>Unsolved</p></div>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <input type="text" name="topic" placeholder="Enter DSA topic" required>

            <select name="difficulty" required>
                <option value="">Select Difficulty</option>
                <option>Easy</option>
                <option>Medium</option>
                <option>Hard</option>
            </select>

            <select name="status" required>
                <option value="">Select Status</option>
                <option>Solved</option>
                <option>Unsolved</option>
            </select>
        </div>

        <button type="submit" class="primary-btn">Add Topic</button>
    </form>
</div>

<form method="GET" class="toolbar">
    <input type="text" name="search" placeholder="Search topic..." value="<?php echo $search; ?>">

    <select name="status_filter">
        <option value="">All Status</option>
        <option value="Solved" <?php if($status_filter == 'Solved') echo 'selected'; ?>>Solved</option>
        <option value="Unsolved" <?php if($status_filter == 'Unsolved') echo 'selected'; ?>>Unsolved</option>
    </select>

    <select name="difficulty_filter">
        <option value="">All Difficulty</option>
        <option value="Easy" <?php if($difficulty_filter == 'Easy') echo 'selected'; ?>>Easy</option>
        <option value="Medium" <?php if($difficulty_filter == 'Medium') echo 'selected'; ?>>Medium</option>
        <option value="Hard" <?php if($difficulty_filter == 'Hard') echo 'selected'; ?>>Hard</option>
    </select>

    <button type="submit" class="primary-btn" style="width:auto;">Apply</button>
</form>

<?php if ($result->num_rows > 0) { ?>
<div class="table-wrapper">
    <table>
        <tr>
            <th>Topic</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['topic_name']; ?></td>
                <td>
                    <span class="badge badge-<?php echo strtolower($row['difficulty']); ?>">
                        <?php echo $row['difficulty']; ?>
                    </span>
                </td>
                <td>
                    <span class="badge badge-<?php echo strtolower($row['status']); ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <div class="action-group">
                        <a href="edit_dsa.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                        <a href="dsa.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this topic?')">Delete</a>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php } else { ?>
    <div class="empty-state">
        <h3>No DSA topics found</h3>
        <p>Start adding your coding topics to track your preparation.</p>
    </div>
<?php } ?>

<?php include "footer.php"; ?>