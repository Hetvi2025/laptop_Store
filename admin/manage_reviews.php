<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// 🔍 Search term
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// ✅ Fetch reviews with joins (user + laptop)
$sql = "SELECT 
            r.review_id,
            u.user_name AS user_name,
            l.laptop_name AS laptop_name,
            r.rating,
            r.review_date
        FROM review r
        JOIN user u ON r.user_id = u.user_id
        JOIN laptop l ON r.laptop_id = l.laptop_id";

if ($search != "") {
    $sql .= " WHERE u.user_name LIKE '%$search%' 
              OR l.laptop_name LIKE '%$search%' 
              OR r.rating LIKE '%$search%' 
              OR r.review_date LIKE '%$search%'";
}

$sql .= " ORDER BY r.review_id DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Manage Reviews</h3>
    </div>

    <!-- 🔍 Search bar -->
    <form method="get" class="mb-3" style="max-width:400px;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by user, laptop, or rating" value="<?= htmlspecialchars($search); ?>">
            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <!-- 📋 Review table -->
    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>Review ID</th>
                <th>User</th>
                <th>Laptop</th>
                <th>Rating</th>
                <th>Review Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['review_id']; ?></td>
                        <td><?= htmlspecialchars($row['user_name']); ?></td>
                        <td><?= htmlspecialchars($row['laptop_name']); ?></td>
                        <td><?= htmlspecialchars($row['rating']); ?></td>
                        <td><?= htmlspecialchars($row['review_date']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No reviews found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>