<?php include 'admin-header.php'; ?>
<main>
    <div class="dashboard-wrapper d-flex">
        <!-- Sidebar -->
        <?php include "sidebar.php"; ?>

        <!-- Main -->
        <div class="content-area flex-grow-1">
            <!-- Top Navbar -->
            <?php include 'navbar.php'; ?>

            <div id="mobileSearchBox" class="d-md-none p-2 bg-white border-bottom" style="display:none;">
                <input id="mobileSearchInput" class="form-control rounded-pill" placeholder="Search..." type="search">
            </div>

            <div class="container mt-4">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h4 class="fw-bold mb-4 text-success">
                            <i class="bi bi-journal-text me-2"></i> Manage Blog Posts
                        </h4>

                        <!-- Add Blog Form -->
                        <form id="addPostForm" enctype="multipart/form-data">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Blog Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter blog title"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Category</label>
                                    <input type="text" name="category" class="form-control" placeholder="Enter category"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Short Summary</label>
                                    <textarea name="summary" class="form-control" rows="2"
                                        placeholder="Enter short summary..." required></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Blog Detail</label>
                                    <textarea name="detail" class="form-control" rows="3"
                                        placeholder="Enter full blog details..." required></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Cover Picture or Video</label>
                                    <input type="file" name="media" class="form-control" accept="image/*,video/*"
                                        required>
                                </div>

                                <div class="col-md-2 text-end">
                                    <button class="btn btn-success w-100" id="add-button">
                                        <i class="bi bi-plus"></i> Add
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
                            <input type="text" id="globalSearchInput" class="form-control d-none d-md-block"
                                placeholder="Search Blog...">
                        </div>

                        <!-- Mobile Search Box -->
                        <div id="mobileSearchContainer" class="d-block d-md-none p-2 bg-white border-bottom">
                            <input id="mobileSearchInput" class="form-control rounded-pill" placeholder="Search..."
                                type="search">
                        </div>

                        <!-- Blogs Table -->
                        <div id="BlogsTable"></div>
                    </div>
                </div>
            </div>

            <!-- Edit Blog Modal -->
            <div class="modal fade" id="editPostModal">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Blog Post</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form id="editPostForm" enctype="multipart/form-data">
                            <div class="modal-body">
                                <input type="hidden" name="id" id="edit_id">

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Blog Title</label>
                                        <input type="text" name="title" id="edit_title" class="form-control" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Category</label>
                                        <input type="text" name="category" id="edit_category" class="form-control"
                                            required>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Short Summary</label>
                                        <textarea name="summary" id="edit_summary" class="form-control" rows="2"
                                            required></textarea>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Blog Detail</label>
                                        <textarea name="detail" id="edit_detail" class="form-control" rows="4"
                                            required></textarea>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Current Media</label><br>
                                        <img id="currentMedia" src="" width="100" class="rounded mb-2 border"
                                            onerror="this.style.display='none'">
                                        <video id="currentVideo" width="100" class="rounded mb-2 border" controls
                                            style="display:none;"></video>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Change Media (optional)</label>
                                        <input type="file" name="media" class="form-control" accept="image/*,video/*">
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Toast Notification -->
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
                // loadBlogs(); // Will be implemented next
            });
            </script>
        </div>
    </div>
</main>