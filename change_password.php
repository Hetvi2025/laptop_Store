<?php
session_start();
include 'db_connect.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = "<div class='alert alert-danger text-center'>All fields are required.</div>";
    } elseif ($new_password !== $confirm_password) {
        $message = "<div class='alert alert-danger text-center'>New passwords do not match.</div>";
    } else {
        // Fetch current password
        $query = "SELECT password FROM user WHERE user_id = $user_id";
        $result = $con->query($query);
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Verify current password (plain text check as per existing system)
            if ($row['password'] !== $current_password) {
                $message = "<div class='alert alert-danger text-center'>Current password is incorrect.</div>";
            } else {
                // Update password
                $new_password_escaped = $con->real_escape_string($new_password);
                $update_query = "UPDATE user SET password = '$new_password_escaped' WHERE user_id = $user_id";
                
                if ($con->query($update_query)) {
                     $message = "<div class='alert alert-success text-center'>Password updated successfully!</div>";
                } else {
                     $message = "<div class='alert alert-danger text-center'>Error updating password.</div>";
                }
            }
        } else {
            $message = "<div class='alert alert-danger text-center'>User not found.</div>";
        }
    }
}
?>

<div class="container my-5">
    <h3 class="text-center mb-4">🔒 Change Password</h3>
    <div class="card p-4 shadow-sm mx-auto" style="max-width:500px; border-radius:15px;">
        <?php if (!empty($message)) echo $message; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-warning text-white px-4">Update Password</button>
                <a href="profile.php" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
