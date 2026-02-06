<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// 🔍 Search term
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// ✅ Fetch messages from contact_messages
$sql = "SELECT * FROM contact_messages";

if ($search != "") {
    $sql .= " WHERE name LIKE '%$search%' 
              OR email LIKE '%$search%' 
              OR subject LIKE '%$search%' 
              OR message LIKE '%$search%'";
}

$sql .= " ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>User Messages</h3>
    </div>

    <!-- 🔍 Search bar -->
    <form method="get" class="mb-3" style="max-width:400px;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by name, email, or subject" value="<?= htmlspecialchars($search); ?>">
            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <!-- 📋 Messages table -->
    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th width="5%">ID</th>
                <th width="15%">Name</th>
                <th width="20%">Email</th>
                <th width="15%">Subject</th>
                <th width="30%">Message</th>
                <th width="15%">Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['subject']); ?></td>
                        <td class="text-start"><?= nl2br(htmlspecialchars($row['message'])); ?></td>
                        <td><?= date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No messages found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
