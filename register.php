<?php
session_start();
include_once('db_connect.php');

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $captcha = $_POST['g-recaptcha-response'];

    // ---------- SERVER SIDE VALIDATIONS ----------

    // Mobile validation
    if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
        $error = "❌ Please enter a valid mobile number.";
    }
    // Password match
    elseif ($password !== $confirm_password) {
        $error = "❌ Password and Confirm Password do not match.";
    }
    // reCAPTCHA empty
    elseif (empty($captcha)) {
        $error = "❌ Please verify you are not a robot.";
    } else {
        // Google reCAPTCHA verification
        $secretKey = "6Ldlvh0sAAAAAO67xhwY-IWs6soj4fPCSjxoC9Go";
        $response = file_get_contents(
            "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$captcha"
        );
        $responseKeys = json_decode($response, true);

        if (!$responseKeys["success"]) {
            $error = "❌ reCAPTCHA verification failed! Try again.";
        }
    }

    // STOP if any error
    if (empty($error)) {

        // ---------- CHECK EMAIL EXIST ----------
        $check_email = $con->prepare("SELECT email FROM user WHERE email=?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $check_email->store_result();

        if ($check_email->num_rows > 0) {
            $error = "❌ This email is already registered!";
        } else {

            // ---------- INSERT USER ----------
            $stmt = $con->prepare(
                "INSERT INTO user (user_name, email, password, phone, address) 
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssss", $username, $email, $password, $phone, $address);

            if ($stmt->execute()) {
                header("Location: login.php?success=1");
                exit;
            } else {
                $error = "❌ Registration failed. Please try again.";
            }
        }
    }
}
?>

<?php include('layout.php'); ?>
<style>
    body {
        background-color: #1b263b;
        color: #fff;
    }

    .card {
        max-width: 600px;
        margin: 80px auto;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 180, 216, 0.3);
    }

    .card-header {
        background-color: #0d1b2a;
        color: #00b4d8;
        font-size: 1.6rem;
        font-weight: 600;
        text-align: center;
    }

    .btn-primary {
        background-color: #00b4d8;
        border: none;
    }

    .btn-primary:hover {
        background-color: #0096c7;
    }

    small.text-danger {
        font-size: 14px;
    }
</style>

    <div class="card">
        <div class="card-header">User Registration</div>
        <div class="card-body bg-light text-dark rounded-bottom">

            <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="POST" id="registerForm">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="username">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password">
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" name="confirm_password">
                </div>

                <div class="mb-3">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" class="form-control" name="phone" maxlength="10">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" name="address" rows="2"></textarea>
                </div>

                <div class="g-recaptcha mb-3" data-sitekey="6Ldlvh0sAAAAAE2kbCi0epEWzjYtMgblSFRxrbwP"></div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4">Register</button>
                </div>

                <div class="text-center mt-3">
                    <a href="login.php">Already registered? Login here</a>
                </div>

            </form>
        </div>
    </div>

    <!-- reCAPTCHA Script -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- jQuery Validation -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function() {

            $("#registerForm").validate({
                rules: {
                    username: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true,
                        minlength: 6
                    },
                    confirm_password: {
                        required: true,
                        minlength: 6,
                        equalTo: "input[name='password']"
                    },
                    phone: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10,
                        pattern: /^[6-9]\d{9}$/
                    },
                    address: {
                        required: true
                    }
                },

                messages: {
                    username: "Please enter your full name",
                    email: {
                        required: "Please enter your email",
                        email: "Enter a valid email format"
                    },
                    password: {
                        required: "Please enter your password",
                        minlength: "Password must be at least 6 characters"
                    },
                    confirm_password: {
                        required: "Please confirm your password",
                        equalTo: "Passwords do not match"
                    },
                    phone: {
                        required: "Please enter your mobile number",
                        minlength: "Mobile number must be 10 digits",
                        pattern: "Mobile must start with 6, 7, 8, or 9"
                    },
                    address: "Please enter your address"
                },

                errorClass: "text-danger",
                errorElement: "small",
            });

        });
    </script>
    <?php include('footer.php'); ?>