<?php 
include 'commons/header.php';

// Ensure blog id is valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>window.location.href='blog.php';</script>";
    exit;
}

$postId = intval($_GET['id']);

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);

    if ($name !== "" && $email !== "" && $comment !== "") {
        $stmt = $pdo->prepare("INSERT INTO comments (blog_id, name, email, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$postId, $name, $email, $comment]);
        $successMessage = "Your comment has been posted successfully.";
    } else {
        $errorMessage = "All fields are required.";
    }
}

// Fetch post details
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->execute([$postId]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    echo "<div class='container py-5 text-center text-danger'>Blog post not found.</div>";
    include 'footer.php';
    exit;
}

// Fetch comments
$commentStmt = $pdo->prepare("SELECT * FROM comments WHERE blog_id = ? ORDER BY created_at DESC");
$commentStmt->execute([$postId]);
$comments = $commentStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch related posts
$relatedStmt = $pdo->prepare("SELECT * FROM blogs WHERE id != ? ORDER BY created_at DESC LIMIT 3");
$relatedStmt->execute([$postId]);
$relatedPosts = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- ======= Blog Details Section ======= -->
<section class="blog-details py-5 bg-light">
    <div class="container" data-aos="fade-up">

        <!-- Blog Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success"><?= htmlspecialchars($blog['title']); ?></h2>
            <p class="text-muted small">
                By <strong><?= htmlspecialchars($blog['postBy']); ?></strong> •
                <?= date('M d, Y', strtotime($blog['created_at'])); ?> •
                <i class="bi bi-folder2"></i> <?= htmlspecialchars($blog['category']); ?>
            </p>
        </div>

        <!-- Blog Image -->
        <div class="text-center mb-4">
            <img src="uploads/blog/<?= htmlspecialchars($blog['media']); ?>"
                alt="<?= htmlspecialchars($blog['title']); ?>" class="img-fluid rounded shadow-sm"
                style="max-height: 450px; object-fit: cover;">
        </div>

        <!-- Blog Content -->
        <div class="blog-content bg-white shadow-sm rounded-4 p-4 mb-5">
            <p class="text-dark fs-6" style="line-height: 1.8;">
                <?= nl2br(htmlspecialchars($blog['detail'])); ?>
            </p>
        </div>

        <!-- Comment Section -->
        <div class="comments-section bg-white shadow-sm rounded-4 p-4 mb-5">
            <h4 class="fw-bold text-success mb-4"><i class="bi bi-chat-dots"></i> Comments</h4>

            <!-- Success or Error Messages -->
            <?php if (isset($successMessage)) : ?>
            <div class="alert alert-success"><?= $successMessage; ?></div>
            <?php elseif (isset($errorMessage)) : ?>
            <div class="alert alert-danger"><?= $errorMessage; ?></div>
            <?php endif; ?>

            <!-- Comment Form -->
            <form method="POST" class="mb-4">
                <input type="hidden" name="add_comment" value="1">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                    </div>
                    <div class="col-12">
                        <textarea name="comment" class="form-control" rows="4" placeholder="Write your comment here..."
                            required></textarea>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-success px-4 rounded-pill">Post Comment</button>
                    </div>
                </div>
            </form>

            <!-- Display Comments -->
            <?php if (!empty($comments)) : ?>
            <?php foreach ($comments as $c) : ?>
            <div class="border-bottom pb-3 mb-3">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-1 text-success"><?= htmlspecialchars($c['name']); ?></h6>
                    <small class="text-muted"><?= date('M d, Y h:i A', strtotime($c['created_at'])); ?></small>
                </div>
                <p class="mb-0 text-dark"><?= nl2br(htmlspecialchars($c['comment'])); ?></p>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <p class="text-muted">No comments yet. Be the first to comment!</p>
            <?php endif; ?>
        </div>

        <!-- Related Posts -->
        <?php if (!empty($relatedPosts)) : ?>
        <div class="related-posts">
            <h4 class="fw-bold text-success mb-4 text-center">Related Posts</h4>
            <div class="row gy-4">
                <?php foreach ($relatedPosts as $post) : ?>
                <div class="col-lg-4 col-md-6">
                    <div class="blog-card rounded-4 overflow-hidden shadow-sm h-100 bg-white">
                        <div class="blog-img position-relative">
                            <img src="uploads/blog/<?= htmlspecialchars($post['media']); ?>" class="img-fluid w-100"
                                alt="<?= htmlspecialchars($post['title']); ?>">
                            <span class="blog-date position-absolute bg-success text-white px-3 py-1 rounded-pill">
                                <?= date('M d, Y', strtotime($post['created_at'])); ?>
                            </span>
                        </div>
                        <div class="blog-content p-4">
                            <h6 class="fw-bold mb-2">
                                <a href="blog-details.php?id=<?= $post['id']; ?>"
                                    class="text-dark text-decoration-none hover-success">
                                    <?= htmlspecialchars($post['title']); ?>
                                </a>
                            </h6>
                            <p class="text-secondary small mb-3">
                                <?= nl2br(htmlspecialchars(substr($post['summary'], 0, 100))); ?>...
                            </p>
                            <a href="blog-details.php?id=<?= $post['id']; ?>"
                                class="btn btn-sm btn-outline-success rounded-pill px-3">
                                Read More <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>
<!-- End Blog Details Section -->

<?php include 'commons/footer.php'; ?>