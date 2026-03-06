<?php
include 'admin-header.php';
?>
<main>
    <div class="dashboard-wrapper d-flex">
        <!-- Sidebar -->
        <?php
        include "sidebar.php";

        $admin_id = $_SESSION['admin_id'];

            // Fetch admin info
            $stmt = $pdo->prepare("SELECT first_name, other_names, email FROM admins WHERE id = ?");
            $stmt->execute([$admin_id]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$admin) {
                die("Admin not found.");
            }
?>
        <!-- Main -->
        <div class="content-area flex-grow-1">

            <!-- Top Navbar -->
            <?php 
            include 'navbar.php';
        ?>
            <div class="container py-5">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-person me-2"></i>Admin Profile</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <!-- Profile Info -->
                            <div class="col-md-6 border-end mb-sm-5">
                                <h5 class="mb-3 text-success">Edit Profile</h5>
                                <form id="updateProfileForm" method="POST">
                                    <input type="hidden" name="action" value="update_profile">
                                    <div class="mb-3">
                                        <label>Full Name</label>
                                        <input type="text" name="full_name" class="form-control"
                                            value="<?= htmlspecialchars($admin['first_name'].' '. $admin['other_names']); ?>"
                                            required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Update Name</button>
                                </form>
                            </div>

                            <!-- Change Password -->
                            <div class="col-md-6">
                                <h5 class="mb-3 text-success">Change Password</h5>
                                <form id="changePasswordForm" method="POST" class="mt-4">
                                    <input type="hidden" name="action" value="change_password">
                                    <div class="mb-3">
                                        <label>Current Password</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>New Password</label>
                                        <input type="password" name="new_password" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-success">Change Password</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Global Toast -->
            <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
                <div id="appToast" class="toast align-items-center text-white bg-success border-0" role="alert">
                    <div class="d-flex">
                        <div class="toast-body" id="toastMessage"></div>
                        <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            </div>
</main>
<?php include 'admin-footer.php'; ?>