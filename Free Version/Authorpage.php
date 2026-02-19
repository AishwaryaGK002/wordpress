<?php
// Author Page PHP
?>
<!DOCTYPE html>
<html>

<head>
    <title>Author Page</title>
    <link rel="stylesheet" href="css/Authorpage.css">
    <link rel="stylesheet" href="css/style.css">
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
                <li><a href="authorpage.php" class="active">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="category.php">Category</a></li>
            </ul>
        </nav>

        <form class="search-form" id="globalSearchForm">
            <input type="text" id="searchInput" placeholder="Search articles..." required>
            <button type="submit">Search</button>
        </form>

    </div>
</header>

<div class="Authorpage-container">

    <a href="index.php" class="back-home">Back to HomePage</a>

    <div class="authorinformation">
        <img src="Images/avatar" alt="Author Image">
        <h2>Shiva</h2>
        <p>
            Shiva is a web developer and content creator who writes technical blogs on modern web technologies,
            sharing practical insights and real-world development tips.
        </p>

        <p><strong>Contact:</strong> +91 9876543210</p>
        <p><strong>Email:</strong> Shiva@example.com</p>
    </div>

    <hr>

    <h3>Posts by Shiva</h3>

    <div class="posts">
        <ul>

        <?php
        $authorPosts = [
            ["Images/Tajmahal.jpg", "The Beauty of Taj Mahal"],
            ["Images/Goa.jpeg", "Exploring the Beaches of Goa"],
            ["Images/logo.jpeg", "Murudeshwar Temple is a famous coastal temple in Karnataka"],
            ["Images/manali.jpeg", "Manali is a high-altitude hill station famous for adventure sports"]
        ];

        foreach ($authorPosts as $post) {
            echo '
            <li>
                <img src="'.$post[0].'" alt="Post Image">
                <a href="index.php">'.$post[1].'</a>
            </li>';
        }
        ?>

        </ul>
    </div>

</div>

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
                <li><a href="category.php">Category</a></li>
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
