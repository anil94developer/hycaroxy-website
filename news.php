<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'News & Updates';
include __DIR__ . '/includes/header.php';

$news_file = __DIR__ . '/data/news.json';
$news_items = [];
if (file_exists($news_file)) {
    $news_data = json_decode(file_get_contents($news_file), true);
    $news_items = $news_data ?? [];
}

// Default news if no file exists
if (empty($news_items)) {
    $news_items = [
        [
            'date' => date('d M Y'),
            'title' => 'Admissions Open for New Batch',
            'excerpt' => 'New batch admissions are now open for Bihar Board Matric, Inter and General Competition preparation. Contact us at ' . SITE_PHONE . ' or email ' . SITE_EMAIL . ' for more details.',
            'content' => 'We are pleased to announce that admissions are open for our new batch. Join us for quality preparation.'
        ],
        [
            'date' => date('d M Y', strtotime('-1 day')),
            'title' => 'Bihar Board Exam Schedule',
            'excerpt' => 'Stay updated with the latest Bihar Board exam dates and schedule. We provide complete preparation for Matric and Inter examinations.',
            'content' => 'Our faculty keeps students informed about all important exam dates and preparation strategies.'
        ],
        [
            'date' => date('d M Y', strtotime('-3 days')),
            'title' => 'General Competition Preparation',
            'excerpt' => 'Comprehensive coaching for SSC, Railway, Banking and other government competitive exams. Enrol now for best results.',
            'content' => 'Our General Competition course covers all major government recruitment examinations.'
        ],
    ];
}
?>

<section class="page-header">
    <div class="container">
        <h1>Latest News & Updates</h1>
        <p>Important announcements and exam information</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="news-grid">
            <?php foreach ($news_items as $item): ?>
            <article class="news-card">
                <div class="news-card-content">
                    <span class="date"><?php echo htmlspecialchars($item['date'] ?? ''); ?></span>
                    <h3><?php echo htmlspecialchars($item['title'] ?? ''); ?></h3>
                    <p><?php echo htmlspecialchars($item['excerpt'] ?? $item['content'] ?? ''); ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
