<?php
require_once __DIR__ . '/includes/storage.php';
$newsItems = sdma_news_items();

function sdma_news_excerpt(string $text, int $limit = 180): string
{
    if (mb_strlen($text) <= $limit) {
        return $text;
    }

    return mb_substr($text, 0, $limit - 3) . '...';
}

include("includes/header.php");
?>

<section class="py-5 text-white" style="background: linear-gradient(rgba(11,30,63,0.88), rgba(11,30,63,0.88)), url('assets/images/banner2.jpeg') center/cover no-repeat;">
    <div class="container text-center" data-aos="fade-up">
        <h1 class="display-4 fw-bold">School News</h1>
        <p class="lead mb-0">Latest announcements and updates from Sarah Doe Memorial Academy</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="section-title">Announcements</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($newsItems as $item): ?>
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="admission-card h-100">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <h3 class="h4 mb-1"><?php echo htmlspecialchars($item['title']); ?></h3>
                                <small class="text-muted"><?php echo htmlspecialchars($item['created_at'] ?? ''); ?><?php echo !empty($item['author']) ? ' · ' . htmlspecialchars($item['author']) : ''; ?></small>
                            </div>
                        </div>
                        <p class="fw-semibold mb-2"><?php echo htmlspecialchars($item['summary'] ?? ''); ?></p>
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars(sdma_news_excerpt($item['content'] ?? ''))); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!$newsItems): ?>
                <div class="col-12">
                    <div class="calendar-card text-center">
                        <h4 class="mb-2">No news posted yet</h4>
                        <p class="mb-0 text-muted">Check back later for school announcements.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?>
