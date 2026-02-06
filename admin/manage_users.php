<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// 🔍 Search users
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$sql = "SELECT * FROM user";

if ($search != "") {
    $sql .= " WHERE user_id LIKE '%$search%' 
              OR user_name LIKE '%$search%' 
              OR email LIKE '%$search%' 
              OR phone LIKE '%$search%' 
              OR address LIKE '%$search%'";
}

$sql .= " ORDER BY user_id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Manage Users</h3>
    </div>

    <form method="get" class="mb-3" style="max-width:400px;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by ID, name, email, phone, or address" value="<?= htmlspecialchars($search); ?>">
            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>User ID</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['user_id']; ?></td>
                        <td><?= htmlspecialchars($row['user_name']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['phone']); ?></td>
                        <td><?= htmlspecialchars($row['address']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No users found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>