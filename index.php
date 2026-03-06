<?php 
  include 'commons/header.php';
?>
<main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

        <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

            <div class="carousel-item active">
                <img src="assets/img/slideShow/slide1.jpeg" alt="">
                <div class="carousel-container">
                    <h2>Empowering Sustainable Growth!</h2>
                    <p>Members of a community initiative proudly display young palm seedlings during a tree-planting
                        drive aimed at promoting environmental sustainability and agricultural development.</p>
                </div>
            </div><!-- End Carousel Item -->

            <div class="carousel-item">
                <img src="assets/img/slideShow/slide2.jpeg" alt="">
                <div class="carousel-container">
                    <h2>Organic vegetables is good for health</h2>
                    <p>A vibrant group of men and women stand together holding young palm seedlings, symbolizing unity
                        and commitment to environmental conservation.</p>
                </div>
            </div><!-- End Carousel Item -->

            <div class="carousel-item">
                <img src="assets/img/slideShow/slide3.jpeg" alt="">
                <div class="carousel-container">
                    <h2>Providing Fresh Produce Every Single Day</h2>
                    <p>We ensure a steady supply of farm-fresh fruits and vegetables straight from local farmers to your
                        table.</p>
                </div>
            </div><!-- End Carousel Item -->

            <div class="carousel-item">
                <img src="assets/img/slideShow/slide4.jpeg" alt="">
                <div class="carousel-container">
                    <h2>Farming as a Passione</h2>
                    <p>Driven by love for the land, we cultivate with dedication and purpose. More than a livelihood —
                        farming is our way of life and our pride.</p>
                </div>
            </div><!-- End Carousel Item -->

            <div class="carousel-item">
                <img src="assets/img/slideShow/slide5.jpeg" alt="">
                <div class="carousel-container">
                    <h2>Empowering Benue Farmers</h2>
                    <p>We are a farmer-driven platform empowering young farmers across Nigeria, with a special focus on
                        Benue State. By providing access to resources, markets, knowledge, and modern agricultural
                        practices, we help farmers overcome challenges and create sustainable livelihoods. </p>
                </div>
            </div><!-- End Carousel Item -->

            <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
            </a>

            <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
                <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
            </a>

            <ol class="carousel-indicators"></ol>

        </div>
    </section><!-- /Hero Section -->

    <!-- Intro Section -->
    <section id="intro" class="intro section py-5 bg-white mt-4">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center">

                <!-- Text Content -->
                <div class="col-lg-7 mb-4 mb-lg-0" data-aos="fade-up">
                    <h1 class="fw-bold text-success mb-3 display-5">
                        Benue Farmer Agro Connect
                    </h1>
                    <h3 class="fw-semibold text-dark mb-4">
                        Connecting the Next Generation of Farmers
                    </h3>

                    <p class="text-muted fs-5 mb-4">
                        We are a farmer-driven platform empowering young farmers across Nigeria, with a special focus on
                        Benue State.
                        By providing access to resources, markets, knowledge, and modern agricultural practices,
                        we help farmers overcome challenges and create sustainable livelihoods.
                    </p>

                    <p class="text-muted fs-5 mb-4">
                        Join us today and be part of an agricultural transformation that improves lives,
                        strengthens communities, and secures food for future generations.
                    </p>

                    <a href="#contact" class="btn btn-success btn-lg px-4 py-2 shadow-sm rounded-pill">
                        Join Us Today
                    </a>
                </div>

                <!-- Image Content -->
                <div class="col-lg-5 text-center" data-aos="zoom-in" data-aos-delay="100">
                    <img src="assets/img/about/farmers_intro.jpeg" alt="Benue Farmers"
                        class="img-fluid rounded-4 shadow-sm">
                </div>
            </div>
        </div>
    </section>
    <!-- /Intro Section -->


    <?php include 'sections/services_section.php'; ?>

    <!-- Mission and Vision -->
    <section id="vision-mission" class="vision-mission-section py-5">
        <div class="container" data-aos="fade-up">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-success">Vision & Mission</h2>
                <p class="text-muted">Empowering Farmers for a Sustainable Future</p>
            </div>

            <div class="row gy-4 align-items-stretch">

                <!-- Vision Card -->
                <div class="col-lg-6">
                    <div class="vm-card h-100 shadow-sm p-4 rounded-4 bg-white">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-wrapper me-3">
                                <i class="bi bi-eye text-success display-6"></i>
                            </div>
                            <h4 class="fw-semibold mb-0">Our Vision</h4>
                        </div>
                        <p class="text-muted mb-0">
                            To promote the agricultural sector by connecting farmers to resources, markets, and
                            opportunities —
                            enhancing food security, improving livelihoods, and fostering sustainable agricultural
                            development.
                        </p>
                    </div>
                </div>

                <!-- Mission Card -->
                <div class="col-lg-6">
                    <div class="vm-card h-100 shadow-sm p-4 rounded-4 bg-white">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-wrapper me-3">
                                <i class="bi bi-bullseye text-success display-6"></i>
                            </div>
                            <h4 class="fw-semibold mb-0">Our Mission</h4>
                        </div>
                        <p class="text-muted mb-0">
                            To leverage modernized and digital agricultural practices to make farming more attractive to
                            young people,
                            while providing platforms for farmers to access markets, resources, and knowledge.
                        </p>
                    </div>
                </div>

                <!-- Objectives -->
                <div class="col-12">
                    <div class="vm-card mt-4 shadow-sm p-4 rounded-4 bg-white">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-wrapper me-3">
                                <i class="bi bi-flag text-success display-6"></i>
                            </div>
                            <h4 class="fw-semibold mb-0">Our Objectives</h4>
                        </div>

                        <ul class="list-unstyled mb-0 text-muted">
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-check2-circle text-success me-2 mt-1"></i>
                                Provide a platform for farmers to access markets, information, and resources.
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-check2-circle text-success me-2 mt-1"></i>
                                Promote sustainable agricultural practices that increase crop yields.
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-check2-circle text-success me-2 mt-1"></i>
                                Support the growth of agribusiness across Benue State.
                            </li>
                            <li class="d-flex align-items-start">
                                <i class="bi bi-check2-circle text-success me-2 mt-1"></i>
                                Enhance the livelihoods of farmers and agribusiness owners.
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End of Mission and Vision -->


    <!-- /About Section -->
    <?php include 'sections/about_section.php'; ?>

    <!-- About 3 Section -->
    <section id="about-3" class="section py-5 bg-white position-relative overflow-hidden ">
        <div class="container py-5">
            <div class="row align-items-center g-5">

                <!-- Video / Image Side -->
                <div class="col-lg-6 position-relative" data-aos="zoom-in" data-aos-duration="800">
                    <div class="video-wrapper position-relative rounded-4 overflow-hidden shadow-lg">
                        <img src="assets/img/slideShow/slide3.jpeg" alt="Subsidiary Cooperative"
                            class="img-fluid rounded-4">
                        <a href="assets/img/about/video1.mp4"
                            class="glightbox pulsating-play-btn position-absolute top-50 start-50 translate-middle text-center">
                            <span
                                class="play bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center shadow"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-play-fill fs-1"></i>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Text Side -->
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="800">
                    <h2 class="fw-bold text-success mb-3">Subsidiary Cooperative</h2>
                    <p class="text-muted mb-4 lead">
                        <strong>The Star Gazer’s Farmers Agro Connect Cooperative Society Limited</strong> —
                        a farmer-led cooperative society dedicated to empowering local farmers through collaboration and
                        shared growth.
                    </p>

                    <ul class="list-unstyled fs-5 mb-4">
                        <li class="d-flex align-items-start mb-2">
                            <i class="bi bi-people-fill text-warning me-3 fs-4"></i>
                            <span>Bring farmers together under one cooperative network.</span>
                        </li>
                        <li class="d-flex align-items-start mb-2">
                            <i class="bi bi-boxes text-warning me-3 fs-4"></i>
                            <span>Enable shared access to inputs, tools, and resources.</span>
                        </li>
                        <li class="d-flex align-items-start mb-2">
                            <i class="bi bi-graph-up-arrow text-warning me-3 fs-4"></i>
                            <span>Strengthen farmers’ bargaining power in the marketplace.</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <i class="bi bi-shield-check text-warning me-3 fs-4"></i>
                            <span>Build long-term resilience through collaboration.</span>
                        </li>
                    </ul>

                    <p class="text-muted mb-5">
                        Together, we are cultivating a stronger and more sustainable agricultural future for Benue and
                        beyond.
                    </p>

                    <a href="#contact" class="btn btn-warning text-dark fw-semibold px-4 py-2 rounded-pill shadow-sm">
                        Get in Touch <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Decorative background icons -->
        <div class="position-absolute top-0 start-0 opacity-10">
            <i class="bi bi-flower3 display-1 text-success"></i>
        </div>
        <div class="position-absolute bottom-0 end-0 opacity-10">
            <i class="bi bi-brightness-high display-1 text-warning"></i>
        </div>
    </section>
    <!-- /About 3 Section -->



    <!-- Our Impact Section -->
    <?php include "sections/impact_section.php" ?>
    <!-- /Our Impact Section -->

    <?php include "sections/team_section.php" ?>

    <!-- Partnership & Collaboration Section -->
    <section id="collaboration" class="section py-5 bg-light">
        <div class="container" data-aos="fade-up" data-aos-duration="800">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-success">We Actively Seek Collaboration With</h2>
                <p class="text-muted mt-3 mb-0">
                    Let’s build a resilient, sustainable, and profitable agricultural future together.
                </p>
            </div>

            <div class="row justify-content-center gy-4">
                <!-- Card 1 -->
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center hover-card">
                        <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width:70px; height:70px;">
                            <i class="fa-solid fa-seedling fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Agricultural Input Suppliers</h5>
                        <p class="text-muted mb-0">Including providers of quality seeds, fertilizers, and modern farming
                            tools.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center hover-card">
                        <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width:70px; height:70px;">
                            <i class="fa-solid fa-microscope fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Research Institutions</h5>
                        <p class="text-muted mb-0">Collaborating on innovative, science-backed methods that enhance
                            agricultural productivity.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center hover-card">
                        <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width:70px; height:70px;">
                            <i class="bi bi-globe2 fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Regional & International Stakeholders</h5>
                        <p class="text-muted mb-0">Supporting value chain financing, structured market access, and
                            cross-border agricultural growth.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Partnership & Collaboration Section -->

    <!-- Testimonials Section -->
    <?php include "sections/testimonies_section.php";?>
    <!-- /Testimonials Section -->


    <!-- Recent Posts Section -->
    <?php include 'sections/blog-section.php'; ?>
    <!-- /Recent Posts Section -->

    <?php 
  include 'commons/footer.php';
?>