<?php
include 'commons/header.php';
// Fetch recent blog posts from database
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC LIMIT 6");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- ======= Blog Section ======= -->
<section class="blog-section py-5">
    <div class="container" data-aos="fade-up">
        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success">Recent Blog Posts</h2>
            <p class="text-muted">Stay updated with our latest news, stories, and insights from the field.</p>
        </div>
        <div class="row g-4">
            <?php if (!empty($blogs)) : ?>
            <?php foreach ($blogs as $blog) : ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="uploads/blog/<?= htmlspecialchars($blog['media']); ?>" class="card-img-top rounded-4"
                        alt="<?= htmlspecialchars($blog['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title
  fw-bold">
                            <a href="blog-details.php?id=<?= $blog['id']; ?>"
                                class="text-dark text-decoration-none hover-success">
                                <?= htmlspecialchars($blog['title']); ?>
                            </a>
                        </h5>
                        <p class="text-muted small mb-3">
                            <span class="text-success"><?= htmlspecialchars($blog['category']); ?></span><br>
                            By <strong><?= htmlspecialchars($blog['postBy']); ?></strong> •
                            <i class="bi bi-folder2"></i>
                            <?= date('M d, Y', strtotime($blog['created_at'])); ?>
                        </p>
                        <p class="card-text text-secondary">
                            <?= nl2br(htmlspecialchars(substr($blog['summary'], 0, 100))); ?>...
                        </p>
                        <a href="blog-details.php?id=<?= $blog['id']; ?>"
                            class="btn btn-sm btn-outline-success rounded-pill px-3">
                            Read More <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12">
                <div class="text-center text-muted fst-italic py-5">
                    No recent blog posts available.
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- /Blog Section -->

<?php
include 'commons/footer.php';
?>