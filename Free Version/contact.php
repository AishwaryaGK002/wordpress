<?php
$messageSent = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    // For now we just mark message as sent
    $messageSent = true;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Contact - Creator Theme</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<header class="main-header">
    <div class="container header-flex">

        <div class="logo">
            <h1>CREATOR</h1>
        </div>

        <nav class="nav-menu">
            <ul class="nav-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="authorpage.php">About</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
                <li><a href="category.php">Category</a></li>
            </ul>
        </nav>

        <form class="search-form" id="globalSearchForm">
            <input type="text" id="searchInput" placeholder="Search articles..." required>
            <button type="submit">Search</button>
        </form>

    </div>
</header>

<section class="contact-section">
    <div class="contact-wrapper">

        <div class="contact-card">
            <h2>Get In Touch</h2>
            <p class="contact-subtitle">
                Let’s connect and build something amazing together.
            </p>

            <?php if ($messageSent): ?>
                <p style="color:green;">Message sent successfully!</p>
            <?php endif; ?>

            <form class="contact-form" method="POST">

                <div class="input-box">
                    <input type="text" name="name" required>
                    <label>Name</label>
                </div>

                <div class="input-box">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>

                <div class="input-box">
                    <textarea rows="5" name="message" required></textarea>
                    <label>Message</label>
                </div>

                <button type="submit" class="contact-btn">Send Message</button>

            </form>
        </div>

        <div class="author-card-modern">

            <div class="author-header">
                <img src="Images/avatar" alt="Author Image">
                <h3>Shiva</h3>
                <p class="role">Web Developer & Content Creator</p>
            </div>

            <div class="author-description">
                <p>
                    I create minimal, performance-focused blog themes
                    and write about modern web technologies.
                </p>
            </div>

            <div class="author-contact-box">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <span>Phone</span>
                        <a href="tel:+919876543210">+91 98765 43210</a>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <span>Email</span>
                        <a href="mailto:shiva@example.com">shiva@example.com</a>
                    </div>
                </div>
            </div>

            <div class="social-modern">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-x-twitter"></i></a>
            </div>

        </div>

    </div>
</section>

<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-about">
            <h3>About Us</h3>
            <p>
                Free Creator Theme is a lightweight WordPress theme
                designed for bloggers and content creators with
                focus on readability and performance.
            </p>
        </div>

        <nav class="footer-menu">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="authorpage.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="category.php">Privacy Policy</a></li>
            </ul>
        </nav>

        <nav class="footer-menu">
            <h3>Social Media</h3>
            <ul>
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">LinkedIn</a></li>
                <li><a href="#">Twitter</a></li>
            </ul>
        </nav>

    </div>

    <div class="footer-bottom">
        <p>© <?php echo date("Y"); ?> Free Creator Theme. All rights reserved.</p>
    </div>
</footer>

<script src="search.js"></script>
<script src="Js/contactform.js"></script>

</body>
</html>
