<?php
session_start();
include 'db_connect.php';
include 'layout.php';

$message = '';
$email = $_SESSION['reset_email'] ?? null;

if (!$email) {
    header("Location: forgot_password.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];   // plain password (NOT hashed)

    // Store plain password
    $query = "UPDATE user SET password='$password' WHERE email='$email'";
    
    if (mysqli_query($con, $query)) {
        $message = "<div class='alert alert-success text-center'>
                        Password updated successfully! 
                        <a href='login.php'>Login now</a>.
                    </div>";
        unset($_SESSION['otp']);
        unset($_SESSION['reset_email']);
    } else {
        $message = "<div class='alert alert-danger text-center'>Error updating password.</div>";
    }
}
?>
<style>
    body, html {
        height: 100%;
        margin: 0;
    }
    .main-container {
        min-height: 80vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .form-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        padding: 30px;
        width: 100%;
        max-width: 420px;
    }
    .btn-custom {
        background-color: #007bff;
        color: #fff;
        border-radius: 30px;
        transition: 0.3s;
    }
    .btn-custom:hover {
        background-color: #0056b3;
    }
</style>

<div class="main-container">
    <div class="form-card">
        <h3 class="text-center mb-4">🔑 Update Password</h3>
        <?= $message ?>
        <form method="POST">
            <div class="mb-3">
                <label>New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter new password" required>
            </div>
            <button type="submit" class="btn btn-custom w-100">Update Password</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
