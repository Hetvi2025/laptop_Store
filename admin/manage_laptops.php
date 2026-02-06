<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM laptop WHERE laptop_id='$id'");
    header("Location: manage_laptops.php?msg=Laptop+deleted+successfully");
    exit;
}

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$sql = "SELECT l.*, b.brand_name, c.category_name 
        FROM laptop l
        JOIN brand b ON l.brand_id = b.brand_id
        JOIN category c ON l.category_id = c.category_id";

if ($search != "") {
    $sql .= " WHERE l.laptop_name LIKE '%$search%' 
              OR b.brand_name LIKE '%$search%' 
              OR c.category_name LIKE '%$search%' 
              OR l.processor LIKE '%$search%' 
              OR l.price LIKE '%$search%'";
}

$sql .= " ORDER BY l.laptop_id";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Laptops</h3>
        <a href="add_laptop.php" class="btn btn-primary">+ Add Laptop</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success" id="success-alert"><?= htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <form method="get" class="mb-3" style="max-width:400px;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by any field" value="<?= htmlspecialchars($search); ?>">
            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Laptop Name</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Processor</th>
                    <th>RAM</th>
                    <th>Storage</th>
                    <th>Graphics</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['laptop_id']; ?></td>
                            <td><?= htmlspecialchars($row['laptop_name']); ?></td>
                            <td><?= htmlspecialchars($row['brand_name']); ?></td>
                            <td><?= htmlspecialchars($row['category_name']); ?></td>
                            <td><?= htmlspecialchars($row['processor']); ?></td>
                            <td><?= htmlspecialchars($row['ram']); ?></td>
                            <td><?= htmlspecialchars($row['storage']); ?></td>
                            <td><?= htmlspecialchars($row['graphics']); ?></td>
                            <td>₹<?= number_format($row['price'], 2); ?></td>
                            <td><?= $row['quantity']; ?></td>
                            <td><?= htmlspecialchars($row['description']); ?></td>
                            <td>
                                <?php
                                // ✅ Correct image path (relative to admin folder)
                                $imagePath = !empty($row['image_path']) ? $row['image_path'] : 'photo/default.png';
                                
                                // Ensure we are just using the filename if the path was stored with directory prefix
                                $imageName = basename($imagePath);
                                $finalPath = "photo/" . $imageName;
                                
                                if (!file_exists($finalPath)) {
                                    $finalPath = "photo/default.png";
                                }
                                ?>
                                <img src="<?= htmlspecialchars($finalPath); ?>" width="70" height="70" style="object-fit:cover;border-radius:5px;"
                                    onerror="this.src='photo/default.png'">
                            </td>
                            <td>
                                <a href="edit_laptop.php?id=<?= $row['laptop_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?delete=<?= $row['laptop_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this laptop?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="13">No laptops found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>