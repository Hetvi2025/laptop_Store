<?php
session_start();

// ❗ IMPORTANT: Do NOT include layout.php before header() redirects
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $otp_entered = $_POST['otp'];
    $otp_sent = $_SESSION['otp'] ?? null;
    $otp_time = $_SESSION['otp_time'] ?? 0;

    // Check expiry (5 minutes)
    if (time() - $otp_time > 300) {
        $message = "<div class='alert alert-danger text-center'>OTP expired. Please request a new one.</div>";
        unset($_SESSION['otp']);
    }
    elseif ($otp_entered == $otp_sent) {
        // ⭐ Redirect to update password page
        header("Location: update_password.php");
        exit();
    }
    else {
        $message = "<div class='alert alert-danger text-center'>Invalid OTP. Try again.</div>";
    }
}

// Now load layout (safe)
include 'layout.php';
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

    footer {
        position: relative;
        bottom: 0;
        width: 100%;
        background: #f8f9fa;
        padding: 15px 0;
        text-align: center;
        color: #333;
        border-top: 1px solid #ddd;
    }
</style>

<div class="main-container">
    <div class="form-card">
        <h3 class="text-center mb-4">📧 Verify OTP</h3>

        <?= $message ?>

        <form method="POST">
            <div class="mb-3">
                <label>Enter OTP</label>
                <input type="text" name="otp" class="form-control" placeholder="6-digit code" required>
            </div>

            <button type="submit" class="btn btn-custom w-100">Verify OTP</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
