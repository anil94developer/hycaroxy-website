<?php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo SITE_TAGLINE; ?> - Quality education at Vinoba Tola, Pirpainti, Bhagalpur">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <div class="header-top">
            <div class="container">
                <div class="header-contact">
                    <a href="tel:<?php echo SITE_PHONE; ?>">📞 <?php echo SITE_PHONE; ?></a>
                    <a href="mailto:<?php echo SITE_EMAIL; ?>">✉️ <?php echo SITE_EMAIL; ?></a>
                </div>
            </div>
        </div>
        <nav class="main-nav">
            <div class="container">
                <a href="index.php" class="logo">
                    <span class="logo-text"><?php echo SITE_NAME; ?></span>
                </a>
                <button class="nav-toggle" aria-label="Toggle menu">
                    <span></span><span></span><span></span>
                </button>
                <ul class="nav-menu">
                    <li><a href="index.php" class="<?php echo $current_page == 'index' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="about.php" class="<?php echo $current_page == 'about' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="courses.php" class="<?php echo $current_page == 'courses' ? 'active' : ''; ?>">Courses</a></li>
                    <li><a href="news.php" class="<?php echo $current_page == 'news' ? 'active' : ''; ?>">News & Updates</a></li>
                    <li><a href="contact.php" class="<?php echo $current_page == 'contact' ? 'active' : ''; ?>">Contact</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <main class="main-content">
