<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: companies.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM company_applications WHERE id='$id' AND user_id='$user_id'");
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: companies.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company = $_POST['company_name'];
    $role = $_POST['role_applied'];
    $status = $_POST['application_status'];
    $date = $_POST['applied_date'];

    $conn->query("UPDATE company_applications SET company_name='$company', role_applied='$role', application_status='$status', applied_date='$date' WHERE id='$id' AND user_id='$user_id'");
    header("Location: companies.php");
    exit();
}

include "header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Company Application</h1>
        <p>Update your application details and status.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <input type="text" name="company_name" value="<?php echo $row['company_name']; ?>" required>
            <input type="text" name="role_applied" value="<?php echo $row['role_applied']; ?>" required>

            <select name="application_status" required>
                <option <?php if($row['application_status'] == 'Applied') echo 'selected'; ?>>Applied</option>
                <option <?php if($row['application_status'] == 'Interview Scheduled') echo 'selected'; ?>>Interview Scheduled</option>
                <option <?php if($row['application_status'] == 'Selected') echo 'selected'; ?>>Selected</option>
                <option <?php if($row['application_status'] == 'Rejected') echo 'selected'; ?>>Rejected</option>
            </select>

            <input type="date" name="applied_date" value="<?php echo $row['applied_date']; ?>" required>
        </div>

        <button type="submit" class="primary-btn">Update Application</button>
    </form>
</div>

<?php include "footer.php"; ?>