<?php
include 'layout.php';
include_once('db_connect.php');

// --- Get Filter Inputs ---
$search    = $_GET['search'] ?? '';
$brandName = $_GET['brand'] ?? '';   // from index page → brand name
$category  = $_GET['category'] ?? '';

// --- Base SQL ---
$query = "
    SELECT l.*, b.brand_name, c.category_name
    FROM laptop l
    JOIN brand b ON l.brand_id = b.brand_id
    JOIN category c ON l.category_id = c.category_id
    WHERE 1=1
";

// --- Search Filter ---
if (!empty($search)) {
    $search = mysqli_real_escape_string($con, $search);
    $query .= " 
        AND (
            LOWER(l.laptop_name) LIKE LOWER('%$search%') OR
            LOWER(l.processor) LIKE LOWER('%$search%') OR
            LOWER(b.brand_name) LIKE LOWER('%$search%') OR
            LOWER(c.category_name) LIKE LOWER('%$search%')
        )
    ";
}

// --- Brand Filter (from brand click OR dropdown) ---
if (!empty($brandName)) {

    // If coming from dropdown, brandName is ID (convert to name)
    if (is_numeric($brandName)) {
        $brandID = mysqli_real_escape_string($con, $brandName);
        $bn = mysqli_fetch_assoc(mysqli_query(
            $con,
            "SELECT brand_name FROM brand WHERE brand_id='$brandID'"
        ));
        $brandName = $bn['brand_name'] ?? '';
    }

    $brandName = mysqli_real_escape_string($con, $brandName);
    $query .= " AND LOWER(b.brand_name) = LOWER('$brandName') ";
}

// --- Category Filter ---
if (!empty($category)) {
    $category = mysqli_real_escape_string($con, $category);
    $query .= " AND c.category_id = '$category' ";
}

$query .= " ORDER BY l.laptop_id DESC";
$result = mysqli_query($con, $query);

// Dropdown data
$brands = mysqli_query($con, "SELECT * FROM brand ORDER BY brand_name ASC");
$categories = mysqli_query($con, "SELECT * FROM category ORDER BY category_name ASC");
?>

<div class="container my-5">
    <h2 class="text-center mb-4">💻 Browse Laptops</h2>

    <!-- 🔍 Filter Section -->
    <form method="GET" class="row g-3 mb-4 justify-content-center">

        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="Search..."
                value="<?php echo htmlspecialchars($search); ?>">
        </div>

        <div class="col-md-3">
            <select name="brand" class="form-select">
                <option value="">All Brands</option>
                <?php while ($b = mysqli_fetch_assoc($brands)) { ?>
                    <option value="<?= $b['brand_name']; ?>"
                        <?= (strtolower($brandName) == strtolower($b['brand_name'])) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($b['brand_name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
                    <option value="<?= $c['category_id']; ?>"
                        <?= ($category == $c['category_id']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($c['category_name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <!-- 🖼 Laptop Cards -->
    <div class="row g-4">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($laptop = mysqli_fetch_assoc($result)): ?>

                <?php
                // Image handling
                $imageFile = basename($laptop['image_path']);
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
                        <img src="<?= $imagePath; ?>" class="card-img-top"
                            alt="<?= htmlspecialchars($laptop['laptop_name']); ?>"
                            style="height:220px; object-fit:contain;">

                        <div class="card-body text-center">
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($laptop['laptop_name']); ?></h5>
                            <p class="text-muted small mb-1">
                                <?= htmlspecialchars($laptop['brand_name']); ?> |
                                <?= htmlspecialchars($laptop['category_name']); ?>
                            </p>
                            <p class="fw-semibold text-primary">
                                ₹<?= number_format($laptop['price'], 2); ?>
                            </p>
                            <a href="laptop_detail.php?id=<?= $laptop['laptop_id']; ?>"
                                class="btn btn-outline-primary btn-sm w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">No laptops found matching your filters.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer1.php'; ?>