<?php
require_once __DIR__ . '/includes/storage.php';
$latestNews = array_slice(sdma_news_items(), 0, 3);
$openJobs = array_values(array_filter(sdma_job_items(), static fn ($job) => ($job['status'] ?? 'open') === 'open'));
$openJobs = array_slice($openJobs, 0, 3);

include("includes/header.php");
?>

<!-- HERO SLIDER -->
<section id="homeSlider">
    <div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">

        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="assets/images/banner2.jpeg" class="d-block w-100 slider-img" alt="School">
                <div class="carousel-caption">
                    <h1 class="display-4 fw-bold text-gold">Sarah Doe Memorial Academy</h1>
                    <p class="lead">Building the Minds Through Academic & Vocational Education</p>
                    <a href="admissions.php" class="btn btn-gold btn-lg">Apply Now</a>
                </div>
            </div>

            <div class="carousel-item">
                <img src="assets/images/banner1.jpeg" class="d-block w-100 slider-img" alt="Students">
                <div class="carousel-caption">
                    <h1 class="fw-bold text-gold">Academic Excellence</h1>
                    <p>Established 2018 | Raising Future Leaders</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="assets/images/banner.jpeg" class="d-block w-100 slider-img" alt="Vocational">
                <div class="carousel-caption">
                    <h1 class="fw-bold text-gold">Vocational Training</h1>
                    <p>Empowering Students With Practical Skills</p>
                </div>
            </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</section>


<!-- ADMISSIONS CALL TO ACTION -->
<section class="admissions-cta py-5" data-aos="fade-up">
  <div class="container">
    <div class="row align-items-center text-center text-md-start">

      <!-- Left Content -->
      <div class="col-md-8" data-aos="fade-right" data-aos-delay="200">
        <h2 class="cta-title">
          Admissions Now Open at Sarah Doe Memorial Academy
        </h2>

        <p class="cta-text">
          Enroll today and become part of an institution committed to
          academic excellence, discipline, and vocational empowerment.
        </p>

        <!-- Countdown -->
        <div id="countdown" class="countdown d-flex justify-content-center justify-content-md-start mt-4 gap-3 flex-wrap">
          
          <div class="time-box">
            <h3 id="days">00</h3>
            <small>Days</small>
          </div>

          <div class="time-box">
            <h3 id="hours">00</h3>
            <small>Hours</small>
          </div>

          <div class="time-box">
            <h3 id="minutes">00</h3>
            <small>Minutes</small>
          </div>

          <div class="time-box">
            <h3 id="seconds">00</h3>
            <small>Seconds</small>
          </div>

        </div>
      </div>

      <!-- Right Buttons -->
      <div class="col-md-4 text-center mt-4 mt-md-0" data-aos="fade-left" data-aos-delay="400">
        <a href="admissions.php" class="btn btn-gold btn-lg mb-3 w-100">
          Apply for Admission
        </a>

        <a href="contact.php" class="btn btn-outline-light btn-lg w-100">
          Contact the School
        </a>
      </div>

    </div>
  </div>
</section>

<!-- DIRECTOR'S MESSAGE PREVIEW -->
<section class="director-section py-5">
  <div class="container">
    <div class="row align-items-center">

      <!-- Director Image -->
      <div class="col-md-5 text-center mb-4 mb-md-0" data-aos="fade-right">
        <div class="director-image-wrapper">
          <img src="assets/images/Director.jpeg"
               class="img-fluid director-img"
               alt="School Director">
        </div>

        <h5 class="director-name mt-4 mb-1">
          Mr. Prince Doe Marks
        </h5>
        <p class="director-title">
          School Proprietor
        </p>
      </div>

      <!-- Director Message -->
      <div class="col-md-7" data-aos="fade-left" data-aos-delay="200">
        <h2 class="section-title mb-3">Proprietor’s Message</h2>

        <p class="director-text">
          Since our establishment in 2018, Sarah Doe Memorial Academy has remained
          committed to delivering quality academic and vocational education.
        </p>

        <p class="director-text">
          Our mission is to nurture disciplined, innovative, and morally grounded
          students prepared to excel in higher education and life beyond the classroom.
        </p>

        <p class="director-text">
          We believe education must shape the mind, strengthen character,
          and develop practical skills for the future.
        </p>

        <a href="director.php" class="btn btn-gold mt-3">
          Read Full Message
        </a>
      </div>

    </div>
  </div>
</section>

<!-- SCHOOL STATISTICS -->
<section class="stats-section py-5">
    <div class="container text-center">

        <h2 class="section-title text-white mb-5" data-aos="fade-down">Our Impact in Numbers</h2>

        <div class="row g-4">

            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-card">
                    <h3>2018</h3>
                    <p>Year Established</p>
                </div>
            </div>

            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-card">
                    <h3><?php echo date("Y") - 2018; ?>+</h3>
                    <p>Years of Excellence</p>
                </div>
            </div>

            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-card">
                    <h3>500+</h3>
                    <p>Students Enrolled</p>
                </div>
            </div>

            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="stat-card">
                    <h3>10+</h3>
                    <p>Programs Offered</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- WHY CHOOSE SDMA -->
<section class="why-choose py-5">
  <div class="container">

    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="section-title">Why Choose Sarah Doe Memorial Academy?</h2>
      <p class="lead why-subtitle">
        Building Minds Through Academic and Vocational Education
      </p>
    </div>

    <div class="row g-4">

      <!-- Academic Excellence -->
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="why-card h-100">
          <div class="why-icon">🎓</div>
          <h5>Academic Excellence</h5>
          <p>
            We uphold high educational standards that prepare students
            for WAEC examinations and future academic success.
          </p>
        </div>
      </div>

      <!-- Moral & Spiritual Discipline -->
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="why-card h-100">
          <div class="why-icon">✝</div>
          <h5>Moral & Spiritual Discipline</h5>
          <p>
            We nurture God-fearing students with strong ethical values,
            integrity, and respect for society.
          </p>
        </div>
      </div>

      <!-- Vocational Training -->
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="why-card h-100">
          <div class="why-icon">💻</div>
          <h5>Vocational & Computer Training</h5>
          <p>
            Our students receive practical computer training including
            Microsoft Word, Excel, PowerPoint, and more.
          </p>
        </div>
      </div>

      <!-- Safe Environment -->
      <div class="col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="400">
        <div class="why-card h-100">
          <div class="why-icon">🛡</div>
          <h5>Safe Learning Environment</h5>
          <p>
            We provide a structured, secure, and supportive environment
            where students can thrive academically and socially.
          </p>
        </div>
      </div>

      <!-- Discipline & Structure -->
      <div class="col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="500">
        <div class="why-card h-100">
          <div class="why-icon">⚖</div>
          <h5>Discipline & Structured Leadership</h5>
          <p>
            Through clear policies and strong leadership, we cultivate
            responsibility, punctuality, and excellence.
          </p>
        </div>
      </div>

    </div>

  </div>
</section>


<!-- VISION & MISSION SECTION -->
<section class="vision-mission py-5">
  <div class="container">

    <div class="text-center mb-5" data-aos="fade-down">
      <h2 class="section-title text-white">Our Vision & Mission</h2>
      <p class="lead text-light opacity-75">
        Guiding Our Purpose and Direction
      </p>
    </div>

    <div class="row g-4">

      <!-- Vision -->
      <div class="col-md-6" data-aos="flip-left" data-aos-delay="200">
        <div class="vm-card h-100">
          <h3 class="vm-title">Our Vision</h3>
          <p>
            To be an outstanding school recognized nationally and internationally
            for academic excellence, moral discipline, and holistic development.
            We aim to enable every learner to achieve their personal best both
            now and in the future.
          </p>
        </div>
      </div>

      <!-- Mission -->
      <div class="col-md-6" data-aos="flip-right" data-aos-delay="400">
        <div class="vm-card h-100">
          <h3 class="vm-title">Our Mission</h3>
          <p>
            We provide a welcoming, safe, and structured learning environment
            where students grow intellectually, morally, and socially.
            Through high-quality teaching and strong leadership, we empower
            learners to become independent, disciplined, and responsible citizens.
          </p>
        </div>
      </div>

    </div>

  </div>
</section>



<!-- CORE VALUES SECTION -->
<section class="core-values py-5">
  <div class="container">

    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="section-title">Our Core Values</h2>
      <p class="lead values-subtitle">
        The Principles That Define Sarah Doe Memorial Academy
      </p>
    </div>

    <div class="row g-4 text-center">

      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="value-card h-100">
          <div class="value-icon">🤝</div>
          <h5>Respect & Togetherness</h5>
          <p>We foster unity, cooperation, and mutual respect within our school community.</p>
        </div>
      </div>

      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="value-card h-100">
          <div class="value-icon">📘</div>
          <h5>Pupils Learning First</h5>
          <p>Every decision we make prioritizes student success and development.</p>
        </div>
      </div>

      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="value-card h-100">
          <div class="value-icon">🛡</div>
          <h5>Safe Learning Environment</h5>
          <p>We maintain a secure and structured environment for growth and discipline.</p>
        </div>
      </div>

      <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
        <div class="value-card h-100">
          <div class="value-icon">✝</div>
          <h5>God-Fearing Foundation</h5>
          <p>Christian values guide our moral teachings and leadership philosophy.</p>
        </div>
      </div>

      <div class="col-md-6" data-aos="zoom-in" data-aos-delay="500">
        <div class="value-card h-100">
          <div class="value-icon">⚖</div>
          <h5>Discipline & Ethics</h5>
          <p>We cultivate integrity, accountability, and excellence in all areas.</p>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- DETAILED ADMISSIONS PROCESS -->
<section class="admissions-process py-5">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="section-title">Admissions Process</h2>
      <p class="lead process-subtitle">
        Simple. Structured. Transparent.
      </p>
    </div>

    <div class="row g-4">

      <!-- OLD STUDENTS -->
      <div class="col-lg-6">
        <div class="process-card h-100">
          <h4 class="process-title">For Old Students</h4>
          <ul>
            <li>Submit last year report card</li>
            <li>Obtain deposit slip from Business Office</li>
            <li>Present health certificate (Sarah Doe Health Center only)</li>
            <li>Fill admission form with passport photo</li>
            <li>Sign Good Behavior Bond</li>
          </ul>
        </div>
      </div>

      <!-- NEW STUDENTS -->
      <div class="col-lg-6">
        <div class="process-card h-100">
          <h4 class="process-title">For New Students</h4>
          <ul>
            <li>Register and sit entrance exam</li>
            <li>Pass entrance exam successfully</li>
            <li>Submit transcript & report card</li>
            <li>Two letters of recommendation</li>
            <li>Present health certificate</li>
            <li>Fill admission form with passport photo</li>
            <li>Sign Good Behavior Bond</li>
            <li>Obtain deposit slip from Business Office</li>
          </ul>
        </div>
      </div>

    </div>

    <!-- Entrance Info -->
    <div class="row mt-5 g-4">

      <div class="col-md-6">
        <div class="process-card h-100">
          <h4 class="process-title">Entrance Fees</h4>
          <ul>
            <li>Grades 7–9: LRD 800</li>
            <li>Grades 10–11: LRD 1,000</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6">
        <div class="process-card h-100">
          <h4 class="process-title">Entrance Dates (2025)</h4>
          <ul>
            <li>August 8</li>
            <li>August 15</li>
            <li>August 22</li>
            <li>August 29</li>
          </ul>
        </div>
      </div>

    </div>

    <!-- General Requirements -->
    <div class="row mt-5">
      <div class="col-lg-12">
        <div class="process-card">
          <h4 class="process-title">General Requirements</h4>
          <ul>
            <li>Obtain information brochure from Registrar’s Office</li>
            <li>Pass entrance examination (New Students)</li>
            <li>Submit transcript, health certificate & recommendation letter</li>
            <li>Submit two passport-sized photos</li>
            <li>Grades 3, 6, 9 & 12 must meet WAEC requirements</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="text-center mt-5">
      <a href="admissions.php" class="btn btn-gold btn-lg me-3">
        Start Application
      </a>
      <a href="#" class="btn btn-outline-dark btn-lg">
        Download Brochure
      </a>
    </div>

  </div>
</section>


<!-- GALLERY PREVIEW -->
<section class="gallery-section py-5">
    <div class="container text-center">

        <h2 class="section-title mb-5">School Life</h2>

        <div class="row g-3">
            <div class="col-md-4 col-6">
                <img src="assets/images/campuslife1.jpeg" class="img-fluid rounded shadow-sm">
            </div>
            <div class="col-md-4 col-6">
                <img src="assets/images/campuslife2.jpeg" class="img-fluid rounded shadow-sm">
            </div>
            <div class="col-md-4 col-6">
                <img src="assets/images/banner.jpeg" class="img-fluid rounded shadow-sm">
            </div>
        </div>

        <a href="gallery.php" class="btn btn-gold mt-4">View Full Gallery</a>

    </div>
</section>


<!-- LATEST UPDATES -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-down">
      <h2 class="section-title">Latest News & Vacancies</h2>
    </div>

    <div class="row g-4">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="admission-card h-100">
          <h3 class="h4 mb-4">School News</h3>
          <?php if ($latestNews): ?>
            <div class="d-grid gap-3">
              <?php foreach ($latestNews as $item): ?>
                <div class="border rounded-4 p-3 bg-white">
                  <h5 class="mb-2"><?php echo htmlspecialchars($item['title']); ?></h5>
                  <p class="mb-2 text-muted"><?php echo htmlspecialchars($item['summary'] ?? ''); ?></p>
                  <small class="text-muted"><?php echo htmlspecialchars($item['created_at'] ?? ''); ?></small>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="text-muted mb-0">No news posted yet.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left">
        <div class="admission-card h-100">
          <h3 class="h4 mb-4">Job Vacancies</h3>
          <?php if ($openJobs): ?>
            <div class="d-grid gap-3">
              <?php foreach ($openJobs as $item): ?>
                <div class="border rounded-4 p-3 bg-white">
                  <div class="d-flex justify-content-between gap-2 flex-wrap mb-2">
                    <h5 class="mb-0"><?php echo htmlspecialchars($item['title']); ?></h5>
                    <span class="badge bg-success"><?php echo htmlspecialchars(ucfirst($item['status'] ?? 'open')); ?></span>
                  </div>
                  <p class="mb-1"><strong>Department:</strong> <?php echo htmlspecialchars($item['department']); ?></p>
                  <p class="mb-1"><strong>Location:</strong> <?php echo htmlspecialchars($item['location']); ?></p>
                  <p class="mb-2"><strong>Deadline:</strong> <?php echo htmlspecialchars($item['deadline'] ?: 'To be announced'); ?></p>
                  <p class="mb-0 text-muted"><?php echo htmlspecialchars($item['description'] ?? ''); ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="text-muted mb-0">No open vacancies at the moment.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- TESTIMONIALS -->
<section class="testimonials-section py-5">
    <div class="container text-center">

        <h2 class="section-title text-white mb-5">What Parents Say</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="testimonial-card">
                    <p>"A disciplined and structured environment for growth."</p>
                    <h6>- Parent</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card">
                    <p>"Excellent teachers and supportive leadership."</p>
                    <h6>- Parent</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card">
                    <p>"The vocational training makes this school unique."</p>
                    <h6>- Parent</h6>
                </div>
            </div>

        </div>

    </div>
</section>


<?php include("includes/footer.php"); ?>

