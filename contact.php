<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Contact';
$course_interest = isset($_GET['course']) ? htmlspecialchars($_GET['course']) : '';
include __DIR__ . '/includes/header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email)) $errors[] = 'Email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address';
    if (empty($phone)) $errors[] = 'Phone number is required';

    if (empty($errors)) {
        $to = SITE_EMAIL;
        $subject = 'Enquiry from Hycaroxy Website - ' . ($course ?: 'General');
        $body = "Name: $name\n";
        $body .= "Email: $email\n";
        $body .= "Phone: $phone\n";
        $body .= "Course Interest: " . ($course ?: 'Not specified') . "\n\n";
        $body .= "Message:\n$message\n";

        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail($to, $subject, $body, $headers)) {
            $success = true;
        } else {
            $error = 'Unable to send message. Please try calling us at ' . SITE_PHONE;
        }
    } else {
        $error = implode('. ', $errors);
    }
}
?>

<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Enquiry Number: <?php echo SITE_PHONE; ?> | Support: <?php echo SITE_EMAIL; ?></p>
    </div>
</section>

<section class="section contact-section">
    <div class="container">
        <?php if ($success): ?>
            <div class="alert alert-success">
                Thank you! Your enquiry has been sent successfully. We will contact you soon.
            </div>
        <?php elseif ($error): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="contact-grid">
            <div>
                <h2 style="color: var(--primary); margin-bottom: 24px;">Send Enquiry</h2>
                <form method="POST" action="contact.php">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required 
                            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required 
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="tel" id="phone" name="phone" required 
                            value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                            placeholder="<?php echo SITE_PHONE; ?>">
                    </div>
                    <div class="form-group">
                        <label for="course">Course Interest</label>
                        <select id="course" name="course">
                            <option value="">Select course</option>
                            <option value="matric" <?php echo ($course_interest ?: ($_POST['course'] ?? '')) === 'matric' ? 'selected' : ''; ?>>Bihar Board Matric</option>
                            <option value="inter" <?php echo ($course_interest ?: ($_POST['course'] ?? '')) === 'inter' ? 'selected' : ''; ?>>Bihar Board Inter</option>
                            <option value="competition" <?php echo ($course_interest ?: ($_POST['course'] ?? '')) === 'competition' ? 'selected' : ''; ?>>General Competition</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Your enquiry or question..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Enquiry</button>
                </form>
            </div>
            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p><strong>Address:</strong><br><?php echo SITE_ADDRESS; ?></p>
                <p><strong>Enquiry:</strong> <a href="tel:<?php echo SITE_PHONE; ?>"><?php echo SITE_PHONE; ?></a></p>
                <p><strong>Email:</strong> <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a></p>
                <p class="footer-hindi" style="margin-top: 24px;">बिहार बोर्ड मैट्रिक तथा इंटर जनरल कंप्टीशन की तैयारी</p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
