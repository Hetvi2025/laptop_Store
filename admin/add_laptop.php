<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$brands = mysqli_query($conn, "SELECT * FROM brand ORDER BY brand_name");
$categories = mysqli_query($conn, "SELECT * FROM category ORDER BY category_name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = $_POST['brand_id'];
    $category = $_POST['category_id'];
    $name = trim($_POST['laptop_name']);
    $processor = trim($_POST['processor']);
    $ram = trim($_POST['ram']);
    $storage = trim($_POST['storage']);
    $graphics = trim($_POST['graphics']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = trim($_POST['description']);

    // ✅ Upload image and copy to user folder
    $path = "";
    if (!empty($_FILES['image']['name'])) {
        $img_name = uniqid() . "_" . basename($_FILES['image']['name']);
        $path = "photo/" . $img_name; // stored relative to admin folder
        $admin_path = __DIR__ . "/photo/" . $img_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $admin_path);
    }

    $sql = "INSERT INTO laptop 
            (brand_id, category_id, laptop_name, processor, ram, storage, graphics, price, quantity, description, image_path)
            VALUES 
            ('$brand', '$category', '$name', '$processor', '$ram', '$storage', '$graphics', '$price', '$quantity', '$description', '$path')";

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_laptops.php?msg=Laptop+added+successfully");
        exit;
    } else {
        $error = "Error adding laptop.";
    }
}
?>

<div class="container mt-4" style="max-width:700px;">
    <h3 class="mb-4">Add Laptop</h3>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="p-4 border rounded bg-white shadow-sm">
        <label class="form-label">Brand</label>
        <select name="brand_id" class="form-select mb-3" required>
            <option value="">Select Brand</option>
            <?php while ($b = mysqli_fetch_assoc($brands)): ?>
                <option value="<?= $b['brand_id']; ?>"><?= htmlspecialchars($b['brand_name']); ?></option>
            <?php endwhile; ?>
        </select>

        <label class="form-label">Category</label>
        <select name="category_id" class="form-select mb-3" required>
            <option value="">Select Category</option>
            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                <option value="<?= $c['category_id']; ?>"><?= htmlspecialchars($c['category_name']); ?></option>
            <?php endwhile; ?>
        </select>

        <label class="form-label">Laptop Name</label>
        <input type="text" name="laptop_name" class="form-control mb-3" required>

        <label class="form-label">Processor</label>
        <input type="text" name="processor" class="form-control mb-3" required>

        <label class="form-label">RAM</label>
        <input type="text" name="ram" class="form-control mb-3" required>

        <label class="form-label">Storage</label>
        <input type="text" name="storage" class="form-control mb-3" required>

        <label class="form-label">Graphics</label>
        <input type="text" name="graphics" class="form-control mb-3" required>

        <label class="form-label">Price (₹)</label>
        <input type="number" name="price" class="form-control mb-3" required>

        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control mb-3" required>

        <label class="form-label">Description</label>
        <textarea name="description" class="form-control mb-3"></textarea>

        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control mb-3" accept="image/*" required>

        <button class="btn btn-success">Add Laptop</button>
        <a href="manage_laptops.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>