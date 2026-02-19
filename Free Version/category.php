<?php
$pageTitle = "Category: Web Design";
?>

<!DOCTYPE html>
<html>

<head>
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Header -->
    <header class="main-header">
        <div class="container header-flex">

            <div class="logo">
                <h1>CREATOR</h1>
            </div>

            <nav class="nav-menu">
                <ul class="nav-list">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="Authorpage.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="category.php" class="active">Category</a></li>
                </ul>
            </nav>

            <!-- Search Bar -->
            <form class="search-form" id="globalSearchForm">
                <input type="text" id="searchInput" placeholder="Search articles..." required>
                <button type="submit">Search</button>
            </form>

        </div>
    </header>

    <!-- Category Content -->
    <section class="category-section">
        <div class="container">

            <h2 class="page-title">Web Design</h2>
            <p class="category-description">
                Articles focused on typography, theme design, and modern blogging layouts.
            </p>

            <div class="category-card">
                <h3>Theme Typography Best Practices</h3>
                <span class="post-date">Published: Feb 2026</span>
                <p>
                    Understanding font hierarchy, spacing, and readability for clean blog themes...
                </p>
                <a href="#" class="read-btn">Read More →</a>
            </div>

            <div class="category-card">
                <h3>Optimizing Blog Performance</h3>
                <span class="post-date">Published: Jan 2026</span>
                <p>
                    Performance matters for SEO and user experience...
                </p>
                <a href="#" class="read-btn">Read More →</a>
            </div>

            <div class="pagination-modern">
                <a href="#">« Prev</a>
                <a href="#" class="active-page">1</a>
                <a href="#">2</a>
                <a href="#">Next »</a>
            </div>

        </div>
    </section>

    <!-- Footer -->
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
                    <li><a href="Authorpage.php">About</a></li>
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

</body>

</html>
