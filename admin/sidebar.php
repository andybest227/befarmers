<?php 
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="offcanvas offcanvas-start bg-success text-white shadow" 
     id="adminSidebar" data-bs-scroll="true" data-bs-backdrop="false"
     style="width:260px;">

    <!-- Header -->
    <div class="offcanvas-header border-bottom py-3 px-3">
        <a href="admin-dashboard.php" class="d-flex align-items-center text-white text-decoration-none gap-2">
            <img src="../assets/img/logo_white.png" alt="Logo" style="height:40px;">
        </a>

        <button class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas"></button>
    </div>

    <!-- Links -->
    <div class="offcanvas-body p-0">

        <a href="admin-dashboard.php"
           class="sidebar-link <?= $current_page === 'admin-dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a href="add-member.php"
           class="sidebar-link <?= $current_page === 'add-member.php' ? 'active' : '' ?>">
            <i class="bi bi-people me-2"></i> Members
        </a>

        <a href="testimonies.php"
           class="sidebar-link <?= $current_page === 'testimonies.php' ? 'active' : '' ?>">
            <i class="bi bi-chat-quote me-2"></i> Testimonies
        </a>

        <a href="blogs.php"
           class="sidebar-link <?= $current_page === 'blogs.php' ? 'active' : '' ?>">
            <i class="bi bi-journal-text me-2"></i> Blog Posts
        </a>

    </div>

    <!-- Footer -->
    <div class="text-center small py-3 border-top text-white-50">
        © <?= date('Y'); ?> BFarmer
    </div>
</div>
