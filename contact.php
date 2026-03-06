<?php include 'commons/header.php'; ?>

<!-- ======= Contact Section ======= -->
<section id="contact" class="contact py-5 bg-light">
  <div class="container" data-aos="fade-up">

    <div class="section-header text-center mb-5">
      <h2 class="fw-bold text-dark">Contact Us</h2>
      <p class="text-muted">We’d love to hear from you. Reach out to us through any of the channels below or send us a message directly.</p>
    </div>

    <div class="row gy-4">

      <!-- Contact Information -->
      <div class="col-lg-4">
        <div class="info-item d-flex flex-column align-items-start p-4 bg-white rounded shadow-sm h-100">
          <i class="bi bi-geo-alt fs-2 text-success mb-2"></i>
          <h5 class="fw-semibold">Our Address</h5>
          <p class="mb-0">Plot 142, KM3, Gboko Road Makurdi, Benue State, Nigeria</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="info-item d-flex flex-column align-items-start p-4 bg-white rounded shadow-sm h-100">
          <i class="bi bi-telephone fs-2 text-success mb-2"></i>
          <h5 class="fw-semibold">Call Us</h5>
          <p class="mb-0">+234 7037747472</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="info-item d-flex flex-column align-items-start p-4 bg-white rounded shadow-sm h-100">
          <i class="bi bi-envelope fs-2 text-success mb-2"></i>
          <h5 class="fw-semibold">Email Us</h5>
          <p class="mb-0">bfacinquiries@gmail.com</p>
        </div>
      </div>
    </div>

    <div class="row gy-4 mt-5">

      <!-- Google Map -->
      <div class="col-lg-6">
        <iframe 
          src="https://www.google.com/maps?q=Gboko%20Road%20Makurdi%20Benue%20State&output=embed"
          frameborder="0" 
          style="border:0; width: 100%; height: 400px;" 
          allowfullscreen 
          loading="lazy">
        </iframe>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-6">
        <form action="forms/contact.php" method="post" class="php-email-form bg-white p-4 rounded shadow-sm">
          <div class="row gy-3">
            <div class="col-md-6">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>

            <div class="col-md-6">
              <input type="email" class="form-control" name="email" placeholder="Your Email" required>
            </div>

            <div class="col-12">
              <input type="text" class="form-control" name="subject" placeholder="Subject" required>
            </div>

            <div class="col-12">
              <textarea class="form-control" name="message" rows="5" placeholder="Your Message" required></textarea>
            </div>

            <div class="col-12 text-center">
              <div class="loading">Loading</div>
              <div class="error-message"></div>
              <div class="sent-message">Your message has been sent. Thank you!</div>
              <button type="submit" class="btn btn-success px-5 mt-3">Send Message</button>
            </div>
          </div>
        </form>
      </div>

    </div>
  </div>
</section>

<?php include 'commons/footer.php'; ?>
