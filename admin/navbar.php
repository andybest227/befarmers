<?php
if(!isset($_SESSION)) session_start();
?>

<nav class="navbar bg-white shadow-sm p-2 sticky-top border-bottom">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        <!-- Toggle Sidebar (Mobile) -->
        <button class="btn btn-outline-success d-lg-none me-3"
                id="toggleSidebarMobile"
                data-bs-toggle="offcanvas"
                data-bs-target="#adminSidebar">
            <i class="bi bi-list fs-4"></i>
        </button>

        <!-- Search Bar (Desktop) -->
        <form id="globalSearchForm" class="d-none d-md-flex" style="width: 260px;">
            <input id="globalSearchInput" 
                   class="form-control form-control-sm rounded-pill px-3"
                   type="search" placeholder="Search..." autocomplete="off">
        </form>

        <div class="d-flex align-items-center">

            <!-- Search Icon Mobile -->
            <button class="btn btn-link text-dark d-md-none me-2" id="openSearchMobile">
                <i class="bi bi-search fs-5"></i>
            </button>

            <!-- Admin Name -->
            <span class="fw-semibold small text-dark me-2 d-none d-md-block">
                <?= htmlspecialchars($_SESSION["admin_name"] ?? "Admin"); ?>
            </span>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <a class="d-flex align-items-center text-decoration-none dropdown-toggle"
                   href="#" data-bs-toggle="dropdown">
                    <?php $photo = !empty($_SESSION['admin_photo']) ? $_SESSION['admin_photo'] : "default.png";?>
                    <img src="../assets/img/team/<?= $photo ?>"
                         width="36" height="36"
                         class="rounded-circle border shadow-sm"
                         alt="Admin">
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li>
                        <a class="dropdown-item" href="profile.php">
                            <i class="bi bi-person me-2"></i> Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</nav>
