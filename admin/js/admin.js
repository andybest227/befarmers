document.getElementById('toggleSidebarMobile')?.addEventListener('click', function () {
    let sidebar = new bootstrap.Offcanvas('#adminSidebar');
    sidebar.toggle();
});

//Toast alert
function showToast(message, type = "success") {

    const toastEl = document.getElementById("appToast");
    const toastBody = document.getElementById("toastMessage");

    if (!toastEl || !toastBody) {
        console.error("Toast element not found in DOM");
        alert(message);
        return;
    }

    toastEl.className = `toast align-items-center text-white ${type === "success" ? "bg-success" : "bg-danger"} border-0`;
    toastBody.textContent = message;

    new bootstrap.Toast(toastEl).show();
}

//Login scripts
$("#loginForm").on("submit", function(e){
    e.preventDefault();

    $.ajax({
        url: "includes/admin_auth.php",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",

        success: function(res){
            if(res.status === "success"){
                window.location.href = "admin-dashboard.php";
            } else {
                $("#toastMsg").text(res.message);
                new bootstrap.Toast(document.getElementById('toast')).show();
            }
        },

        error: function(){
            $("#toastMsg").text("Server error. Please try again.");
            new bootstrap.Toast(document.getElementById('toast')).show();
        }
    });
});


function loadMembers(term = "") {
    $("#membersTable").html(`
        <div class="text-center p-3">
            <div class="spinner-border text-success"></div>
            <p class="mt-2 fw-semibold">Loading members...</p>
        </div>
    `);

    $.ajax({
        url: "includes/members-handler.php",
        type: "POST",
        data: { action: "fetch", search: term },
        success: function(response) {
            let res;
            try {
                res = (typeof response === "string") ? JSON.parse(response) : response;
            } catch (err) {
                console.error("Invalid JSON:", response);
                showToast("Error loading members", "error");
                return;
            }

            if (res.status !== "success") {
                $("#membersTable").html(`<p class="text-danger">Unable to load members</p>`);
                return;
            }
             let html = "";
            if (res.data.length === 0) {
                html += `
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-person-x fs-3"></i><br>
                            No members found
                        </td>
                    </tr>`;
            }

            html = `
                <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>Photo</th>
                            <th>Full Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            if (res.data.length === 0) {
                html += `
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-person-x fs-3"></i><br>
                            No members found
                        </td>
                    </tr>`;
            } else {
                res.data.forEach((m, i) => {
                    html += `
                        <tr>
                            <td>${i + 1}</td>
                            <td><img src="../uploads/members/${m.picture}" class="rounded-circle" width="50" height="50" style="object-fit:cover;"></td>
                            <td class="fw-semibold">${m.fullName}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-success editMemberBtn"
                                    data-id="${m.id}"
                                    data-name="${m.fullName}"
                                    data-img="../uploads/members/${m.picture}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger deleteMemberBtn" data-id="${m.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                });
            }

            html += `</tbody></table></div>`;
            $("#membersTable").html(html);
        },
        error: function(xhr){
            console.error(xhr.responseText);
            $("#membersTable").html(`<p class="text-danger">Server error loading members</p>`);
        }
    });
}


// Add Member
$("#addMemberForm").on("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);
    formData.append("action", "add");

    let btn = $("#add-button");
    btn.text("Processing...");
    btn.prop("disabled", true);

    $.ajax({
        url: "includes/members-handler.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function(response){

            let res;
            try {
                res = (typeof response === "string") ? JSON.parse(response) : response;
            } catch (err) {
                console.error("Invalid JSON from server:", response);
                showToast("Server error: invalid JSON.", "error");
                return;
            }

            if(res.status === "success"){
                $("#addMemberForm")[0].reset();
                loadMembers(); 
                showToast(res.message, "success");
            } else {
                showToast(res.message ?? "Unable to add member", "error");
                }
            },

        error: function(xhr){
            console.error("AJAX Error:", xhr.responseText);
            showToast("Network error. Try again.", "error");
        },

        complete: function() {
            // Re-enable button always
            btn.text("Add");
            btn.prop("disabled", false);
        }

    });
});


function fetchMembers(query=""){
        $.post("includes/members_actions.php", {fetch:1, search:query}, function(data){
            $("#membersTable").html(data);
        });
    }

// Search
function fetchMembers(search = ""){
    $.post("includes/members-handler.php", { action:"fetch", search }, function(data){
        $("#membersTable").html(data);
    });
    fetchMembers();
}


// Open Edit Modal
$(document).on("click", ".editMemberBtn", function() {
        $("#edit_id").val($(this).data('id'));
        $("#edit_fullName").val($(this).data('name'));
        $("#currentPhoto").attr("src", $(this).data('img'));
        $("#editMemberModal").modal("show");
});

// Save Edit
$("#editMemberForm").submit(function(e){
    e.preventDefault();

    var fd = new FormData(this);
    fd.append("action", "update");

    $.ajax({
        url: "includes/members-handler.php",
                type: "POST",
                data: fd,
                processData: false,
                contentType: false,

                success: function(response){
                    let res;
                    try {
                        res = typeof response === "string" ? JSON.parse(response) : response;
                    } catch (e) {
                        console.log("Invalid JSON", response);
                        showToast("Unexpected server response", "error");
                        return;
                    }

                    if(res.status === "success") {
                        $("#editMemberForm")[0].reset();
                        $("#editMemberModal").modal("hide");
                        loadMembers();
                        showToast(res.message, "success");
                    } else {
                        showToast(res.message, "error");
                    }
                },

                error: function(xhr){
                    console.log(xhr.responseText);
                    showToast("Something went wrong", "error");
                }
            });
    });

    $('#editMemberModal').on('hidden.bs.modal', function () {
        $("#editMemberForm")[0].reset();
        $("#currentPhoto").attr("src", "");
    });

    // Delete
    $(document).on("click", ".deleteMemberBtn", function(){
        if(!confirm("Are you sure you want to delete this member?")) return;

        $.post("includes/members-handler.php", {
            action: "delete",
            id: $(this).data("id")
        }, function(response){
            try {
                res = typeof response === "string" ? JSON.parse(response) : response;
            } catch (e) {
                console.log("Invalid JSON", response);
                showToast("Unexpected server response", "error");
                return;
            }

            if(res.status === "success") {
                loadMembers();
                showToast(res.message, res.status);
            } else {
                showToast(res.message, "error");
            }
        });
    });

// Search listener (desktop + mobile)
$('#globalSearchInput, #mobileSearchInput').on('keyup', function() {
    let term = $(this).val().trim();
    loadMembers(term);
});


//TESTIMONIES HANDLER UPDATES
$(document).ready(function () {
   //============== FETCH TESTIMONIES ==============//
    function loadTestimonies(search = "") {
        $.ajax({
            url: "includes/testimonies-handler.php",
            type: "POST",
            data: { action: "fetch", search },
            success: function (response) {
                let data = response.data;
                let html = `
                <table class="table table-striped table-bordered">
                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                `;

                if (data.length > 0) {
                    $.each(data, function (i, item) {
                        html += `
                        <tr>
                            <td>${i + 1}</td>
                            <td><img src="../uploads/testifiers/${item.picture}" width="40" class="rounded-circle"></td>
                            <td>${item.fullName}</td>
                            <td>
                                <button class="btn btn-sm btn-primary editBtn"
                                    data-id="${item.id}" 
                                    data-name="${item.fullName}"
                                    data-testimony="${item.testimony}"
                                    data-picture="${item.picture}">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button class="btn btn-sm btn-danger deleteBtn" data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                    });
                } else {
                    html += `<tr><td colspan="5" class="text-center">No Testimony Found</td></tr>`;
                }

                html += `</tbody></table>`;
                $("#testmoniesTable").html(html);
            }
        });
    }

    loadTestimonies();


    //============== ADD TESTIMONY ==============//
    $("#addTestimonyForm").submit(function (e) {
        e.preventDefault();        
        let formData = new FormData(this);
        formData.append("action", "add");

        $.ajax({
            url: "includes/testimonies-handler.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: () => $("#add-button").prop("disabled", true),
            success: function (response) {
                $("#add-button").prop("disabled", false);
                $("#addTestimonyForm")[0].reset();
                showToast(response.message);
                loadTestimonies();
            }
        });
    });


    //============== SEARCH ==============//
    $("#globalSearchTestimony, #mobileSearchInput").on("keyup", function () {
        let searchVal = $(this).val();
        loadTestimonies(searchVal);
    });


    //============== LOAD DATA IN EDIT MODAL ==============//
    $(document).on("click", ".editBtn", function () {
        $("#edit_id").val($(this).data("id"));
        $("#edit_fullName").val($(this).data("name"));
        $("#editTestimonyForm textarea[name='testimony']").val($(this).data("testimony"));
        $("#currentPhoto").attr("src", "../uploads/testifiers/" + $(this).data("picture"));
        $("#editTestimonyModal").modal("show");
    });


    //============== UPDATE TESTIMONY ==============//
    $("#editTestimonyForm").submit(function (e) {
        e.preventDefault();

        let formData = new FormData(this);
        formData.append("action", "update");

        $.ajax({
            url: "includes/testimonies-handler.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $("#editTestimonyModal").modal("hide");
                showToast(response.message);
                loadTestimonies();
            }
        });
    });


    //============== DELETE TESTIMONY ==============//
    $(document).on("click", ".deleteBtn", function () {
        if (!confirm("Are you sure you want to delete this testimony?")) return;

        let id = $(this).data("id");

        $.ajax({
            url: "includes/testimonies-handler.php",
            type: "POST",
            data: { action: "delete", id },
            success: function (response) {
                showToast(response.message);
                loadTestimonies();
            }
        });
    });

});

//MANAGE BLOGS - ADMIN DASHBOARD

$(document).ready(function () {

    // Load all blogs on page load
    loadBlogs();

    // ========== ADD BLOG POST ==========
    $("#addPostForm").on("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const fileInput = $(this).find('input[name="media"]')[0];
        const file = fileInput.files[0];

    // Check if a file is selected
    if (!file) {
        showToast("Please select an image or video file.", "error");
        return;
    }

    // Validate file type (image or video)
    const allowedImageTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];
    const allowedVideoTypes = ["video/mp4", "video/webm", "video/ogg"];
    const allowedTypes = [...allowedImageTypes, ...allowedVideoTypes];

    if (!allowedTypes.includes(file.type)) {
        showToast("Invalid file type. Please upload an image or video file only.", "error");
        return;
    }

    // Optional: check file size (limit e.g., 10MB)
    const maxSize = 20 * 1024 * 1024; // 20MB
    if (file.size > maxSize) {
        showToast("File size must not exceed 10MB.", "error");
        return;
    }

        $.ajax({
            url: "includes/handle-blogs.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            beforeSend: function () {
                $("#add-button").prop("disabled", true).html('<i class="bi bi-hourglass-split"></i> Adding...');
            },
            success: function (response) {
                $("#add-button").prop("disabled", false).html('<i class="bi bi-plus"></i> Add');
                if (response.status === "success") {
                    showToast(response.message);
                    $("#addPostForm")[0].reset();
                    loadBlogs();
                } else {
                    showToast(response.message, "error");
                }
            },
            error: function () {
                showToast("An error occurred while adding the post.", "error");
                $("#add-button").prop("disabled", false).html('<i class="bi bi-plus"></i> Add');
            }
        });
    });

    // ========== FETCH BLOG POSTS ==========
    function loadBlogs(search = "") {
        $.ajax({
            url: "includes/handle-blogs.php",
            type: "POST",
            data: { action: "fetch", search: search },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    let html = `
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead class="table-success">
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Summary</th>
                                        <th>Media</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

                    if (response.data.length > 0) {
                        response.data.forEach((blog, index) => {
                            const isVideo = blog.media.match(/\.(mp4|mov|avi|webm)$/i);
                            const mediaPreview = isVideo
                                ? `<video src="../uploads/blog/${blog.media}" width="80" controls></video>`
                                : `<img src="../uploads/blog/${blog.media}" width="80" class="rounded border">`;

                            html += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${blog.title}</td>
                                    <td>${blog.category}</td>
                                    <td>${blog.summary.substring(0, 50)}...</td>
                                    <td>${mediaPreview}</td>
                                    <td>
                                        <button class="btn btn-sm btn-info viewBtn" data-id="${blog.id}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning editBtn" data-id="${blog.id}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger deletePostBtn" data-id="${blog.id}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        html += `<tr><td colspan="6" class="text-center text-muted">No blog posts found.</td></tr>`;
                    }

                    html += `</tbody></table></div>`;
                    $("#BlogsTable").html(html);
                } else {
                    $("#BlogsTable").html(`<p class="text-danger text-center">${response.message}</p>`);
                }
            },
            error: function () {
                $("#BlogsTable").html(`<p class="text-danger text-center">Failed to load blogs.</p>`);
            }
        });
    }

    // ========== SEARCH BLOG ==========
    $("#globalSearchInput, #mobileSearchInput").on("keyup", function () {
        const search = $(this).val().trim();
        loadBlogs(search);
    });

    // ========== VIEW BLOG DETAILS ==========
    $(document).on("click", ".viewBtn", function () {
        const id = $(this).data("id");

        $.ajax({
            url: "includes/handle-blogs.php",
            type: "POST",
            data: { action: "get", id: id },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    const b = response.data;
                    const isVideo = b.media.match(/\.(mp4|mov|avi|webm)$/i);
                    const mediaTag = isVideo
                        ? `<video src="../uploads/blog/${b.media}" width="100%" controls class="rounded mb-2"></video>`
                        : `<img src="../uploads/blog/${b.media}" class="img-fluid rounded mb-2">`;

                    const detailHtml = `
                        <div class="modal fade" id="viewBlogModal">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title">${b.title}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        ${mediaTag}
                                        <p><strong>Category:</strong> ${b.category}</p>
                                        <p><strong>Summary:</strong> ${b.summary}</p>
                                        <p><strong>Detail:</strong> ${b.detail}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    $("body").append(detailHtml);
                    const modal = new bootstrap.Modal($("#viewBlogModal"));
                    modal.show();

                    $("#viewBlogModal").on("hidden.bs.modal", function () {
                        $(this).remove(); // Clean up modal
                    });
                } else {
                    showToast("Blog not found.", "error");
                }
            },
            error: function () {
                showToast("Failed to load blog details.", "error");
            }
        });
    });

    // ========== EDIT BLOG ==========
    $(document).on("click", ".editBtn", function () {
        const id = $(this).data("id");

        $.ajax({
            url: "includes/handle-blogs.php",
            type: "POST",
            data: { action: "get", id: id },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    const b = response.data;
                    $("#edit_id").val(b.id);
                    $("#edit_title").val(b.title);
                    $("#edit_category").val(b.category);
                    $("#edit_summary").val(b.summary);
                    $("#edit_detail").val(b.detail);

                    const isVideo = b.media.match(/\.(mp4|mov|avi|webm)$/i);
                    if (isVideo) {
                        $("#currentMedia").hide();
                        $("#currentVideo").show().attr("src", "../uploads/blog/" + b.media);
                    } else {
                        $("#currentMedia").show().attr("src", "../uploads/blog/" + b.media);
                        $("#currentVideo").hide();
                    }

                    $("#editPostModal").modal("show");
                } else {
                    showToast("Blog not found.", "error");
                }
            }
        });
    });

    // ========== UPDATE BLOG ==========
    $("#editPostForm").on("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append("action", "update");

        $.ajax({
            url: "includes/handle-blogs.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    $("#editPostModal").modal("hide");
                    showToast(response.message);
                    loadBlogs();
                } else {
                    showToast(response.message, true);
                }
            },
            error: function () {
                showToast("An error occurred while updating the blog.", true);
            }
        });
    });

    // ========== DELETE BLOG ==========
    $(document).on("click", ".deletePostBtn", function () {
        const id = $(this).data("id");

        if (confirm("Are you sure you want to delete this blog post?")) {
            $.ajax({
                url: "includes/handle-blogs.php",
                type: "POST",
                data: { action: "delete", id: id },
                dataType: "json",
                success: function (response) {
                    if (response.status === "success") {
                        showToast(response.message);
                        loadBlogs();
                    } else {
                        showToast(response.message, "success");
                    }
                },
                error: function () {
                    showToast("Failed to delete blog post.", "error");
                }
            });
        }
    });

});

$(document).ready(function () {
    fetchDashboardStats();
});

function fetchDashboardStats() {
    $.ajax({
        url: "includes/get-dashboard-stats.php",
        type: "GET",
        dataType: "json",
        success: function (response) {
            if (response.status === "success") {
                $("#totalMembers").text(response.data.members);
                $("#totalTestimonies").text(response.data.testimonies);
                $("#totalBlogs").text(response.data.blogs);
            } else {
                console.error(response.message);
            }
        },
        error: function (xhr, status, error) {
            console.error(error, "error");
        }
    });
}

//PROFILE UPDATE

$(document).ready(function() {
    // ========== UPDATE PROFILE ==========
    $("#updateProfileForm").on("submit", function(e) {
        e.preventDefault();

        $.ajax({
            url: "includes/profile_action.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(res) {
                if (res.status === "success") {
                    showToast(res.message, "success");
                } else {
                    showToast(res.message, "error");
                }
            },
            error: function(response) {
                console.error(response);
                showToast("An error occurred. Please try again.", "error");
            }
        });
    });


    // ========== CHANGE PASSWORD ==========
    $("#changePasswordForm").on("submit", function(e) {
        e.preventDefault();
        $.ajax({
            url: "includes/profile_action.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(res) {
                if (res.status === "success") {
                    showToast(res.message, "success");
                    $("#changePasswordForm")[0].reset();
                } else {
                    showToast(res.message, "error");
                }
            },
            error: function(response) {
                console.error(response);
                showToast("Unable to change password. Try again later.", "error");
            }
        });
    });

});




