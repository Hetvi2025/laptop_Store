<?php
session_start();
include 'db_connect.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];

    // Check email exists
    $query = "SELECT * FROM user WHERE email='$email'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {

        // Generate OTP
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['reset_email'] = $email;
        $_SESSION['otp_time'] = time(); // expiry

        // Send OTP using PHPMailer
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'laptopstore3210@gmail.com';   // your Gmail
            $mail->Password = 'doufigvyocihqrgg';            // app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('laptopstore3210@gmail.com', 'Laptop Store');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset OTP';
            $mail->Body = "<p>Your OTP code is <b>$otp</b>. It expires in 5 minutes.</p>";

            $mail->send();

            // ⭐ REDIRECT to OTP verification page
            header("Location: verify_otp.php");
            exit();

        } catch (Exception $e) {
            $message = "<div class='alert alert-danger text-center'>Error sending email. {$mail->ErrorInfo}</div>";
        }

    } else {
        $message = "<div class='alert alert-danger text-center'>Email not found.</div>";
    }
}

include 'layout.php';
?>

<style>
    body,
    html {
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
        max-width: 420px;
        width: 100%;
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
        <h3 class="text-center mb-4">🔐 Forgot Password</h3>
        <?= $message ?>
        <form method="POST">
            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your registered email" required>
            </div>
            <button type="submit" class="btn btn-custom w-100">Send OTP</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
