<?php
require 'db.php';
session_start();

$message = "";
$redirect = false; // Flag for redirect

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $new_pass = trim($_POST['new_password']);
    $confirm = trim($_POST['confirm_password']);

    $check = $conn->prepare("SELECT * FROM admin WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows === 1) {
        if ($new_pass === $confirm) {
            $update = $conn->prepare("UPDATE admin SET password=? WHERE email=?");
            $update->bind_param("ss", $new_pass, $email);
            if ($update->execute()) {
                // ✅ Destroy any active session
                session_unset();
                session_destroy();

                $message = "<div class='alert alert-success text-center'>
                                Password reset successfully! Redirecting to login page...
                            </div>";
                $redirect = true;
            } else {
                $message = "<div class='alert alert-danger text-center'>Error updating password.</div>";
            }
        } else {
            $message = "<div class='alert alert-warning text-center'>Passwords do not match.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger text-center'>Email not found.</div>";
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <?php if ($redirect): ?>
        <!-- Redirect to login.php after 3 seconds -->
        <meta http-equiv="refresh" content="3;url=login.php">
    <?php endif; ?>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h4 class="text-center mb-3">Forgot Password</h4>
                        <?= $message; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Enter Your Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Reset Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>

</html>