<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'About Us';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>About Hycaroxy Coaching Center</h1>
        <p><?php echo SITE_TAGLINE; ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-content">
            <h2 style="color: var(--primary); margin-bottom: 24px;">Our Mission</h2>
            <p>
                Hycaroxy Coaching Center is dedicated to providing quality education and exam preparation for students in Pirpainti, Bhagalpur and surrounding areas. We specialize in Bihar Board Matric (Class 10), Bihar Board Inter (Class 12), and General Competition preparation.
            </p>
            <p class="footer-hindi" style="font-size: 1.1rem; margin: 24px 0;">
                बिहार बोर्ड मैट्रिक तथा इंटर जनरल कंप्टीशन की तैयारी कराई जाती है
            </p>
            <h2 style="color: var(--primary); margin: 40px 0 24px;">What We Offer</h2>
            <ul style="margin-left: 24px; color: var(--text-muted); margin-bottom: 24px;">
                <li style="margin-bottom: 12px;">Bihar Board Matric (Class 10) - Complete syllabus coverage</li>
                <li style="margin-bottom: 12px;">Bihar Board Inter (Class 12) - Science, Arts & Commerce streams</li>
                <li style="margin-bottom: 12px;">General Competition - SSC, Railway, Banking & other govt exams</li>
                <li style="margin-bottom: 12px;">Experienced and dedicated faculty</li>
                <li style="margin-bottom: 12px;">Structured curriculum and regular tests</li>
            </ul>
            <h2 style="color: var(--primary); margin: 40px 0 24px;">Our Location</h2>
            <p>
                We are located at <strong>Vinoba Tola, Kali Prasad, Pirpainti, Bhagalpur 813209</strong>, Bihar, India. Easily accessible for students from Pirpainti and nearby areas.
            </p>
            <div style="margin-top: 40px; text-align: center;">
                <a href="contact.php" class="btn btn-primary">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
