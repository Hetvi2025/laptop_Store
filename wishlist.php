<?php
session_start();
include_once('db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Handle remove action BEFORE any output
if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $wishlist_id = (int)$_GET['remove'];
    $delete = $con->prepare("DELETE FROM wishlist WHERE wishlist_id=? AND user_id=?");
    $delete->bind_param("ii", $wishlist_id, $user_id);
    $delete->execute();

    // Set flash message
    $_SESSION['wishlist_message'] = "Item removed from your wishlist successfully!";
    header("Location: wishlist.php"); // Redirect
    exit;
}

// Now include layout
include 'layout.php';

// ✅ Fetch wishlist items after layout
$query = "
    SELECT w.wishlist_id, l.laptop_id, l.laptop_name, l.price, l.image_path, b.brand_name
    FROM wishlist w
    JOIN laptop l ON w.laptop_id = l.laptop_id
    JOIN brand b ON l.brand_id = b.brand_id
    WHERE w.user_id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container my-5">
    <h2 class="mb-4 text-danger d-flex align-items-center">
        <i class="bi bi-heart me-2"></i> My Wishlist
    </h2>

    <!-- ✅ Display message box if set -->
    <?php if (isset($_SESSION['wishlist_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['wishlist_message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['wishlist_message']); ?>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <div class="row g-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <img src="admin/<?= htmlspecialchars($row['image_path']); ?>"
                             class="card-img-top"
                             style="height:250px; object-fit:contain;">

                        <div class="card-body text-center">
                            <h5 class="card-title text-primary mb-1">
                                <?= htmlspecialchars($row['laptop_name']); ?>
                            </h5>
                            <p class="text-muted mb-2">
                                <?= htmlspecialchars($row['brand_name']); ?>
                            </p>
                            <p class="fw-bold text-success mb-3">
                                ₹<?= number_format($row['price'], 2); ?>
                            </p>

                            <!-- 👁️ View Product -->
                            <a href="laptop_detail.php?id=<?= $row['laptop_id']; ?>"
                               class="btn btn-outline-primary btn-sm me-2">
                                <i class="bi bi-eye"></i>
                            </a>

                            <!-- 🛒 Add to Cart -->
                            <form action="add_to_cart.php" method="POST" class="d-inline">
                                <input type="hidden" name="laptop_id" value="<?= $row['laptop_id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm me-2">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </form>

                            <!-- ❌ Remove Item -->
                            <a href="wishlist.php?remove=<?= $row['wishlist_id']; ?>"
                               class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-center text-muted mt-5">Your wishlist is empty.</p>
        <div class="text-center mt-3">
            <a href="shop.php" class="btn btn-primary">Go Shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer1.php'; ?>
