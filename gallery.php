<?php
require_once __DIR__ . '/includes/storage.php';
$uploadedGalleryItems = sdma_gallery_items();

include("includes/header.php");
?>

<!-- HERO BANNER -->
<section class="gallery-hero d-flex align-items-center">
  <div class="container text-center text-white" data-aos="fade-up">
    <h1 class="display-4 fw-bold">School Gallery</h1>
    <p class="lead">Moments from Life at Sarah Doe Memorial Academy</p>
  </div>
</section>


<!-- GALLERY -->
<section class="py-5">
  <div class="container">

    <div class="text-center mb-5" data-aos="fade-down">
      <h2 class="section-title">School Activities & Events</h2>
      <p class="text-muted">
        A glimpse into academic, extracurricular, and community life at SDMA.
      </p>
    </div>

    <div class="row g-4 gallery-grid">

      <!-- IMAGE 1 -->
      <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
        <a href="assets/images/gallery1.jpeg" data-lightbox="school-gallery">
          <img src="assets/images/gallery1.jpeg" class="img-fluid gallery-img">
        </a>
      </div>

      <!-- IMAGE 2 -->
      <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="200">
        <a href="assets/images/gallery2.jpeg" data-lightbox="school-gallery">
          <img src="assets/images/gallery2.jpeg" class="img-fluid gallery-img">
        </a>
      </div>

      <!-- IMAGE 3 -->
      <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="300">
        <a href="assets/images/gallery3.jpeg" data-lightbox="school-gallery">
          <img src="assets/images/gallery3.jpeg" class="img-fluid gallery-img">
        </a>
      </div>

      <!-- IMAGE 4 -->
      <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="400">
        <a href="assets/images/gallery4.jpeg" data-lightbox="school-gallery">
          <img src="assets/images/gallery4.jpeg" class="img-fluid gallery-img">
        </a>
      </div>

      <!-- IMAGE 5 -->
      <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="500">
        <a href="assets/images/gallery5.jpeg" data-lightbox="school-gallery">
          <img src="assets/images/gallery5.jpeg" class="img-fluid gallery-img">
        </a>
      </div>

      <!-- IMAGE 6 -->
      <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="600">
        <a href="assets/images/gallery6.jpeg" data-lightbox="school-gallery">
          <img src="assets/images/gallery6.jpeg" class="img-fluid gallery-img">
        </a>
      </div>

    </div>

  </div>
</section>


<?php if ($uploadedGalleryItems): ?>
<!-- ADMIN UPLOADS -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-down">
      <h2 class="section-title">Latest Uploaded Moments</h2>
      <p class="text-muted">Images posted from the admin dashboard.</p>
    </div>

    <div class="row g-4 gallery-grid">
      <?php foreach ($uploadedGalleryItems as $item): ?>
        <div class="col-md-4 col-sm-6" data-aos="zoom-in">
          <a href="<?php echo htmlspecialchars($item['image']); ?>" data-lightbox="uploaded-gallery">
            <img src="<?php echo htmlspecialchars($item['image']); ?>" class="img-fluid gallery-img" alt="<?php echo htmlspecialchars($item['title']); ?>">
          </a>
          <div class="mt-2">
            <h6 class="mb-1"><?php echo htmlspecialchars($item['title']); ?></h6>
            <p class="text-muted mb-0"><?php echo htmlspecialchars($item['caption'] ?? ''); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>


<?php include("includes/footer.php"); ?>