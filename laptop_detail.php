<?php
session_start();
include 'layout.php';
include_once('db_connect.php');

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p class='text-center text-danger mt-5'>Invalid laptop ID.</p>";
    include 'footer1.php';
    exit;
}

$laptop_id = (int)$_GET['id'];

// Fetch laptop data
$query = "
    SELECT l.*, b.brand_name, c.category_name
    FROM laptop l
    JOIN brand b ON l.brand_id = b.brand_id
    JOIN category c ON l.category_id = c.category_id
    WHERE l.laptop_id = ?
";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $laptop_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p class='text-center text-danger mt-5'>Laptop not found.</p>";
    include 'footer1.php';
    exit;
}

$laptop = $result->fetch_assoc();


// ----------------------------
// ⭐ AVERAGE RATING 
// ----------------------------
$avg_stmt = $con->prepare("SELECT AVG(rating) AS avg_rating, COUNT(*) AS total_reviews FROM review WHERE laptop_id = ?");
$avg_stmt->bind_param("i", $laptop_id);
$avg_stmt->execute();
$avg_data = $avg_stmt->get_result()->fetch_assoc();

$avg_rating = round($avg_data['avg_rating'], 1);
$total_reviews = $avg_data['total_reviews'];
?>

<!-- PAGE UI START -->
<div class="container my-5">
    <div class="row g-5 align-items-center">

        <!-- Image -->
        <div class="col-md-6 text-center">
            <div class="card shadow-sm p-3">
                <img src="admin/<?php echo $laptop['image_path']; ?>"
                     class="img-fluid rounded" style="max-height:400px; object-fit:contain;">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-6">

            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="fw-bold text-primary mb-0"><?php echo $laptop['laptop_name']; ?></h2>

                <!-- Wishlist -->
                <form action="add_to_wishlist.php" method="POST">
                    <input type="hidden" name="laptop_id" value="<?php echo $laptop['laptop_id']; ?>">
                    <button class="btn border-0 bg-transparent"><i class="bi bi-heart fs-3 text-danger"></i></button>
                </form>
            </div>

            <p><strong>Brand:</strong> <?php echo $laptop['brand_name']; ?></p>
            <p><strong>Category:</strong> <?php echo $laptop['category_name']; ?></p>

            <h3 class="text-success fw-bold">
                Price: ₹<?php echo number_format($laptop['price'],2); ?>
            </h3>

            <!-- Specifications -->
            <ul class="list-group mt-4 mb-4 shadow-sm">
                <li class="list-group-item"><strong>Processor:</strong> <?php echo $laptop['processor']; ?></li>
                <li class="list-group-item"><strong>RAM:</strong> <?php echo $laptop['ram']; ?></li>
                <li class="list-group-item"><strong>Storage:</strong> <?php echo $laptop['storage']; ?></li>
                <li class="list-group-item"><strong>Graphics:</strong> <?php echo $laptop['graphics']; ?></li>
                <li class="list-group-item"><strong>Stock:</strong>
                    <?php if ($laptop['quantity'] > 0): ?>
                        <span class="badge bg-success"><?php echo $laptop['quantity']; ?></span>
                    <?php else: ?>
                        <span class="badge bg-danger">Out of Stock</span>
                    <?php endif; ?>
                </li>
            </ul>

            <!-- Description -->
            <?php if (!empty($laptop['description'])): ?>
                <div class="mb-4">
                    <h5>Description</h5>
                    <p><?php echo nl2br($laptop['description']); ?></p>
                </div>
            <?php endif; ?>

            <!-- Add to Cart -->
            <?php if ($laptop['quantity'] > 0): ?>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="laptop_id" value="<?php echo $laptop['laptop_id']; ?>">
                    <input type="hidden" name="final_price" value="<?php echo $laptop['price']; ?>">
                    
                    <div class="d-flex" style="max-width:150px;">
                        <label class="me-2">Qty:</label>
                        <input type="number" name="quantity" min="1" max="<?php echo $laptop['quantity']; ?>"
                               value="1" class="form-control text-center">
                    </div>

                    <button class="btn btn-lg btn-primary mt-3">
                        <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <p class="text-danger fw-bold">Out of Stock</p>
            <?php endif; ?>


            <!-- ⭐ Rating Display -->
            <?php if ($total_reviews > 0): ?>
                <div class="d-flex align-items-center mt-3">
                    <div class="text-warning me-2">
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            echo "<i class='bi ".($i <= round($avg_rating) ? "bi-star-fill" : "bi-star")."'></i>";
                        }
                        ?>
                    </div>
                    <small class="text-muted">(<?php echo $avg_rating; ?>/5 from <?php echo $total_reviews; ?> reviews)</small>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<hr>

<!-- ⭐ CUSTOMER REVIEWS SECTION -->
<div class="container my-5">
    <h4 class="text-primary"><i class="bi bi-star-half"></i> Customer Reviews</h4>

    <!-- Review Form -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="submit_review.php" method="POST">
                    <input type="hidden" name="laptop_id" value="<?php echo $laptop_id; ?>">

                    <label>Rating:</label>
                    <select name="rating" class="form-select mb-3" required>
                        <option value="">Select rating</option>
                        <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                        <option value="4">⭐⭐⭐⭐ Good</option>
                        <option value="3">⭐⭐⭐ Average</option>
                        <option value="2">⭐⭐ Poor</option>
                        <option value="1">⭐ Very Poor</option>
                    </select>

                    <label>Your Review:</label>
                    <textarea name="review_text" class="form-control mb-3" required></textarea>

                    <button class="btn btn-primary"><i class="bi bi-send"></i> Submit Review</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <p>Please <a href="login.php">login</a> to write a review.</p>
    <?php endif; ?>

    <!-- Display Reviews -->
    <?php
    $review_query = "
        SELECT r.*, u.user_name 
        FROM review r
        JOIN user u ON r.user_id = u.user_id
        WHERE r.laptop_id = ?
        ORDER BY r.review_date DESC
    ";
    $stmt = $con->prepare($review_query);
    $stmt->bind_param("i", $laptop_id);
    $stmt->execute();
    $reviews = $stmt->get_result();

    if ($reviews->num_rows > 0):
        while ($rev = $reviews->fetch_assoc()):
    ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between">
                        <h6 class="fw-bold"><?php echo $rev['user_name']; ?></h6>
                        <small class="text-muted"><?php echo $rev['review_date']; ?></small>
                    </div>

                    <div class="text-warning mb-2">
                        <?php
                        for ($i=1; $i<=5; $i++) {
                            echo "<i class='bi ".($i <= $rev['rating'] ? "bi-star-fill" : "bi-star")."'></i>";
                        }
                        ?>
                    </div>

                    <p><?php echo $rev['review_text']; ?></p>

                </div>
            </div>
    <?php
        endwhile;
    else:
        echo "<p class='text-muted'>No reviews yet.</p>";
    endif;
    ?>
</div>

<?php include 'footer1.php'; ?>
