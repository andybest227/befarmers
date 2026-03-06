<?php include 'admin-header.php'; ?>
<main>
    <div class="dashboard-wrapper d-flex">

        <!-- Sidebar -->
        <?php
        include "sidebar.php";
    ?>

        <!-- Main -->
        <div class="content-area flex-grow-1">

            <!-- Top Navbar -->
            <?php 
            include 'navbar.php';
        ?>

            <!-- Dashboard Stats -->
            <div class="container-fluid mt-4">
                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="card card-stat shadow-sm p-4">
                            <h6 class="text-success"><i class="bi bi-people"></i> Total Members</h6>
                            <h2 class="fw-bold" id="totalMembers">0</h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-stat shadow-sm p-4">
                            <h6 class="text-success"><i class="bi bi-person-badge"></i> Testimonies</h6>
                            <h2 class="fw-bold" id="totalTestimonies">0</h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-stat shadow-sm p-4">
                            <h6 class="text-success"><i class="bi bi-journal-text"></i> Blog Posts</h6>
                            <h2 class="fw-bold" id="totalBlogs">0</h2>
                        </div>
                    </div>

                </div>

                <!-- Activities -->
                <div class="card shadow-sm border-0 rounded-3 mt-4">
                    <div class="card-header bg-white fw-bold">Recent Activities</div>
                    <div class="card-body">
                        <p class="text-muted">No recent activities yet...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div> <!-- dashboard-wrapper -->
</main>

<?php include 'admin-footer.php'; ?>