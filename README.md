# Hycaroxy Coaching Center Website

A multi-page coaching website for Bihar Board Matric, Inter and General Competition preparation.

## Address
Vinoba Tola, Kali Prasad, Pirpainti, Bhagalpur 813209, Bihar, India

## Contact
- **Enquiry:** 8804242338
- **Email:** hycaroxy.hist@gmail.com

## Courses
- बिहार बोर्ड मैट्रिक (Bihar Board Matric - Class 10)
- बिहार बोर्ड इंटर (Bihar Board Inter - Class 12)
- जनरल कंप्टीशन (General Competition - SSC, Railway, Banking, etc.)

## Tech Stack
- HTML
- PHP
- CSS
- JavaScript

## Pages
1. **Home** (`index.php`) - Hero, courses overview, latest news, contact info
2. **About** (`about.php`) - Mission and services
3. **Courses** (`courses.php`) - Detailed course information
4. **News & Updates** (`news.php`) - Latest announcements
5. **Contact** (`contact.php`) - Enquiry form and contact details

## Setup

### Local Development (PHP built-in server)
```bash
cd Hycaroxy
php -S localhost:8000
```
Then open http://localhost:8000

### Production
1. Upload files to your web server (Apache/Nginx with PHP)
2. Update `BASE_URL` in `includes/config.php` if site is in a subfolder
3. Ensure `data/` directory is writable if you add news management

## Updating News
Edit `data/news.json` to add or update news items. Format:
```json
{
    "date": "14 Feb 2025",
    "title": "News Title",
    "excerpt": "Short description",
    "content": "Full content (optional)"
}
```

## Contact Form
Enquiries are sent via PHP `mail()` to hycaroxy.hist@gmail.com. For production, consider:
- Configuring SMTP (e.g., PHPMailer) for reliable delivery
- Adding spam protection (reCAPTCHA)
