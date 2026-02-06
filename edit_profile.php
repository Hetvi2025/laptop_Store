<?php
session_start();
include 'db_connect.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$result = $con->query("SELECT * FROM user WHERE user_id = $user_id");
$user = $result->fetch_assoc();

$default_image = "img/default.png";

// ✅ Handle Remove Photo
if (isset($_POST['remove_photo'])) {
    if (!empty($user['profile_photo']) && $user['profile_photo'] !== $default_image && file_exists($user['profile_photo'])) {
        unlink($user['profile_photo']);
    }

    $con->query("UPDATE user SET profile_photo='$default_image' WHERE user_id=$user_id");
    echo "<div class='alert alert-info text-center'>Profile photo removed successfully.</div>";

    $result = $con->query("SELECT * FROM user WHERE user_id = $user_id");
    $user = $result->fetch_assoc();
}

// ✅ Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $user_name = $con->real_escape_string($_POST['user_name']);
    $email = $con->real_escape_string($_POST['email']);
    $phone = $con->real_escape_string($_POST['phone']);
    $address = $con->real_escape_string($_POST['address']);

    $profile_path = $user['profile_photo']; // keep old image

    // Handle new upload
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
        $target_dir = "img/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["profile_photo"]["name"]);
        $target_file = $target_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_type, $allowed)) {
            if (move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $target_file)) {
                // delete old file
                if (!empty($user['profile_photo']) && $user['profile_photo'] !== $default_image && file_exists($user['profile_photo'])) {
                    unlink($user['profile_photo']);
                }
                $profile_path = $target_file;
            }
        }
    }

    // Update database
    $update = $con->query("UPDATE user SET 
        user_name='$user_name',
        email='$email',
        phone='$phone',
        address='$address',
        profile_photo='$profile_path'
        WHERE user_id=$user_id");

    if ($update) {
        echo "<div class='alert alert-success text-center'>Profile updated successfully!</div>";
        $result = $con->query("SELECT * FROM user WHERE user_id = $user_id");
        $user = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger text-center'>Error updating profile: " . $con->error . "</div>";
    }
}
?>

<div class="container my-5">
    <h3 class="text-center mb-4">✏️ Edit Profile</h3>
    <div class="card p-4 shadow-sm mx-auto" style="max-width:600px; border-radius:15px;">
        <form method="POST" enctype="multipart/form-data">
            <div class="text-center mb-3">
                <img src="<?php echo !empty($user['profile_photo']) ? htmlspecialchars($user['profile_photo']) : $default_image; ?>"
                    alt="Profile Photo"
                    class="rounded-circle mb-2"
                    width="120" height="120"
                    style="object-fit:cover; border:3px solid #00b4d8;">
                <input type="file" name="profile_photo" class="form-control mt-2" accept="image/*">

                <?php if (!empty($user['profile_photo']) && $user['profile_photo'] !== $default_image): ?>
                    <button type="submit" name="remove_photo" class="btn btn-outline-danger btn-sm mt-2">
                        <i class="bi bi-trash"></i> Remove Photo
                    </button>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="user_name" class="form-control" value="<?php echo htmlspecialchars($user['user_name']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
            </div>

            <div class="mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control"><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>

            <div class="text-center">
                <button type="submit" name="update_profile" class="btn btn-primary px-4">💾 Update</button>
                <a href="profile.php" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>