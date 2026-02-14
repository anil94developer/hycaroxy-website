<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Home';
include __DIR__ . '/includes/header.php';

// Fetch latest news for homepage
$news_file = __DIR__ . '/data/news.json';
$latest_news = [];
if (file_exists($news_file)) {
    $news_data = json_decode(file_get_contents($news_file), true);
    $latest_news = array_slice($news_data ?? [], 0, 3);
}
?>

<section class="hero">
    <div class="container">
        <h1><?php echo SITE_NAME; ?></h1>
        <p class="tagline"><?php echo SITE_TAGLINE; ?></p>
        <p class="hindi-tagline">बिहार बोर्ड मैट्रिक तथा इंटर जनरल कंप्टीशन की तैयारी</p>
        <div class="hero-buttons">
            <a href="courses.php" class="btn btn-primary">View Courses</a>
            <a href="contact.php" class="btn btn-outline">Enquiry Now</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Our Courses</h2>
            <p>Quality preparation for Bihar Board and competitive exams</p>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon">📚</div>
                <h3>Bihar Board Matric</h3>
                <p>Comprehensive preparation for Class 10 Bihar Board examinations. Expert faculty and structured curriculum for excellent results.</p>
                <a href="courses.php#matric" class="btn btn-primary" style="margin-top: 20px;">Learn More</a>
            </div>
            <div class="card">
                <div class="card-icon">🎓</div>
                <h3>Bihar Board Inter</h3>
                <p>Complete coaching for Class 12 Bihar Board (Intermediate) exams. Science, Arts & Commerce streams available.</p>
                <a href="courses.php#inter" class="btn btn-primary" style="margin-top: 20px;">Learn More</a>
            </div>
            <div class="card">
                <div class="card-icon">🏆</div>
                <h3>General Competition</h3>
                <p>Preparation for various competitive exams including SSC, Railway, Banking and other government recruitment tests.</p>
                <a href="courses.php#competition" class="btn btn-primary" style="margin-top: 20px;">Learn More</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background: var(--bg-light);">
    <div class="container">
        <div class="section-title">
            <h2>Latest News & Updates</h2>
            <p>Stay updated with important announcements and exam information</p>
        </div>
        <div class="news-grid">
            <?php if (!empty($latest_news)): ?>
                <?php foreach ($latest_news as $item): ?>
                <article class="news-card">
                    <div class="news-card-content">
                        <span class="date"><?php echo htmlspecialchars($item['date'] ?? ''); ?></span>
                        <h3><?php echo htmlspecialchars($item['title'] ?? ''); ?></h3>
                        <p><?php echo htmlspecialchars($item['excerpt'] ?? ''); ?></p>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <article class="news-card">
                    <div class="news-card-content">
                        <span class="date"><?php echo date('d M Y'); ?></span>
                        <h3>Admissions Open</h3>
                        <p>New batch admissions are now open for Bihar Board Matric, Inter and General Competition preparation. Contact us for details.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-card-content">
                        <span class="date"><?php echo date('d M Y'); ?></span>
                        <h3>Expert Faculty</h3>
                        <p>Learn from experienced teachers dedicated to your success in board and competitive examinations.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-card-content">
                        <span class="date"><?php echo date('d M Y'); ?></span>
                        <h3>Enquiry: <?php echo SITE_PHONE; ?></h3>
                        <p>For any queries regarding courses and admissions, call us or email at <?php echo SITE_EMAIL; ?></p>
                    </div>
                </article>
            <?php endif; ?>
        </div>
        <div style="text-align: center; margin-top: 32px;">
            <a href="news.php" class="btn btn-primary">View All News</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Contact Us</h2>
            <p>Get in touch for admissions and enquiries</p>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon">📍</div>
                <h3>Address</h3>
                <p><?php echo SITE_ADDRESS; ?></p>
            </div>
            <div class="card">
                <div class="card-icon">📞</div>
                <h3>Phone</h3>
                <p><a href="tel:<?php echo SITE_PHONE; ?>"><?php echo SITE_PHONE; ?></a></p>
            </div>
            <div class="card">
                <div class="card-icon">✉️</div>
                <h3>Email</h3>
                <p><a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a></p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
