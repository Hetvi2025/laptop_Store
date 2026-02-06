<?php 
$body_class = "d-flex flex-column min-vh-100";
include('layout.php'); 
?>

      <div class="container profile-container flex-fill">
          <?php


            if (!isset($_SESSION['user_id'])) {
                header("Location: login.php");
                exit;
            }

            $user_id = $_SESSION['user_id'];

            // Fetch user data
            $result = $con->query("SELECT * FROM user WHERE user_id = $user_id");
            $user = $result->fetch_assoc();

            $default_image = "img/default.png";
            ?>
          <div class="container my-5">
              <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="max-width: 900px; margin: auto;">
                  <div class="row g-0">
                      <!-- Left Profile Section -->
                      <div class="col-md-4 text-center p-4" style="background-color:#0b1c2a; color:white;">
                          <img src="<?php echo !empty($user['profile_photo']) ? htmlspecialchars($user['profile_photo']) : $default_image; ?>"
                              alt="Profile Photo"
                              class="rounded-circle mb-3"
                              width="140" height="140"
                              style="object-fit:cover; border:3px solid #00b4d8;">
                          <h4 class="text-capitalize"><?php echo htmlspecialchars($user['user_name']); ?></h4>
                          <p><?php echo htmlspecialchars($user['email']); ?></p>
                      </div>

                      <!-- Right Info Section -->
                      <div class="col-md-8 p-5" style="background-color:#f8fbfd;">
                          <h4 class="mb-4"><i class="bi bi-person-lines-fill me-2"></i>User Information</h4>
                          <div class="mb-3"><strong>Username:</strong> <?php echo htmlspecialchars($user['user_name']); ?></div>
                          <div class="mb-3"><strong>Full Name:</strong> <?php echo htmlspecialchars($user['user_name']); ?></div>
                          <div class="mb-3"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></div>
                          <div class="mb-3"><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></div>
                          <div class="mb-3"><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></div>

                          <div class="d-flex gap-3 mt-3">
                              <a href="edit_profile.php" class="btn btn-info text-white flex-fill">
                                  <i class="bi bi-pencil-square me-1"></i> Edit Profile
                              </a>
                              <a href="change_password.php" class="btn btn-warning text-white flex-fill">
                                  <i class="bi bi-lock-fill me-1"></i> Change Password
                              </a>
                          </div>

                      </div>
                  </div>
              </div>
          </div>

      </div>

      <?php include('footer.php'); ?>