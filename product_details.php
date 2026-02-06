<?php
include 'layout.php';
include_once('db_connect.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h3 class='text-center text-danger mt-5'>Invalid Product Request</h3>";
    exit;
}

$product_id = $_GET['id'];

$query = "SELECT * FROM laptop WHERE laptop_id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<h3 class='text-center text-danger mt-5'>Product Not Found</h3>";
    exit;
}

$product = $result->fetch_assoc();
?>

<div class="container my-5">
    <div class="row">
        
        <!-- Product Image -->
        <div class="col-md-5">
            <img src="img/<?= htmlspecialchars($product['image_path']) ?>" class="img-fluid rounded border" style="height:400px; object-fit:contain;">
        </div>

        <!-- Product Info -->
        <div class="col-md-7">
            <h2 class="text-primary"><?= htmlspecialchars($product['laptop_name']) ?></h2>
            <p class="text-muted"><?= htmlspecialchars($product['description']) ?></p>

            <h4 class="text-success">₹<?= number_format($product['price'], 2) ?></h4>

            <div class="mt-4">
                <a href="add_to_cart.php?id=<?= $product['laptop_id'] ?>" class="btn btn-primary btn-lg">
                    <i class="bi bi-cart-plus"></i> Add To Cart
                </a>
            </div>
        </div>
        
    </div>
</div>

<?php include "footer1.php"; ?>
