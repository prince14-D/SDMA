<?php
require_once __DIR__ . '/includes/storage.php';
$jobItems = sdma_job_items();

include("includes/header.php");
?>

<section class="py-5 text-white" style="background: linear-gradient(rgba(11,30,63,0.88), rgba(11,30,63,0.88)), url('assets/images/banner.jpeg') center/cover no-repeat;">
    <div class="container text-center" data-aos="fade-up">
        <h1 class="display-4 fw-bold">Jobs Vacancy</h1>
        <p class="lead mb-0">Current opportunities at Sarah Doe Memorial Academy</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="section-title">Available Positions</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($jobItems as $item): ?>
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="admission-card h-100">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <h3 class="h4 mb-0"><?php echo htmlspecialchars($item['title']); ?></h3>
                            <span class="badge bg-<?php echo ($item['status'] ?? 'open') === 'open' ? 'success' : 'secondary'; ?>"><?php echo htmlspecialchars(ucfirst($item['status'] ?? 'open')); ?></span>
                        </div>
                        <p class="mb-2"><strong>Department:</strong> <?php echo htmlspecialchars($item['department'] ?? ''); ?></p>
                        <p class="mb-2"><strong>Location:</strong> <?php echo htmlspecialchars($item['location'] ?? ''); ?></p>
                        <p class="mb-2"><strong>Deadline:</strong> <?php echo htmlspecialchars($item['deadline'] ?: 'Not set'); ?></p>
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($item['description'] ?? '')); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!$jobItems): ?>
                <div class="col-12">
                    <div class="calendar-card text-center">
                        <h4 class="mb-2">No vacancies posted yet</h4>
                        <p class="mb-0 text-muted">Please check back for future openings.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?>
