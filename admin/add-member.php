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
            <div id="mobileSearchBox" class="d-md-none p-2 bg-white border-bottom" style="display:none;">
                <input id="mobileSearchInput" class="form-control rounded-pill" placeholder="Search..." type="search">
            </div>

            <div class="container mt-4">
                <div class="card shadow border-0">
                    <div class="card-body">

                        <h4 class="fw-bold mb-4 text-success">
                            <i class="bi bi-people"></i> Manage Members
                        </h4>

                        <!-- Add Member Form -->
                        <form id="addMemberForm" enctype="multipart/form-data">

                            <div class="row g-3 align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <input type="text" name="fullName" class="form-control"
                                        placeholder="Enter full name" required>
                                </div>

                                <div class="col-md-5">
                                    <label class="form-label fw-semibold">Picture</label>
                                    <input type="file" name="picture" class="form-control" accept="image/*" required>
                                </div>

                                <div class="col-md-2 text-end">
                                    <button class="btn btn-success w-100" id="add-button">
                                        <i class="bi bi-person-plus"></i> Add
                                    </button>
                                </div>
                            </div>

                            <div id="msg" class="mt-2"></div>
                        </form>

                        <hr>

                        <!-- Search -->
                        <div class="input-group mb-3">
                            <span class="input-group-text bg-success text-white d-none d-md-block">
                                <i class="bi bi-search"></i>
                            </span>

                            <!-- Desktop Search -->
                            <input type="text" id="globalSearchInput" class="form-control d-none d-md-block"
                                placeholder="Search Member...">
                        </div>

                        <!-- Mobile Search Box (hidden initially) -->
                        <div id="mobileSearchInput" class="d-block d-md-none p-2 bg-white border-bottom">
                            <input id="mobileSearchInput" class="form-control rounded-pill" placeholder="Search..."
                                type="search">
                        </div>


                        <!-- Members Table -->
                        <div id="membersTable">

                        </div>
                    </div>
                </div>
            </div>


            <!-- Edit Modal -->
            <div class="modal fade" id="editMemberModal">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <!-- Header OUTSIDE form -->
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Member</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <!-- Form only wraps the body & footer -->
                        <form id="editMemberForm" enctype="multipart/form-data">

                            <div class="modal-body">
                                <input type="hidden" name="id" id="edit_id">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <input type="text" name="fullName" id="edit_fullName" class="form-control" required>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fw-semibold">Current Photo</label><br>
                                    <img id="currentPhoto" src="" width="80" class="rounded mb-2">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Change Photo (optional)</label>
                                    <input type="file" name="picture" class="form-control" accept="image/*">
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>

                        </form>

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


            <?php include 'admin-footer.php'; ?>
            <script type="text/javascript">
            $(document).ready(function() {
                loadMembers();
            });
            </script>