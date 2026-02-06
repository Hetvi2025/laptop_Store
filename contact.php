<?php
include('db_connect.php');
include('layout.php');

$msg = "";
$msg_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $subject = mysqli_real_escape_string($con, $_POST['subject']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
        if (mysqli_query($con, $sql)) {
            $msg = "✅ Your message has been sent successfully! We will get back to you soon.";
            $msg_type = "success";
        } else {
            $msg = "❌ Error: Could not send message. Please try again later.";
            $msg_type = "danger";
        }
    } else {
        $msg = "⚠️ Please fill in all fields.";
        $msg_type = "warning";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | LaptopStore</title>

    <style>
        body {
            background-color: #f8f9fa;
            color: #1b263b;
            font-family: 'Poppins', sans-serif;
        }

        .contact-section {
            padding: 80px 0;
        }

        .contact-section h2 {
            font-weight: 700;
            color: #0d1b2a;
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .contact-section p {
            text-align: center;
            color: #495057;
            margin-bottom: 50px;
        }

        .contact-form {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 180, 216, 0.2);
        }

        .form-control:focus {
            border-color: #00b4d8;
            box-shadow: 0 0 5px rgba(0, 180, 216, 0.3);
        }

        .btn-primary {
            background-color: #00b4d8;
            border: none;
            transition: 0.3s;
            border-radius: 25px;
            padding: 10px 25px;
        }

        .btn-primary:hover {
            background-color: #0096c7;
        }

        .contact-info {
            background-color: #e8f7fc;
            padding: 40px;
            border-radius: 12px;
            height: 100%;
        }

        .contact-info h5 {
            color: #0d1b2a;
            font-weight: 600;
        }

        .contact-info p {
            color: #495057;
            margin-bottom: 10px;
        }

        .map-container {
            margin-top: 50px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <section class="contact-section container">
        <h2>Get in Touch</h2>
        <p>We’d love to hear from you! Whether you have a question about products, pricing, or anything else — our team is ready to help.</p>

        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-md-4">
                <div class="contact-info">
                    <h5><i class="bi bi-geo-alt-fill text-primary"></i> Address</h5>
                    <p>123 Tech Street, Ahmedabad, India</p>

                    <h5><i class="bi bi-envelope-fill text-primary"></i> Email</h5>
                    <p>support@laptopstore.com</p>

                    <h5><i class="bi bi-telephone-fill text-primary"></i> Phone</h5>
                    <p>+91 98765 43210</p>

                    <h5><i class="bi bi-clock-fill text-primary"></i> Working Hours</h5>
                    <p>Mon - Sat: 9:00 AM - 7:00 PM</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-md-8">
                <div class="contact-form">
                    <?php if (!empty($msg)): ?>
                        <div class="alert alert-<?= $msg_type ?> text-center"><?= $msg ?></div>
                    <?php endif; ?>

                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control" name="subject" placeholder="Subject" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" name="message" rows="5" placeholder="Write your message..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>


    </section>

    <?php include('footer1.php'); ?>
</body>

</html>