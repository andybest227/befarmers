<!-- Testimonials Section -->
<?php 
  // Fetch testimonies from database
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $stmt = $pdo->query("SELECT * FROM testimonies ORDER BY id DESC");
  $testimonies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section id="testimonials" class="testimonials section py-5 bg-success">
    <div class="container" data-aos="fade-up">

        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-light">What Our Farmers Say</h2>
            <p class="text-warning mt-2">Real stories from the people transforming agriculture with us.</p>
        </div>

        <!-- Testimonials Carousel -->
        <div class="services-2 ">
            <div class="services-carousel-wrap position-relative">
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
                            "pagination": {
                                "el": ".swiper-pagination",
                                "type": "bullets",
                                "clickable": true
                            },
                            "navigation": {
                                "nextEl": ".js-custom-next",
                                "prevEl": ".js-custom-prev"
                            },
                            "breakpoints": {
                                "320": {
                                    "slidesPerView": 1,
                                    "spaceBetween": 30
                                },
                                "768": {
                                    "slidesPerView": 2,
                                    "spaceBetween": 30
                                },
                                "1200": {
                                    "slidesPerView": 3,
                                    "spaceBetween": 40
                                }
                            }
                        }
                        </script>

                        <!-- Navigation buttons -->
                        <button class="navigation-prev js-custom-prev"><i class="bi bi-arrow-left-short"></i></button>
                        <button class="navigation-next js-custom-next"><i class="bi bi-arrow-right-short"></i></button>

                        <!-- Swiper wrapper -->
                        <div class="swiper-wrapper">

                            <!-- Loop through testimonies -->
                            <?php if (!empty($testimonies)) : ?>
                            <?php foreach ($testimonies as $testimony) : ?>
                            <div class="swiper-slide">
                                <div class="testimonial-item rounded-4 p-4 shadow-sm bg-white h-100">
                                    <div class="d-flex align-items-center mb-3">
                                        <img src="uploads/testifiers/<?= htmlspecialchars($testimony['picture']); ?>"
                                            alt="<?= htmlspecialchars($testimony['fullName']); ?>"
                                            class="testimonial-img rounded-circle me-3"
                                            style="width:60px; height:60px; object-fit:cover;">
                                        <h5 class="mb-0 fw-bold text-success">
                                            <?= htmlspecialchars($testimony['fullName']); ?>
                                        </h5>
                                    </div>
                                    <p class="fst-italic text-dark">
                                        “<?= nl2br(htmlspecialchars($testimony['testimony'])); ?>”</p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <div class="swiper-slide">
                                <div class="testimonial-item rounded-4 p-4 shadow-sm bg-white text-center">
                                    <p class="text-muted fst-italic mb-0">No testimonies available yet.</p>
                                </div>
                            </div>
                            <?php endif; ?>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Testimonials Section -->