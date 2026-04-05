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
    $conn->query("DELETE FROM company_applications WHERE id='$id' AND user_id='$user_id'");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company = $_POST['company_name'];
    $role = $_POST['role_applied'];
    $status = $_POST['application_status'];
    $date = $_POST['applied_date'];

    $sql = "INSERT INTO company_applications (user_id, company_name, role_applied, application_status, applied_date)
            VALUES ('$user_id', '$company', '$role', '$status', '$date')";
    $conn->query($sql);
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : '';

$query = "SELECT * FROM company_applications WHERE user_id='$user_id'";

if (!empty($search)) {
    $query .= " AND company_name LIKE '%$search%'";
}
if (!empty($status_filter)) {
    $query .= " AND application_status='$status_filter'";
}

$query .= " ORDER BY id DESC";
$result = $conn->query($query);

// Summary stats
$total_companies = $conn->query("SELECT COUNT(*) AS total FROM company_applications WHERE user_id='$user_id'")->fetch_assoc()['total'];
$applied = $conn->query("SELECT COUNT(*) AS total FROM company_applications WHERE user_id='$user_id' AND application_status='Applied'")->fetch_assoc()['total'];
$selected = $conn->query("SELECT COUNT(*) AS total FROM company_applications WHERE user_id='$user_id' AND application_status='Selected'")->fetch_assoc()['total'];
$interview = $conn->query("SELECT COUNT(*) AS total FROM company_applications WHERE user_id='$user_id' AND application_status='Interview Scheduled'")->fetch_assoc()['total'];

include "header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <h1>Company Applications</h1>
        <p>Track all your job applications, interview statuses, and hiring progress in one place.</p>
    </div>
</div>

<div class="summary-grid">
    <div class="summary-card"><h3><?php echo $total_companies; ?></h3><p>Total Applications</p></div>
    <div class="summary-card"><h3><?php echo $applied; ?></h3><p>Applied</p></div>
    <div class="summary-card"><h3><?php echo $interview; ?></h3><p>Interview Scheduled</p></div>
    <div class="summary-card"><h3><?php echo $selected; ?></h3><p>Selected</p></div>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <input type="text" name="company_name" placeholder="Enter company name" required>
            <input type="text" name="role_applied" placeholder="Enter role applied" required>

            <select name="application_status" required>
                <option value="">Select Status</option>
                <option>Applied</option>
                <option>Interview Scheduled</option>
                <option>Selected</option>
                <option>Rejected</option>
            </select>

            <input type="date" name="applied_date" required>
        </div>

        <button type="submit" class="primary-btn">Add Application</button>
    </form>
</div>

<form method="GET" class="toolbar">
    <input type="text" name="search" placeholder="Search company..." value="<?php echo $search; ?>">

    <select name="status_filter">
        <option value="">All Status</option>
        <option value="Applied" <?php if($status_filter == 'Applied') echo 'selected'; ?>>Applied</option>
        <option value="Interview Scheduled" <?php if($status_filter == 'Interview Scheduled') echo 'selected'; ?>>Interview Scheduled</option>
        <option value="Selected" <?php if($status_filter == 'Selected') echo 'selected'; ?>>Selected</option>
        <option value="Rejected" <?php if($status_filter == 'Rejected') echo 'selected'; ?>>Rejected</option>
    </select>

    <button type="submit" class="primary-btn" style="width:auto;">Apply</button>
</form>

<?php if ($result->num_rows > 0) { ?>
<div class="table-wrapper">
    <table>
        <tr>
            <th>Company</th>
            <th>Role</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['company_name']; ?></td>
                <td><?php echo $row['role_applied']; ?></td>
                <td>
                    <span class="badge 
                        <?php
                            if ($row['application_status'] == 'Applied') echo 'badge-applied';
                            elseif ($row['application_status'] == 'Interview Scheduled') echo 'badge-interview';
                            elseif ($row['application_status'] == 'Selected') echo 'badge-selected';
                            else echo 'badge-rejected';
                        ?>">
                        <?php echo $row['application_status']; ?>
                    </span>
                </td>
                <td><?php echo $row['applied_date']; ?></td>
                <td>
                    <div class="action-group">
                        <a href="edit_company.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                        <a href="companies.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this application?')">Delete</a>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php } else { ?>
    <div class="empty-state">
        <h3>No company applications found</h3>
        <p>Start adding your applications to stay organized during placement season.</p>
    </div>
<?php } ?>

<?php include "footer.php"; ?>