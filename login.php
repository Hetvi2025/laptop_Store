<?php
session_start();
include_once('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate inputs (server side)
    if (empty($email) || empty($password)) {
        $error = "❌ Please enter both email and password.";
    } else {
        // Check user in database
        $query = "SELECT * FROM user WHERE email='$email' AND password='$password'";
        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['user_name'] = $row['user_name'];
            $_SESSION['user_id'] = $row['user_id'];
            header("Location: index.php");
            exit;
        } else {
            $error = "❌ Invalid email or password!";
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
        max-width: 500px;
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
        <div class="card-header">User Login</div>
        <div class="card-body bg-light text-dark">

            <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <?php if (isset($_GET['success'])) echo "<div class='alert alert-success'>✅ Registration successful! Please log in.</div>"; ?>

            <form method="POST" id="loginForm">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4">Login</button>
                </div>

                <div class="text-center mt-3">
                    <a href="register.php">Don’t have an account? Register</a>
                </div>

                <p class="text-center mt-3">
                    <a href="forgot_password.php">Forgot your password?</a>
                </p>
            </form>

        </div>
    </div>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- jQuery Validation Plugin -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function() {

            $("#loginForm").validate({
                rules: {
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true,
                        minlength: 4
                    }
                },

                messages: {
                    email: {
                        required: "Please enter your email address",
                        email: "Please enter a valid email (example@mail.com)"
                    },
                    password: {
                        required: "Please enter your password",
                        minlength: "Password must be at least 4 characters long"
                    }
                },

                errorClass: "text-danger",
                errorElement: "small",

                highlight: function(element) {
                    $(element).addClass("is-invalid");
                },

                unhighlight: function(element) {
                    $(element).removeClass("is-invalid");
                }
            });

        });
    </script>

    <?php include('footer.php'); ?>