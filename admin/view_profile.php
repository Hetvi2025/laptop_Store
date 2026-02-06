<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// Fetch admin details
$email = $_SESSION['admin_email'];
$stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
?>

<div class="container mt-4">
    <h3 class="mb-4 fw-bold text-secondary">My Profile</h3>

    <div class="card shadow-sm border-0" style="max-width: 600px;">
        <div class="card-body">
            <h5 class="mb-3"><i class="bi bi-person-circle me-2"></i>Admin Details</h5>
            <p><strong>Name:</strong> <?= htmlspecialchars($admin['name']); ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($admin['email']); ?></p>

            <a href="change_password.php" class="btn btn-primary mt-3">
                <i class="bi bi-key me-1"></i> Change Password
            </a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>