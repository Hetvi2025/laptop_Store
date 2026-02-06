<?php
include 'layout.php';
include_once('db_connect.php');

// Function to fetch a random image from a folder
function getRandomImage($folderPath) {
    $files = glob($folderPath . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);
    return $files ? $files[array_rand($files)] : "img/default.jpg"; // fallback image
}

// Fetch random images for each offer card
$random1 = getRandomImage("admin/photo/");
$random2 = getRandomImage("admin/photo/");
$random3 = getRandomImage("admin/photo/");
?>

<div class="container my-5">
    <h2 class="text-center text-primary mb-4">
        <i class="bi bi-tags"></i> Exclusive Offers & Discounts
    </h2>

    <div class="row g-4">

        <!-- Offer 1 -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 offer-card">
                <img src="<?= $random1 ?>" class="card-img-top" style="height:230px; object-fit:cover;">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">Festive Season Offer 🎉</h5>
                    <p class="card-text text-muted">
                        Get up to <strong>30% off</strong> on selected HP and Lenovo laptops.
                    </p>
                    <a href="product_details.php?offer=festive" class="btn btn-primary btn-sm">Shop Now</a>
                </div>
            </div>
        </div>

        <!-- Offer 2 -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 offer-card">
                <img src="<?= $random2 ?>" class="card-img-top" style="height:230px; object-fit:cover;">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">Student Special 🎓</h5>
                    <p class="card-text text-muted">
                        Flat <strong>₹5,000 off</strong> on laptops for students!
                    </p>
                    <a href="product_details.php?offer=student" class="btn btn-primary btn-sm">Explore</a>
                </div>
            </div>
        </div>

        <!-- Offer 3 -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 offer-card">
                <img src="<?= $random3 ?>" class="card-img-top" style="height:230px; object-fit:cover;">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">Weekend Flash Sale ⚡</h5>
                    <p class="card-text text-muted">
                        Extra <strong>10% off</strong> on all Dell laptops this weekend!
                    </p>
                    <a href="product_details.php?offer=flash" class="btn btn-primary btn-sm">Grab Now</a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'footer1.php'; ?>

<style>
.offer-card {
    transition: 0.3s;
}

.offer-card:hover {
    transform: scale(1.05);
    box-shadow: 0px 6px 18px rgba(0,0,0,0.2);
}
</style>
