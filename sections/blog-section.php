<!-- Recent Posts Section -->
<?php 
    // Fetch recent blog posts from database
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC LIMIT 6");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<section id="recent-posts" class="recent-posts section py-5 bg-light">
    <div class="container" data-aos="fade-up">

        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success">Recent Blog Posts</h2>
            <p class="text-muted">Stay updated with our latest news, stories, and insights from the field.</p>
        </div>

        <!-- Blog Carousel -->
        <div class="blog-carousel-wrap position-relative">
            <div class="container">
                <div class="swiper init-swiper">
                    <script type="application/json" class="swiper-config">
                    {
                        "loop": true,
                        "speed": 600,
                        "autoplay": {
                            "delay": 5000
                        },
                        "slidesPerView": "auto",
                        "spaceBetween": 30,
                        "pagination": {
                            "el": ".swiper-pagination",
                            "type": "bullets",
                            "clickable": true
                        },
                        "navigation": {
                            "nextEl": ".js-blog-next",
                            "prevEl": ".js-blog-prev"
                        },
                        "breakpoints": {
                            "320": {
                                "slidesPerView": 1,
                                "spaceBetween": 20
                            },
                            "768": {
                                "slidesPerView": 2,
                                "spaceBetween": 25
                            },
                            "1200": {
                                "slidesPerView": 3,
                                "spaceBetween": 30
                            }
                        }
                    }
                    </script>

                    <!-- Navigation Buttons -->
                    <button class="navigation-prev js-blog-prev"><i class="bi bi-arrow-left-short"></i></button>
                    <button class="navigation-next js-blog-next"><i class="bi bi-arrow-right-short"></i></button>

                    <!-- Swiper Wrapper -->
                    <div class="swiper-wrapper">

                        <?php if (!empty($blogs)) : ?>
                        <?php foreach ($blogs as $blog) : ?>
                        <div class="swiper-slide">
                            <div class="blog-card rounded-4 overflow-hidden shadow-sm h-100 bg-white">
                                <div class="blog-img position-relative">
                                    <img src="uploads/blog/<?= htmlspecialchars($blog['media']); ?>"
                                        class="img-fluid w-100" alt="<?= htmlspecialchars($blog['title']); ?>">
                                    <span
                                        class="blog-date position-absolute bg-success text-white px-3 py-1 rounded-pill">
                                        <?= date('M d, Y', strtotime($blog['created_at'])); ?>
                                    </span>
                                </div>
                                <div class="blog-content p-4">
                                    <h5 class="fw-bold mb-2">
                                        <a href="blog-details.php?id=<?= $blog['id']; ?>"
                                            class="text-dark text-decoration-none hover-success">
                                            <?= htmlspecialchars($blog['title']); ?>
                                        </a>
                                    </h5>
                                    <p class="text-muted small mb-3">
                                        By <strong><?= htmlspecialchars($blog['postBy']); ?></strong> •
                                        <i class="bi bi-folder2"></i>
                                        <span class="text-success"><?= htmlspecialchars($blog['category']); ?></span>
                                    </p>
                                    <p class="text-secondary small mb-4">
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
                        <div class="swiper-slide d-flex justify-content-center align-items-center w-100">
                            <div class="text-center text-muted fst-italic py-5">
                                No recent blog posts available.
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>
                    <!-- Pagination -->
                    <div class="swiper-pagination mt-4"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Recent Posts Section -->