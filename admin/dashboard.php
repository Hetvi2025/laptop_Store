<?php
require 'auth_check.php';  // 🔐 login required
require 'db.php';
include 'header.php';
include 'sidebar.php';

// Fetch counts safely
function getCount($conn, $table)
{
    $query = "SELECT COUNT(*) AS total FROM `$table`";
    $result = $conn->query($query);
    return $result ? ($result->fetch_assoc()['total'] ?? 0) : 0;
}

// Get all counts
$laptops    = getCount($conn, 'laptop');
$users      = getCount($conn, 'user');
$orders     = getCount($conn, 'orders');
$brands     = getCount($conn, 'brand');
$categories = getCount($conn, 'category');
$coupons    = getCount($conn, 'coupon');
$reviews    = getCount($conn, 'review');
?>
<div class="container mt-4">
    <h3 class="mb-4 fw-bold text-secondary">Dashboard Overview</h3>
    <div class="row g-4">

        <!-- Laptops -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center shadow-sm border-0 rounded-3">
                <div class="card-body bg-primary text-white rounded-3">
                    <i class="bi bi-laptop fs-1 mb-2"></i>
                    <h5>Laptops</h5>
                    <p class="fs-4 fw-bold mb-0"><?= $laptops ?></p>
                </div>
            </div>
        </div>

        <!-- Users -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center shadow-sm border-0 rounded-3">
                <div class="card-body bg-success text-white rounded-3">
                    <i class="bi bi-people fs-1 mb-2"></i>
                    <h5>Users</h5>
                    <p class="fs-4 fw-bold mb-0"><?= $users ?></p>
                </div>
            </div>
        </div>

        <!-- Orders -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center shadow-sm border-0 rounded-3">
                <div class="card-body bg-warning text-dark rounded-3">
                    <i class="bi bi-cart4 fs-1 mb-2"></i>
                    <h5>Orders</h5>
                    <p class="fs-4 fw-bold mb-0"><?= $orders ?></p>
                </div>
            </div>
        </div>

        <!-- Brands -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center shadow-sm border-0 rounded-3">
                <div class="card-body bg-info text-white rounded-3">
                    <i class="bi bi-tag fs-1 mb-2"></i>
                    <h5>Brands</h5>
                    <p class="fs-4 fw-bold mb-0"><?= $brands ?></p>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center shadow-sm border-0 rounded-3">
                <div class="card-body bg-danger text-white rounded-3">
                    <i class="bi bi-list-task fs-1 mb-2"></i>
                    <h5>Categories</h5>
                    <p class="fs-4 fw-bold mb-0"><?= $categories ?></p>
                </div>
            </div>
        </div>

        <!-- Coupons -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center shadow-sm border-0 rounded-3">
                <div class="card-body bg-secondary text-white rounded-3">
                    <i class="bi bi-percent fs-1 mb-2"></i>
                    <h5>Coupons</h5>
                    <p class="fs-4 fw-bold mb-0"><?= $coupons ?></p>
                </div>
            </div>
        </div>

        <!-- Reviews -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center shadow-sm border-0 rounded-3">
                <div class="card-body bg-dark text-white rounded-3">
                    <i class="bi bi-chat-left-text fs-1 mb-2"></i>
                    <h5>Reviews</h5>
                    <p class="fs-4 fw-bold mb-0"><?= $reviews ?></p>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>