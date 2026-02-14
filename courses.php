<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Courses';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Our Courses</h1>
        <p>बिहार बोर्ड मैट्रिक तथा इंटर जनरल कंप्टीशन की तैयारी</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card-grid">
            <div class="card course-card" id="matric">
                <div class="card-icon">📚</div>
                <h3>Bihar Board Matric (Class 10)</h3>
                <p>Comprehensive preparation for Bihar School Examination Board (BSEB) Class 10 examinations. Our program covers:</p>
                <ul style="margin: 16px 0 16px 24px; color: var(--text-muted);">
                    <li>Complete syllabus coverage for all subjects</li>
                    <li>Mathematics, Science, Social Science, Hindi, English</li>
                    <li>Regular mock tests and practice papers</li>
                    <li>Doubt clearing sessions</li>
                </ul>
                <a href="contact.php?course=matric" class="btn btn-primary">Enquire Now</a>
            </div>
            <div class="card course-card" id="inter">
                <div class="card-icon">🎓</div>
                <h3>Bihar Board Inter (Class 12)</h3>
                <p>Complete coaching for Bihar Intermediate Education Council (BIEC) Class 12 examinations. We offer:</p>
                <ul style="margin: 16px 0 16px 24px; color: var(--text-muted);">
                    <li>Science, Arts & Commerce streams</li>
                    <li>Physics, Chemistry, Biology/Mathematics</li>
                    <li>Board pattern practice and revision</li>
                    <li>Result-oriented teaching methodology</li>
                </ul>
                <a href="contact.php?course=inter" class="btn btn-primary">Enquire Now</a>
            </div>
            <div class="card course-card" id="competition">
                <div class="card-icon">🏆</div>
                <h3>General Competition</h3>
                <p>Preparation for various competitive examinations and government recruitment tests including:</p>
                <ul style="margin: 16px 0 16px 24px; color: var(--text-muted);">
                    <li>SSC (Staff Selection Commission)</li>
                    <li>Railway Recruitment Board (RRB)</li>
                    <li>Banking exams (IBPS, SBI)</li>
                    <li>Other state and central government exams</li>
                </ul>
                <a href="contact.php?course=competition" class="btn btn-primary">Enquire Now</a>
            </div>
        </div>
        <div style="text-align: center; margin-top: 48px;">
            <p style="margin-bottom: 16px; color: var(--text-muted);">For admissions and enquiries, contact us:</p>
            <p><strong>📞 <?php echo SITE_PHONE; ?></strong> | <strong>✉️ <?php echo SITE_EMAIL; ?></strong></p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
