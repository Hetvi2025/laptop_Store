<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$message = "";
$email = $_SESSION['admin_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT password FROM admin WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && $row['password'] === $current) {
        if ($new === $confirm) {
            $update = $conn->prepare("UPDATE admin SET password=? WHERE email=?");
            $update->bind_param("ss", $new, $email);
            if ($update->execute()) {
                $message = "<div class='alert alert-success' id='success-alert'>Password changed successfully.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error updating password.</div>";
            }
        } else {
            $message = "<div class='alert alert-warning'>New passwords do not match.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Incorrect current password.</div>";
    }
}
?>

<div class="container mt-4">
    <h3 class="mb-4 fw-bold text-secondary">Change Password</h3>
    <?= $message; ?>

    <div class="card shadow-sm border-0" style="max-width: 600px;">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button class="btn btn-success" type="submit">Update Password</button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>