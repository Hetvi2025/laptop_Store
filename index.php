<?php
include_once('db_connect.php');
include('layout.php');

// Fetch featured laptops
$query = "SELECT l.*, b.brand_name, c.category_name 
          FROM laptop l
          JOIN brand b ON l.brand_id = b.brand_id
          JOIN category c ON l.category_id = c.category_id
          ORDER BY l.laptop_id DESC LIMIT 8";
$result = mysqli_query($con, $query);
?>
<!-- 🌟 Hero Section -->
<div class="hero-section text-center text-white d-flex align-items-center justify-content-center"
    style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
            url('img/hero-laptop.jpg') center/cover no-repeat; 
            height: 70vh;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Find Your Perfect Laptop 💻</h1>
        <p class="lead mb-4">Explore top brands, best performance, and unbeatable prices.</p>
        <a href="shop.php" class="btn btn-primary btn-lg me-2">Shop Now</a>
        <a href="about.php" class="btn btn-outline-light btn-lg">Learn More</a>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-4">💻 Featured Laptops</h2>

    <div class="row g-4">
        <?php
        if ($result && mysqli_num_rows($result) > 0):
            while ($laptop = mysqli_fetch_assoc($result)):

                $imageFile = basename($laptop['image_path']);
                $imagePath = '';

                if (file_exists("img/" . $imageFile)) {
                    $imagePath = "img/" . $imageFile;
                } elseif (file_exists("admin/photo/" . $imageFile)) {
                    $imagePath = "admin/photo/" . $imageFile;
                } else {
                    $imagePath = "img/default.png";
                }
        ?>
                <div class="col-md-3">
                    <div class="card shadow-sm h-100">
                        <img src="<?php echo $imagePath; ?>"
                            class="card-img-top"
                            alt="<?php echo htmlspecialchars($laptop['laptop_name']); ?>"
                            style="height:220px; object-fit:contain;">
                        <div class="card-body text-center">
                            <h5 class="fw-bold mb-1">
                                <?php echo htmlspecialchars($laptop['laptop_name']); ?>
                            </h5>
                            <p class="text-muted small mb-1">
                                <?php echo htmlspecialchars($laptop['brand_name']); ?> |
                                <?php echo htmlspecialchars($laptop['category_name']); ?>
                            </p>
                            <p class="fw-semibold text-primary">
                                ₹<?php echo number_format($laptop['price'], 2); ?>
                            </p>
                            <a href="laptop_detail.php?id=<?php echo $laptop['laptop_id']; ?>"
                                class="btn btn-outline-primary btn-sm w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
        <?php
            endwhile;
        else:
            echo "<p class='text-center text-muted'>No laptops found.</p>";
        endif;
        ?>
    </div>
</div>

<!-- ⭐ Popular Brands (Clickable) -->
<div class="container my-5">
    <h2 class="text-center mb-4">🏷️ Popular Brands</h2>

    <div class="row text-center g-4">
        <?php
        $brandRes = mysqli_query($con, "SELECT * FROM brand ORDER BY brand_name ASC LIMIT 6");
        while ($brand = mysqli_fetch_assoc($brandRes)):
        ?>
            <div class="col-md-2">
                <a href="shop.php?brand=<?php echo urlencode($brand['brand_name']); ?>"
                    style="text-decoration:none;">
                    <div class="card border-0 shadow-sm p-3">
                        <h6 class="fw-bold text-primary mb-0">
                            <?php echo htmlspecialchars($brand['brand_name']); ?>
                        </h6>
                    </div>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php if (isset($_GET['msg'])): ?>
    <div style="margin:10px; padding:10px; border-radius:5px;
                background:#cce5ff; width:fit-content;">
        <?php
        if ($_GET['msg'] == "success") echo "Subscribed Successfully!";
        if ($_GET['msg'] == "exists") echo "This email is already subscribed.";
        if ($_GET['msg'] == "invalid_email") echo "Please enter a valid email.";
        if ($_GET['msg'] == "failed") echo "Subscription failed. Try again.";
        ?>
    </div>
<?php endif; ?>

<?php include('footer1.php'); ?>