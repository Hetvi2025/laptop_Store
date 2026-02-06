<?php include('layout.php'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | LaptopStore</title>
  

    <style>
        body {
            background-color: #f8f9fa;
            color: #1b263b;
            font-family: 'Poppins', sans-serif;
        }

        .about-section {
            padding: 80px 0;
        }

        .about-content h2 {
            font-weight: 700;
            color: #0d1b2a;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .about-content p {
            color: #495057;
            line-height: 1.8;
            font-size: 1.1rem;
        }

        .about-img {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 180, 216, 0.3);
        }

        .mission-box {
            background-color: #e8f7fc;
            padding: 40px;
            border-radius: 12px;
            margin-top: 50px;
        }

        .mission-box h4 {
            color: #0d1b2a;
            font-weight: 600;
        }

        .mission-box p {
            color: #495057;
            line-height: 1.8;
        }
    </style>
</head>

<body>
    <section class="about-section container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="img/about_laptop.jpg" alt="About LaptopStore" class="about-img">
            </div>
            <div class="col-md-6 about-content">
                <h2>Welcome to LaptopStore</h2>
                <p>
                    At <strong>LaptopStore</strong>, we believe technology should make life easier, smarter, and more exciting.
                    Founded with a passion for innovation, we specialize in offering high-quality laptops, accessories, and support
                    for students, professionals, and gamers alike.
                </p>
                <p>
                    Our mission is to connect people with the right technology — ensuring value, quality, and customer satisfaction.
                    Whether you're buying your first laptop or upgrading to the latest model, we’re here to help.
                </p>
            </div>
        </div>

        <div class="mission-box mt-5">
            <h4>Our Vision</h4>
            <p>
                To become India’s most trusted online laptop destination by providing genuine products, transparent pricing,
                and exceptional service.
            </p>
            <h4 class="mt-4">Our Mission</h4>
            <p>
                Deliver cutting-edge technology with unbeatable value — and build a tech community that inspires innovation and learning.
            </p>
        </div>
    </section>

    <?php include('footer1.php'); ?>
</body>

</html>