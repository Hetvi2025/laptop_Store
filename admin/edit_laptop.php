<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$id = $_GET['id'] ?? '';
if ($id == '') {
    header("Location: manage_laptops.php");
    exit;
}

$laptop = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM laptop WHERE laptop_id='$id'"));
if (!$laptop) {
    header("Location: manage_laptops.php");
    exit;
}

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

    // ✅ Handle image update
    $path = $laptop['image_path'];
    if (!empty($_FILES['image']['name'])) {
        $img_name = uniqid() . "_" . basename($_FILES['image']['name']);
        $path = "photo/" . $img_name;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . "/photo/" . $img_name);
    }

    $sql = "UPDATE laptop SET 
            brand_id='$brand', category_id='$category', laptop_name='$name', processor='$processor',
            ram='$ram', storage='$storage', graphics='$graphics', price='$price', 
            quantity='$quantity', description='$description', image_path='$path'
            WHERE laptop_id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_laptops.php?msg=Laptop+updated+successfully");
        exit;
    } else {
        $error = "Error updating laptop.";
    }
}
?>

<div class="container mt-4" style="max-width:700px;">
    <h3 class="mb-4">Edit Laptop</h3>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="p-4 border rounded bg-white shadow-sm">
        <label class="form-label">Brand</label>
        <select name="brand_id" class="form-select mb-3" required>
            <?php while ($b = mysqli_fetch_assoc($brands)): ?>
                <option value="<?= $b['brand_id']; ?>" <?= $b['brand_id'] == $laptop['brand_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['brand_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label class="form-label">Category</label>
        <select name="category_id" class="form-select mb-3" required>
            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                <option value="<?= $c['category_id']; ?>" <?= $c['category_id'] == $laptop['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['category_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label class="form-label">Laptop Name</label>
        <input type="text" name="laptop_name" value="<?= htmlspecialchars($laptop['laptop_name']); ?>" class="form-control mb-3" required>

        <label class="form-label">Processor</label>
        <input type="text" name="processor" value="<?= htmlspecialchars($laptop['processor']); ?>" class="form-control mb-3" required>

        <label class="form-label">RAM</label>
        <input type="text" name="ram" value="<?= htmlspecialchars($laptop['ram']); ?>" class="form-control mb-3" required>

        <label class="form-label">Storage</label>
        <input type="text" name="storage" value="<?= htmlspecialchars($laptop['storage']); ?>" class="form-control mb-3" required>

        <label class="form-label">Graphics</label>
        <input type="text" name="graphics" value="<?= htmlspecialchars($laptop['graphics']); ?>" class="form-control mb-3" required>

        <label class="form-label">Price (₹)</label>
        <input type="number" name="price" value="<?= $laptop['price']; ?>" class="form-control mb-3" required>

        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" value="<?= $laptop['quantity']; ?>" class="form-control mb-3" required>

        <label class="form-label">Description</label>
        <textarea name="description" class="form-control mb-3"><?= htmlspecialchars($laptop['description']); ?></textarea>

        <label class="form-label">Image</label><br>
        <?php
        $imagePath = !empty($laptop['image_path']) ? $laptop['image_path'] : 'photo/default.png';
        $imageName = basename($imagePath);
        $finalPath = "photo/" . $imageName;
        
        if (!file_exists($finalPath)) {
            $finalPath = "photo/default.png";
        }
        ?>
        <img src="<?= htmlspecialchars($finalPath); ?>" width="70" height="70" class="mb-2 rounded" onerror="this.src='photo/default.png'"><br>
        <input type="file" name="image" class="form-control mb-3" accept="image/*">

        <button class="btn btn-warning">Update Laptop</button>
        <a href="manage_laptops.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>